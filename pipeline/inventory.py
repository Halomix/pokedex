"""Inventory pipeline, Phase 1 (PLAN.md §5): the inventory workbook in, a private and a public dataset out.

Reads   data/raw/ce_by_building_WORKING.xlsx          (private, gitignored)
Writes  data/raw/private/inventory.csv                every row, every field, plus parsed fields and flags
        data/raw/private/report.md                    data-quality counts
        data/public/inventory.csv                     only the columns in PUBLIC_COLUMNS (PLAN.md §2)

The public file is built from an allow-list, and is not written if any serial, asset tag, GL code or
cost from the private data turns up in it. Run with `make data`.
"""
import re
import sys
from pathlib import Path

import pandas as pd

sys.path.insert(0, str(Path(__file__).resolve().parent))
from triage import triage  # noqa: E402

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "data/raw/ce_by_building_WORKING.xlsx"
PRIVATE = ROOT / "data/raw/private"
PUBLIC = ROOT / "data/public"

# PLAN.md §2. Never: serials, asset tags, GL codes, costs, home inventory, budget holders, rooms (until the
# facility owner agrees). Make, model and year are allowed after verification: see pipeline/README.md.
PUBLIC_COLUMNS = ["item", "make", "model", "year", "building", "unit", "category"]

SERIAL = re.compile(r"^(?:SN|S/N|SERIAL(?: NO\.?)?)\s*[:#]?\s*(.*)$", re.I)
# Misspellings in the source, fixed before display.
TYPOS = {"CNADA": "CANADA", "VIO-RAD": "BIO-RAD", "VOLTAMETRY": "VOLTAMMETRY", "VARIABEL": "VARIABLE",
         "UTLRA": "ULTRA", "ARABIDOPIS": "ARABIDOPSIS", "COMPONENETS": "COMPONENTS", "UNTI": "UNIT"}
# Notes pointing at another asset tag ("(SEE P#12345 ALSO", "(COST ON P#12346)"): private, cut from the name.
TAG_NOTE = re.compile(r"\s*\(?[^()]*\bP#\s*\d+[^()]*\)?", re.I)
# Words that stay in capitals when the rest is title-cased.
KEEP_UPPER = {"NMR", "HPLC", "UV", "IR", "FT-IR", "XRF", "XRD", "ICP", "OES", "DNA", "RNA", "PCR", "PC", "TV",
              "LCD", "LED", "USB", "PTZ", "CD", "DVD", "GPS", "SEM", "TEM", "EEG", "ECG", "EMG", "3D", "II", "III",
              "IV", "VWR", "ABB", "JEOL", "HP", "IBM", "DEC", "UPS", "AV", "CO2", "MRI", "BU", "QE", "HPC", "AHS",
              "LI", "COR", "BTX", "CCD", "MP", "POL", "SPO2"}
SMALL = {"of", "and", "the", "for", "with", "on", "in", "to", "a", "w"}


def parse_description(desc):
    """'MICROSCOPE / NIKON / E200POL / SN:100001,100002' -> item, make, model, serial."""
    parts = [p.strip() for p in re.split(r"\s+/\s+", str(desc or "").strip()) if p.strip()]
    serial = ""
    rest = []
    for p in parts:
        m = SERIAL.match(p)
        if m:
            serial = (serial + ", " + m.group(1).strip()).strip(", ")
        else:
            rest.append(p)
    item, make, model = (rest + ["", ""])[:3] if len(rest) <= 3 else (rest[0], rest[1], " / ".join(rest[2:]))
    # The source sometimes puts the serial where the model goes.
    if model and serial and model.upper() in {t.upper() for t in re.split(r"[,\s]+", serial)}:
        model = ""
    return item, make, model, serial


def display(text):
    """Title case with the typos fixed; codes with digits and known acronyms keep their capitals."""
    text = " ".join(TYPOS.get(w.upper(), w) for w in str(text or "").split())
    parts = re.split(r"([\s/()\-]+)", text)
    out = []
    for i, w in enumerate(parts):
        if not w or not re.match(r"[A-Za-z0-9]", w):
            out.append(w)
        elif w.upper() in KEEP_UPPER or re.search(r"\d", w):
            out.append(w.upper())
        elif i > 0 and w.lower() in SMALL:
            out.append(w.lower())
        else:
            out.append(w[:1].upper() + w[1:].lower())
    return "".join(out)


def split_department(dept):
    """'CHEMISTRY (DR. A. PERSON)' -> unit 'Chemistry', budget holder 'DR. A. PERSON', and its flags."""
    dept = str(dept or "").strip()
    m = re.match(r"^(.*?)\s*\(([^()]*)\)\s*$", dept)
    unit, holder = (m.group(1), m.group(2).strip()) if m else (dept, "")
    unknown = unit.startswith("??")
    closed = bool(re.match(r"(?i)xx", unit))
    unit = re.sub(r"(?i)^x+\s*", "", unit).strip("? -")
    return display(unit), holder, unknown, closed


