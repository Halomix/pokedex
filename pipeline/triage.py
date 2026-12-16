"""First-pass triage of the inventory workbook (PLAN.md, Phase 2).

Reads   data/raw/ce_by_building_WORKING.xlsx   (private, gitignored)
Writes  data/raw/ce_by_building_TRIAGE.xlsx    (private, gitignored)

Every row gets a *suggested* DECISION (INCLUDE / EXCLUDE / REVIEW), a REASON code from the
PLAN.md §4 rubric, a CATEGORY, and an AUTO note saying which rule fired. A human confirms.
Nothing here is public: the output still holds serials, tags and costs.
"""
import re
import sys
from pathlib import Path

import pandas as pd

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "data/raw/ce_by_building_WORKING.xlsx"
OUT = ROOT / "data/raw/ce_by_building_TRIAGE.xlsx"


def rx(*words):
    return re.compile(r"\b(" + "|".join(words) + r")", re.I)


# ---- Exclude rules: (reason, pattern). First match wins. -------------------------------
EXCLUDE_KW = [
    ("SOFTWARE", rx("SOFTWARE", "LICEN[CS]E", "UPGRADE COMPASS")),
    ("VEHICLE", rx("TRUCK", "VAN\\b", "VEHICLE", "PICKUP", "TRACTOR", "MOWER", "GATOR", "TRAILER", "MINI ?VAN", "SNOW ?BLOWER", "SKID STEER", "MULCHER")),
    ("FOOD-SERVICE", rx("FRYER", "GRIDDLE", "FOOD WELL", "HEATED WELL", "DISHWASHER", "STEAMER", "KETTLE",
                        "MIXER.*(HOBART|DOUGH)", "HOBART", "COMBI", "SLICER", "PIZZA", "COFFEE", "ESPRESSO",
                        "CASH REGISTER", "POS TERMINAL", "BEVERAGE", "MERCHANDISER", "SALAD BAR", "SERVERY", "WALK-?IN")),
    ("BUILDING-SYSTEM", rx("SCRUBBER", "BURNISHER", "CARPET EXTRACTOR", "BOILER", "CHILLER", "HVAC", "AIR CONDITION",
                           "HEATING SYSTEM", "AIR HANDL", "ELEVATOR", "GENERATOR", "SECURITY", "KEYLESS", "DOOR CONTROL",
                           "ACCESS CONTROL", "FIRE ", "SPRINKLER", "CAPACITOR", "TRANSFORMER", "SWITCHGEAR", "PUMP STATION",
                           "SIGN\\b", "BLEACHER", "BACKSTOP", "WASHER", "DRYER", "ICE MACHINE", "WATER HEATER", "ROOFTOP",
                           "TICKET DISPENSER", "PAYSTATION", "PARKING", "\\bLIFT\\b", "STAGE TOP", "PARTITION", "CURTAIN",
                           "SCOREBOARD", "SCORE BOARD", "WATER SOFTENER", "MAG LOCKS", "CARD ACCESS", "SURVEILLANCE",
                           "ALARM", "BLOWDOWN", "WATER METER", "DOOR OPERATOR", "DE?TECTION SYSTEM", "AUTO DEPOSIT", "BACKFLOW", "UPS\\b", "BATTERY BACKUP")),
    ("COST-LINE", rx("WARRANTY", "INSTALLATION", "SERVICE CONTRACT", "FREIGHT", "SHIPPING")),
    ("RECREATION", rx("DUMBBELL", "OLYMPIC PLATES", "LEG PRESS", "SMITH MACHINE", "TRAINER\\b", "CLIMBMILL",
                      "MULTI STATION", "JACOBS LADDER", "\\bLX 8000", "PRO [14]700", "[RX][XR] 6000", "ELLIPTICAL",
                      "STATIONARY BIKE", "SPIN BIKE", "ROWER", "BASKETBALL", "FUTSAL", "NETS\\b", "GYM", "ARCHERY",
                      "SHOOTING MACHINE", "FLOOR COVER", "CONVOCATION", "DRAPES", "ECOMILL", "WEIGHT")),
    ("OFFICE", rx("COPIER", "BIZHUB", "MFP\\b", "AI PHONE", "PHOTOCOPIER", "SHREDDER", "FAX", "FOLDER", "INSERTER", "MAIL", "POSTAGE", "BINDER",
                  "LAMINAT", "BOOK ?CHECK", "TELEPHONE", "PHONE SYSTEM", "VOICE ?MAIL", "TYPEWRITER", "SMART ?BOARD",
                  "SMART PODIUM", "SYMPODIUM", "PODIUM", "PROJECTOR", "SCREEN\\b", "TELEVISION", "\\bTV\\b",
                  "VIDEO CONFERENC", "SOUND SYSTEM", "PA SYSTEM", "CARD PRINTER", "FARGO", "ID CARD")),
    ("FURNITURE", rx("DESK", "CABINET", "SHELV", "TABLES?\\b", "SEATING", "CHAIR", "BOOKCASE", "STACKS", "LOCKER",
                     "WORKSTATION - ", "CARD CATALOGUE", "RETROFIT BASE", "COUNTER\\b", "FILING",
                     "MILLWORK", "BENCHWORK", "FURNITURE", "WORKSTATION", "PEDESTAL", "CLUS?TER UNIT", "WORK STUDY",
                     "RECEPTION STATION", "BLINDS", "WAINSCOT", "DONAR WALL", "DONOR WALL", "COVER TILES")),
    ("IT-GENERIC", rx("LAPTOP", "MACBOOK", "IMAC", "IPAD", "TABLET\\b", "SURFACE PRO", "SURFACE LAPTOP", "THINKPAD", "NOTEBOOK", "COMPUTER",
                      "PENTIUM", "DESKTOP", "\\bPC\\b", "SERVER", "SWITCH", "ROUTER", "FIREWALL", "SONICWALL", "REPEATER",
                      "HUB\\b", "NETWORK", "WIRELESS", "ACCESS POINT", "STORAGE (HARDWARE|ARRAY|SERVER|SYSTEM)", "\\bSAN\\b", "NAS\\b", "BLADE", "NODE",
                      "TAPE DRIVE", "TAPE LIBRARY", "RACK SERVER", "SERVER RACK", "RACK &", "RACK MOUNT", "PRINTER", "LASERJET", "SCANNER", "MONITOR\\b", "\\bLCD\\b",
                      "PDA", "CATALYST", "NORTEL", "AVAYA", "BAYSTACK", "EXTREME", "ESTREME", "1000 ?BASE", "POWEREDGE",
                      "DELL", "LENOVO", "HP ", "ALIENWARE", "LIBRARY SYSTEM", "ALPHASERVER", "THINKMATE", "KVM", "MODEM", "CISCO", "ARUBA", "BACKUP", "XPS")),
]

