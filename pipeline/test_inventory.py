"""Tests for inventory.py. Run with `make test` (or `python3 -m unittest discover -s pipeline`).

The first tests use made-up rows, so they run anywhere. The last ones read the private workbook in data/raw/
and are skipped when it is not there. No real serial, tag or cost is written in this file.
"""
import re
import sys
import unittest
from pathlib import Path

import pandas as pd

sys.path.insert(0, str(Path(__file__).resolve().parent))
import inventory as inv  # noqa: E402


def row(description, tag, amount, dept="GEOLOGY (DR. A. PERSON)", building="BB", room="2-03", gl="1234-567"):
    return {"BUILDING_CODE": building, "BUILDING_DESC": "BRODIE BUILDING", "DEPARTMENT_CODE": "1",
            "DEPARTMENT_DESC": dept, "PROPERTY_NUM": tag, "GL_CODE": gl, "ACQUISITION_DATE": "2009-05-01",
            "DESCRIPTION": description, "ROOM_NO": room, "AMOUNT": amount, "DECISION": None, "REASON": None,
            "FACILITY_ID": None, "QUESTION": None, "FIX_NOTE": None}


FAKE = pd.DataFrame([
    row("SCANNING ELECTRON MICROSCOPE / JEOL / JSM-6390LV / SN:MP1234567", "099001", 250000.5),
    row("NMR SPECTROMETER (SEE P#099003 ALSO / VARIAN / EM-360L / SN:AB12345, CD67890", "099002", 40000.25),
    row("GRAND PIANO / KAWAI / 7654321", "099004", 30000.75, dept="SCHOOL OF MUSIC (J. SOMEONE)"),
    row("GRAND PIANO / KAWAI / SN:7654321", "099005", 30000.75, dept="SCHOOL OF MUSIC (J. SOMEONE)"),
    row("TELESCOPE / CELESTRON / CPC 1100", "099006", 12000.0, building="HOM", dept="PHYSICS (B. HOME)"),
])


class Parse(unittest.TestCase):
    def test_fields(self):
        self.assertEqual(inv.parse_description("MICROSCOPE / NIKON / E200POL / SN:100001,100002"),
                         ("MICROSCOPE", "NIKON", "E200POL", "100001,100002"))

    def test_commas_stay_in_their_field(self):
        self.assertEqual(inv.parse_description("NOTEBOOK PC, CARRY CASE / COMPAQ / 1240 P/266MMX / SN:9Q1, 9Q2"),
                         ("NOTEBOOK PC, CARRY CASE", "COMPAQ", "1240 P/266MMX", "9Q1, 9Q2"))

    def test_item_only_and_serial_in_make_slot(self):
        self.assertEqual(inv.parse_description("SYNC CART FOR IPAD"), ("SYNC CART FOR IPAD", "", "", ""))
        self.assertEqual(inv.parse_description("PTZ CAMERAS / SN:Z9-99"), ("PTZ CAMERAS", "", "", "Z9-99"))

    def test_display(self):
        self.assertEqual(inv.display("QE II MUSIC BUILDING"), "QE II Music Building")
        self.assertEqual(inv.display("HELIOS GENE SYSTEM / VIO-RAD"), "Helios Gene System / Bio-Rad")

    def test_department(self):
        self.assertEqual(inv.split_department("CHEMISTRY (DR. A. PERSON)"), ("Chemistry", "DR. A. PERSON", False, False))
        self.assertEqual(inv.split_department("xxDRAMA (J. SOMEONE)")[0::3], ("Drama", True))
        self.assertTrue(inv.split_department("?????????? ()")[2])


class PublicData(unittest.TestCase):
    def setUp(self):
        self.private, self.public = inv.build(FAKE)

    def test_only_allowed_columns(self):
        self.assertEqual(list(self.public.columns), inv.PUBLIC_COLUMNS)
        self.assertEqual(len(self.public), 4)  # the 4 campus rows, so the leak tests below test something

    def test_no_serial_tag_cost_or_holder(self):
        self.assertEqual(inv.leaks(self.private, self.public), [])
        text = self.public.to_csv()
        for secret in ("MP1234567", "AB12345", "7654321", "099001", "099003", "250000", "PERSON", "2-03"):
            self.assertNotIn(secret, text.upper())

    def test_home_inventory_never_public(self):
        self.assertNotIn("Telescope", self.public.item.tolist())

    def test_guard_catches_a_leak(self):
        bad = self.public.copy()
        bad.loc[0, "model"] = "MP1234567"
        self.assertEqual(inv.leaks(self.private, bad), ["MP1234567"])


@unittest.skipUnless(inv.SRC.exists(), "private workbook not in data/raw/")
class RealData(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.raw = pd.read_excel(inv.SRC, dtype={"PROPERTY_NUM": str, "GL_CODE": str})

    def test_fix_note_rows_parse_whole(self):
        """The 73 rows repaired in the source (commas, split lines): every part lands in one field."""
        rows = self.raw[self.raw.FIX_NOTE.notna()]
        self.assertEqual(len(rows), 73)
        for desc in rows.DESCRIPTION:
            item, make, model, serial = inv.parse_description(desc)
            self.assertTrue(item, desc)
            fields = " / ".join([item, make, model])
            for part in re.split(r"\s+/\s+", desc.strip()):
                m = inv.SERIAL.match(part)
                if m:
                    self.assertIn(m.group(1).strip(), serial, desc)
                elif part.upper() != serial.upper():
                    self.assertIn(part, fields, desc)

    def test_public_build_leaks_nothing(self):
        private, public = inv.build(self.raw)
        self.assertEqual(list(public.columns), inv.PUBLIC_COLUMNS)
        self.assertEqual(inv.leaks(private, public), [])
        self.assertGreater(len(public), 0)


if __name__ == "__main__":
    unittest.main()