def build(raw):
    """The private dataset (every row) and the public one (allowed columns of included rows)."""
    df = triage(raw)
    parsed = df.DESCRIPTION.map(parse_description)
    df["item_raw"], df["make_raw"], df["model"], df["serial"] = zip(*parsed)
    # A model that is some row's serial (the same item listed twice, once without "SN:") is a serial.
    serials = {t.upper() for v in df.serial for t in re.split(r"[,\s]+", v) if re.search(r"\d", t)}
    df["model"] = df.model.where(~df.model.str.upper().isin(serials), "")
    df["tag_note"] = df.item_raw.str.extract(f"({TAG_NOTE.pattern})", flags=re.I, expand=False).fillna("").str.strip()
    df["item"], df["make"] = df.item_raw.str.replace(TAG_NOTE, "", regex=True).map(display), df.make_raw.map(display)
    dept = df.DEPARTMENT_DESC.map(split_department)
    df["unit"], df["budget_holder"], df["flag_unknown_unit"], df["flag_closed_account"] = zip(*dept)
    room = df.ROOM_NO.fillna("").astype(str).str.strip().str.upper()
    df["flag_unknown_room"] = room.str.fullmatch(r"\?+")
    df["room"] = room.where(~df.flag_unknown_room, "")
    df["year"] = pd.to_datetime(df.ACQUISITION_DATE, errors="coerce").dt.year.astype("Int64").astype(str).replace("<NA>", "")
    df["building"] = df.BUILDING_DESC.map(display)
    df["category"] = df.CATEGORY
    df["flag_home_inventory"] = df.BUILDING_CODE.eq("HOM")
    public = df[(df.DECISION == "INCLUDE") & ~df.flag_home_inventory][PUBLIC_COLUMNS].reset_index(drop=True)
    return df, public


def leaks(private, public):
    """Private values (serials, tags, GL codes, costs, budget holders) found in any public cell."""
    secrets = set()
    for col in ("PROPERTY_NUM", "GL_CODE", "budget_holder"):
        secrets |= {str(v).strip().upper() for v in private[col].dropna()}
    for s in private.serial:
        secrets |= {t.upper() for t in re.split(r"[,\s]+", s) if re.search(r"\d", t)}
    for a in pd.to_numeric(private.AMOUNT, errors="coerce").dropna():
        secrets |= {f"{a:.2f}", f"{a:,.2f}"}
    # Short values ("1", "N/A") match by accident; every tag and cost in the data is longer.
    secrets = {s for s in secrets if len(s) >= 5 and s not in {"N/A", "NONE"}}
    text = public.astype(str).apply(lambda c: c.str.upper())
    return sorted({s for s in secrets for col in text for cell in text[col] if s in cell})


def report(df):
    n = lambda mask: int(mask.sum())
    return "\n".join([
        "# Inventory data-quality report", "",
        f"- Rows: {len(df)}",
        f"- Decisions: {df.DECISION.value_counts().to_dict()}",
        f"- No make parsed: {n(df.make == '')}",
        f"- With a serial: {n(df.serial != '')}",
        f"- Unknown cost centre (??): {n(df.flag_unknown_unit)}",
        f"- Closed accounts (xx): {n(df.flag_closed_account)}",
        f"- Room ????: {n(df.flag_unknown_room)}",
        f"- No room: {n(df.room == '')}",
        f"- Home inventory (never public): {n(df.flag_home_inventory)}",
        f"- Split-cost lines marked duplicate: {n(df.REASON == 'DUPLICATE')}",
        f"- Repaired in the source (FIX_NOTE): {n(df.FIX_NOTE.notna())}",
        "",
    ])


def main():
    raw = pd.read_excel(SRC, dtype={"PROPERTY_NUM": str, "GL_CODE": str})
    private, public = build(raw)
    found = leaks(private, public)
    if found:
        sys.exit(f"Public data would leak {len(found)} private values (e.g. a serial, tag or cost). Nothing written.")
    PRIVATE.mkdir(parents=True, exist_ok=True)
    PUBLIC.mkdir(parents=True, exist_ok=True)
    private.to_csv(PRIVATE / "inventory.csv", index=False)
    (PRIVATE / "report.md").write_text(report(private))
    public.to_csv(PUBLIC / "inventory.csv", index=False)
    print(report(private))
    print(f"Public: {len(public)} rows, columns {', '.join(PUBLIC_COLUMNS)}")


if __name__ == "__main__":
    main()
