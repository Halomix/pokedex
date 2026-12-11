# The master list

1. Open `content/records.csv` in Excel or Google Sheets. One row per person or facility, one column per fact.
2. Edit a cell (or paste a full web address into a social column such as `linkedin`). Empty cells are fine.
3. Save as CSV (keep the same file name), then run `node pipeline/records.js` from the project folder.
4. A one-page printable flyer per row (`docs/flyers/<id>.pdf`) refills. To refill the website pages too, add `--pages <the site pages folder>` to the command.
5. `short_description` feeds cards and flyers; `intro` is the opening line on a facility page.
6. Only public work information belongs here: no room numbers, serial numbers, prices or personal phone numbers.
7. `content/site.csv` holds BU-wide accounts (Instagram, etc.), for later use.