# Words that are usually infrastructure but, inside a lab or studio, are often part of a research
# set-up (a glassware washer, a nitrogen generator for a mass spec, a zebrafish rack). In an
# academic cost centre these go to REVIEW instead of EXCLUDE.
SOFT = rx("WASHER", "DRYER", "GENERATOR", "CHILLER", "ICE MACHINE", "ICE FLAKER", "AIR CONDITION", "UPS\\b",
          "CURTAIN", "CABINET", "TABLES?\\b", "COUNTER\\b", "STORAGE", "SCREEN\\b", "RACK", "MONITOR\\b", "SCANNER",
          "NODE", "SOFTWARE", "DISHWASHER", "SOUND SYSTEM", "DISPLAY")

# Department cost centres whose kit is almost never showcase material.
EXCLUDE_DEPT = [
    ("FOOD-SERVICE", rx("FOOD SERVICES")),
    ("BUILDING-SYSTEM", rx("PHYSICAL PLANT", "BUILDING AND GROUNDS", "RESIDENCES", "PARKING", "FLORA COWAN",
                           "CAPACITORY", "FIRE LIFE SAFETY", "HLC - DRYER", "V.P. ADMIN")),
    ("OFFICE", rx("FINANCIAL", "HUMAN RESOURCES", "ADMISSIONS", "ID CENTRE", "CONVOCATION", "HOMECOMING",
                  "PRESIDENT'S OFFICE", "ADVANCEMENT", "MARKETING", "STUDENT SERVICES", "INTERNATIONAL",
                  "EQUIPMENT & FURNITURE", "EARLY LEARNING")),
    ("IT-GENERIC", rx("INFORMATION TECHNOLOGY", "PHONE COMPANY", "COMPUTER ACQUISITIONS", "COMPUTER LAB SERVICES",
                      "CAMPUS MANITOBA")),
]

