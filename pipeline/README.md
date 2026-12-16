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

## Inventory pipeline (`make data`)

`inventory.py` turns the same workbook into two datasets (PLAN.md §5, Phase 1):

- `data/raw/private/inventory.csv`: every row and field, plus parsed `item`, `make`, `model`, `serial`,
  `unit`, `budget_holder`, `room`, `year`, the triage columns and flags (unknown cost centre, closed
  account, room `????`, home inventory). `report.md` beside it has the data-quality counts.
- `data/public/inventory.csv`: only `item, make, model, year, building, unit, category`, for the rows
  triage marks INCLUDE, never home inventory. Built from that allow-list. Gitignored until the makes and
  models are verified (PLAN.md §2).

The script refuses to write the public file if any serial, asset tag, GL code, cost or budget-holder name
from the private data appears in it. It also cuts notes such as "(SEE P#12345 ALSO" from item names and
blanks a model that is really a serial.

```bash
make data
```

runs the pipeline, then the tests. `make test` runs only the tests. The tests with made-up rows run
anywhere; the ones on the real workbook (the 73 `FIX_NOTE` rows, and a leak check on the full build) are
skipped when it is not in `data/raw/`. They need `pandas` and `openpyxl`.
