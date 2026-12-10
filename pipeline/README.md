# Inventory pipeline

`triage.py` is a first-pass classification script for the private BU asset inventory. It suggests a decision, reason and category for each row. A human reviews the suggestions.

## Run locally

1. Use Python 3 in a local environment with `pandas` and `openpyxl` installed.
2. Place the source workbook at `data/raw/ce_by_building_WORKING.xlsx`, relative to the repository root.
3. From the repository root, run:

   ```bash
   python pipeline/triage.py
   ```

The script writes `data/raw/ce_by_building_TRIAGE.xlsx`. If that output already exists, back it up before rerunning; the script overwrites it.

The output includes Summary, Include, Review, Exclude and All rows tabs. It remains private. Do not commit either workbook or use the output directly as public content.

See the [project plan](../docs/PLAN.md) and [facilities plan](../docs/planning/facilities.md) for the review and verification process.