# ---- Include rules: (category, pattern). -------------------------------------------------
INCLUDE_KW = [
    ("Music & performance", rx("PIANO", "STEINWAY", "HARPICHORD", "CLAIRINET", "BOSENDORFER", "BÖSENDORFER", "HARPSICHORD", "ORGAN\\b", "MARIMBA",
                               "XYLOPHONE", "VIBRAPHONE", "GLOCKENSPIEL", "CELESTA", "TIMPANI", "CHIMES", "GONG",
                               "VIOLIN", "VIOLA", "CELLO", "STRING BASS", "DOUBLE BASS", "HARP\\b", "TUBA", "EUPHONIUM",
                               "TROMBONE", "TRUMPET", "HORN", "OBOE", "BASSOON", "BASSON", "CLARINET", "SAXOPHONE",
                               "SAXAPHONE", "FLUTE", "PICCOLO", "MUSICAL INSTRUMENT", "SYNTHESIZER", "DRUM", "PERCUSSION",
                               "MIXING CONSOLE", "RECORDING CONSOLE", "AUDIO CONSOLE", "STAGE LIGHTING", "LIGHTING CONSOLE", "SPECIAL EFFECTS",
                               "TRICASTER", "TELEPROMPT")),
    ("Art & making", rx("KILN", "SKUTT", "STUDIO SHUTTLE", "CLAY MIXER", "GLAZE", "GLAZR", "ETCHING PRESS", "PRINTING PRESS", "LITHO", "3D PRINT", "LASER CUTTER", "CNC",
                        "PLOTTER", "DIGITAL PRINTING SYSTEM", "LOOM", "POTTER", "WHEEL\\b")),
    ("Health & simulation", rx("ANATOMAGE", "MANIKIN", "BIRTHING SIM", "PRE HOSPITAL", "NURSING KID", "SUPER CHLOE", "PATIENT CARE",
                               "TEACHING ARM", "MUSCULAR MODEL", "MUSCLE FIGURE", "ANESTHESIA", "MANNEQUIN", "SIMULATOR", "SIMMAN", "SIM MAN", "VITALSIM",
                               "NURSING ANNE", "NURSING KELLY", "SIMPAD", "CARE DOLL", "SKELETON", "ULTRASOUND",
                               "ECG", "EKG", "DEFIBRILLATOR", "VITAL SIGNS")),
    ("Sport & movement science", rx("TREADMILL", "WOODWAY", "ERGOMETER", "CYCLE ERG", "FORCE PLATE", "METABOLIC",
                                    "BODPOD", "BOD POD", "DEXA", "ISOKINETIC", "BIODEX", "MOTION CAPTURE", "VO2")),
    ("Imaging & microscopy", rx("MICROSCOP", "\\bSEM\\b", "ELECTRON MICRO", "CONFOCAL", "STEREOMICRO", "CAMERA SYSTEM.*MICRO",
                                "EYE TRACKER", "TOBII", "THERMAL CAMERA", "INFRARED CAMERA", "HYPERSPECTRAL")),
    ("Analytical chemistry", rx("SPECTROMET", "SPECTOMET", "SPECTORMET", "SPECTROPHOTOMET", "SPECTROSCOP", "NMR",
                                "CHROMATOGRAPH", "HPLC", "\\bGC\\b", "GC-?MS", "MASS SPEC", "ICP", "X-?RAY", "XRD", "XRF",
                                "DIFFRACT", "DIFFACT", "FLUORIMET", "FLUOROMET", "CALORIMET", "ELEMENTAL ANALY", "TRUSPEC",
                                "TITRAT", "ROTAVAP", "POLARIMET", "REFRACTOMET", "PLATE READER", "MICROPLATE READER",
                                "SPARK CYTO", "ANALY[SZ]ER", "ACCURATE MASS", "RESPIROMET", "DETERMINATOR",
                                "TOC SYSTEM", "NANO+H?OTOMET", "NANOPHOTOMET", "SPECTRA ?MAX", "SPECTORPHOTO", "FLAME PHOTOMET",
                                "MICROWAVE ACCELERATED", "GAMRY", "FILTERMAX", "AUTOSAMPLER")),
    ("Life sciences", rx("PCR", "THERMAL CYCLER", "THERMOCYCLER", "MINI CYCLER", "SIMPLIAMP", "SEQUENC", "GENETIC ANALY",
                         "NUCLEOFECTOR", "ELECTROPORAT", "GROWTH CHAMBER", "CONVIRON", "BIOSAFETY", "FLOW CYTOMET",
                         "CELL COUNTER", "COUNTESS", "GEL DOC", "IMAGER", "STEREOTAX", "ULTRACENTRIFUGE", "BIO-PLEX", "ROTO ?GENE", "BTX", "HELIOS GENE", "GENE GENIUS", "GELDOC",
                         "HISTOSTAT", "MICROTOME", "VIBRATOME", "OLFACTOMET", "ARABIDOP", "FASTPREP", "SPEEDVAC", "TRANS-BLOT",
                         "DNA ENGINE", "ZEBRAFISH", "HYPERCYT", "CYAN ADP", "BLOT SCANNER",
                         "ULTRA LOW", "UTLRA LOW", "-80", "LYOPHIL", "FREEZE DR", "BIOREACTOR", "FERMENT")),
    ("Earth & field", rx("DRONE", "\\bDJI\\b", "MAVIC", "\\bUAV", "GPS", "TRIMBLE", "GRAVITY METER", "GRAVIMET",
                         "MAGNETOMET", "SEISM", "GROUND PENETRAT", "\\bGPR\\b", "TOTAL STATION", "SURVEY", "WEATHER STATION",
                         "DATA ?LOGGER", "HYDROSENSE", "SONDE", "FLOW METER", "CORER", "AUGER", "GRINDER POLISHER",
                         "AUTOMET", "THIN SECTION", "ROCK SAW", "LUMINOSCOPE", "SPUTTER", "SECTION PREP", "LAPPING", "ROCIPROLAP",
                         "JAW CRUSHER", "LOAD FRAME", "FREEZING STAGE", "CROPCAM", "OTT MF", "MULTIPARAMETER", "SOIL ORGANIC CARBON",
                         "PHOTOMICROGRAPH", "MACROVIEW", "PETROGRAPH", "CAMPBELL SCIENTIFIC", "LICOR", "LI-COR")),
    ("Physics & astronomy", rx("TELESCOPE", "OBSERVATORY", "PARAMOUNT", "LASER\\b", "OSCILLOSCOPE", "FRANCK-HERTZ",
                               "ELECTRO-?MAGNET", "AIR TABLE", "INTERFEROMET", "SPECTRUM ANALY", "SIGNAL GENERATOR",
                               "VACUUM (CHAMBER|SYSTEM)", "CRYOSTAT", "DETECTOR", "GEIGER", "PLANETARIUM", "VELMEX", "LOCK-IN", "CCD", "CMOS CAMERA", "CAMERA WITH FILTERS", "COMPUTE NODE", "MASTER NODE",
                               "SLAVE NODE", "LINUX CLUSTER", "ELECTRO MAGNET", "METAL LATHE", "LATHE")),
    ("Collections & heritage", rx("GEM ?STONES", "IN CASE", "TAXIDERM", "ARTISTS? PRINTS", "PAINTING", "SCULPTURE",
                                  "ARTWORK", "FOSSIL", "SPECIMEN", "METEORITE", "HERBARIUM", "ARCHIV")),
    ("Psychology & behaviour", rx("EEG", "BIOPAC", "PHYSIOLOG", "OPERANT", "SKINNER BOX", "TRACKING SYSTEM")),
    ("Media & recording", rx("TAPE DECK", "REEL TO REEL", "RECORDER", "VIDEO CAMERA", "CAMCORDER", "EDITING PACKAGE",
                             "DUPLICATOR", "MICROPHONE", "AMPLIFIER", "RECEIVER", "LED (DISPLAY|WALL|SCREEN)",
                             "VIDEO (WALL|SCREEN)", "FOG MACHINE", "CINEMA", "PTZ")),
]

# Basic lab kit: real lab equipment, but rarely what a visitor comes for. Review, low priority.
LAB_BASIC = rx("BALANCE", "SHAKER", "INCUBATOR", "OVEN", "FREEZER", "FRIDGE", "REFRIGERATOR", "CENTRIFUGE", "ROTOR",
               "HOTPLATE", "STIRRER", "WATER BATH", "WATER SYSTEM", "PURIF", "ULTRAPURE", "STERILIZ", "AUTOCLAVE",
               "FUME HOOD", "HOMOGENI", "SONICAT", "VORTEX", "PIPET", "PH METER", "MICROSENSOR", "BLOTTER",
               "POWER SUPPLY", "DESICCAT", "GLASSWARE", "DISTILL", "MUFFLE", "FURNACE", "PUMP", "STRETCHER", "BED\\b",
               "MATTRESS", "CART\\b", "IV POLE", "INFUSION", "COMMODE", "WHEELCHAIR", "LIGHT ATTACHMENT", "TEACHING KIT")

ACADEMIC = rx("BIOLOGY", "GEOLOGY", "CHEMISTRY", "PHYSICS", "GEOGRAPHY", "DEAN OF SCIENCE", "HEALTH STUDIES", "NURSING",
              "MUSIC", "VISUAL ART", "PSYCHOLOGY", "ANTHROPOLOGY", "MATHEMATICS", "DRAMA", "ENGLISH", "HISTORY",
              "RELIGION", "SOCIOLOGY", "POLITICAL", "NATIVE STUDIES", "FRANCOPHONE", "ECONOMICS", "BUSINESS",
              "RURAL DEVELOPMENT", "ENVIRO", "NSERC", "SSHRC", "VP RESEARCH", "ADES", "DEAN OF ARTS",
              "DEAN OF EDUCATION", "PENT", "LIBRARY", "ARCHIVES", "IPC", "INDIGENOUS", "PHYS ED", "SPORTS MEDICINE",
              "HEALTHY LIVING", "ATHLETIC")

ACCESSORY = rx("PIANO BENCH", "MICROSCOPE (LOCKER|LENS|PARTS)", "UPGRADE", "LIGHT ATTACHMENT", "DISPLAY CASE",
               "EPILUMINATOR", "TUBA VALVE", "FOG MACHINE")

# Cost centres that run labs or studios (for the SOFT rule).
LAB_DEPT = rx("BIOLOGY", "GEOLOGY", "CHEMISTRY", "PHYSICS", "GEOGRAPHY", "DEAN OF SCIENCE", "HEALTH STUDIES",
              "NURSING", "MUSIC", "VISUAL ART", "PSYCHOLOGY", "ANTHROPOLOGY", "MATHEMATICS", "DRAMA", "NSERC", "SSHRC",
              "VP RESEARCH", "ADES", "ENVIRO", "SPORTS MEDICINE", "RURAL DEVELOPMENT")


def tier(amount, cat, include):
    """Cost-band points only (PLAN §4). 'Only one', access and wow are added by hand later."""
    if not include:
        return ""
    pts = 3 if amount >= 100_000 else 2 if amount >= 25_000 else 1 if amount >= 10_000 else 0
    return pts


def classify(r):
    desc = str(r.DESCRIPTION or "")
    item = desc.split("/")[0]
    dept = str(r.DEPARTMENT_DESC or "")
    q = []
    if r.BUILDING_CODE == "HOM":
        return "EXCLUDE", "HOME-INVENTORY", "", "building HOM", q
    if not desc.strip():
        return "REVIEW", "", "", "blank description", ["Description is blank: what is this?"]

    inc = next(((c, p) for c, p in INCLUDE_KW if p.search(item)), None)
    exc = next(((c, p) for c, p in EXCLUDE_KW if p.search(item)), None)
    academic = bool(LAB_DEPT.search(dept))
    # An instrument word beats a generic word ('ANATOMAGE TABLE', 'STORAGE OSCILLOSCOPE').
    hard_exc = re.search(r"LAPTOP|MACBOOK|IMAC|IPAD|COPIER|PRINTER|LASERJET|ALARM|SECURITY|VACUUM SEALER", item, re.I)
    if inc and exc and not hard_exc and not any(p.search(dept) for c, p in EXCLUDE_DEPT if c == "IT-GENERIC"):
        exc = None
    if inc and exc:
        inc = None
    if exc and academic and SOFT.search(item) and not inc:
        return "REVIEW", "", "Lab & studio support", f"usually infrastructure, but in a lab: {SOFT.search(item).group(0)}", q
    if exc:
        return "EXCLUDE", exc[0], "", f"keyword: {exc[1].search(item).group(0)}", q
    if inc and ACCESSORY.search(item):
        return "REVIEW", "", inc[0], f"accessory or part: {ACCESSORY.search(item).group(0)}", \
            ["Accessory or part: merge into its main item?"]
    if inc and inc[0] == "Sport & movement science" and re.search(r"HEALTHY LIVING|ATHLETIC", dept, re.I):
        return "REVIEW", "", inc[0], "fitness-centre kit?", ["Fitness-centre machine, or used for research or teaching?"]
    if inc:
        cat = inc[0]
        if re.search(r"FREEZER", item, re.I) and not re.search(r"ULTRA|UTLRA|-80", item, re.I):
            inc = None
        else:
            return "INCLUDE", "", cat, f"keyword: {inc[1].search(item).group(0)}", q
    dexc = next(((c, p) for c, p in EXCLUDE_DEPT if p.search(dept)), None)
    if dexc:
        return "EXCLUDE", dexc[0], "", f"cost centre: {dexc[1].search(dept).group(0)}", q
    if LAB_BASIC.search(item):
        return "REVIEW", "", "Basic lab & clinical kit", f"basic kit: {LAB_BASIC.search(item).group(0)}", q
    if ACADEMIC.search(dept):
        return "REVIEW", "", "", "academic unit, no rule matched", q
    return "REVIEW", "", "", "no rule matched", q


def triage(df):
    """Add DECISION, REASON, CATEGORY, QUESTION, AUTO and COST_POINTS to the inventory rows."""
    df = df.copy()
    for col in ("DECISION", "REASON", "QUESTION"):
        df[col] = df[col].astype("object")
    df["CATEGORY"] = ""
    df["AUTO"] = ""
    df["SERIAL"] = df.DESCRIPTION.fillna("").str.extract(r"SN:\s*([^/]+)$", expand=False).fillna("").str.strip()

    for i, r in df.iterrows():
        dec, reason, cat, why, qs = classify(r)
        dept = str(r.DEPARTMENT_DESC or "")
        if dept.startswith("??????????"):
            qs.append("Cost centre unknown (??????????): who owns this?")
            if dec == "INCLUDE":
                reason = "UNKNOWN-OWNER"
        if re.match(r"(?i)xx", dept):
            qs.append("Closed account (xx): is this still on campus?")
        if str(r.ROOM_NO).strip() == "????":
            qs.append("Room is ????: where is it?")
        acq = pd.to_datetime(r.ACQUISITION_DATE, errors="coerce")
        if dec == "INCLUDE" and pd.notna(acq) and acq.year < 2000:
            qs.append(f"Bought {acq.year}: still here and working?")
        df.at[i, "DECISION"] = dec
        df.at[i, "REASON"] = reason
        df.at[i, "CATEGORY"] = cat
        df.at[i, "AUTO"] = why
        df.at[i, "QUESTION"] = " ".join(qs)

    # Split-cost lines: same base tag (A/B/C suffix) and same serial -> keep the first, mark the rest.
    df["BASE_TAG"] = df.PROPERTY_NUM.str.replace(r"[A-Ca-c]$", "", regex=True)
    grp = df[df.PROPERTY_NUM.str.contains(r"[A-Ca-c]$", na=False)].groupby("BASE_TAG")
    for base, g in grp:
        if len(g) < 2:
            continue
        keep = g.index[0]
        for j in g.index[1:]:
            same_serial = g.at[j, "SERIAL"] and g.at[j, "SERIAL"] == g.at[keep, "SERIAL"]
            if same_serial:
                df.at[j, "DECISION"] = "EXCLUDE"
                df.at[j, "REASON"] = "DUPLICATE"
                df.at[j, "AUTO"] = f"split-cost line of {df.at[keep, 'PROPERTY_NUM']}"
            else:
                note = f"Shares base tag with {df.at[keep, 'PROPERTY_NUM']} but serial differs: one item or two?"
                df.at[j, "QUESTION"] = (str(df.at[j, "QUESTION"]) + " " + note).strip()

    df["COST_POINTS"] = [tier(a, c, d == "INCLUDE") for a, c, d in zip(df.AMOUNT, df.CATEGORY, df.DECISION)]
    return df.drop(columns=["BASE_TAG", "SERIAL"])


def main():
    df = triage(pd.read_excel(SRC, dtype={"PROPERTY_NUM": str}))
    write_workbook(df)
    print(df.DECISION.value_counts().to_string())
    print(df[df.DECISION == "EXCLUDE"].REASON.value_counts().to_string())
    print(df[df.DECISION == "INCLUDE"].CATEGORY.value_counts().to_string())
    return df


def write_workbook(df):
    """Split the triage into tabs a person can work through."""
    cols = ["DECISION", "REASON", "CATEGORY", "QUESTION", "AUTO", "BUILDING_CODE", "ROOM_NO", "DEPARTMENT_DESC",
            "DESCRIPTION", "ACQUISITION_DATE", "AMOUNT", "COST_POINTS", "PROPERTY_NUM", "FACILITY_ID", "FIX_NOTE"]
    inc = df[df.DECISION == "INCLUDE"].sort_values(["CATEGORY", "AMOUNT"], ascending=[True, False])
    rev = df[df.DECISION == "REVIEW"].sort_values(["AMOUNT"], ascending=False)
    exc = df[df.DECISION == "EXCLUDE"].sort_values(["REASON", "AMOUNT"], ascending=[True, False])
    summ = pd.concat([
        df.DECISION.value_counts().rename_axis("Group").reset_index(name="Rows").assign(Kind="Decision"),
        exc.REASON.value_counts().rename_axis("Group").reset_index(name="Rows").assign(Kind="Exclude reason"),
        inc.CATEGORY.value_counts().rename_axis("Group").reset_index(name="Rows").assign(Kind="Include category"),
        rev.AUTO.str.replace(r":.*", "", regex=True).value_counts().rename_axis("Group").reset_index(name="Rows")
        .assign(Kind="Why it needs review"),
    ])[["Kind", "Group", "Rows"]]
    with pd.ExcelWriter(OUT) as xw:
        summ.to_excel(xw, sheet_name="Summary", index=False)
        inc[cols].to_excel(xw, sheet_name="Include", index=False)
        rev[cols].to_excel(xw, sheet_name="Review", index=False)
        exc[cols].to_excel(xw, sheet_name="Exclude", index=False)
        df[cols].to_excel(xw, sheet_name="All rows", index=False)
    from openpyxl import load_workbook
    wb = load_workbook(OUT)
    for ws in wb.worksheets:
        ws.freeze_panes = "A2"
        ws.auto_filter.ref = ws.dimensions
        for col in ws.columns:
            width = min(60, max(len(str(c.value or "")) for c in col[:200]) + 2)
            ws.column_dimensions[col[0].column_letter].width = width
    wb.save(OUT)


if __name__ == "__main__":
    sys.exit(main() is None)
