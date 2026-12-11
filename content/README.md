# The master list

1. Open `content/records.csv` in Excel or Google Sheets. One row per person or facility, one column per fact.
2. Edit a cell (or paste a full web address into a social column such as `linkedin`). Empty cells are fine.
3. Save as CSV (keep the same file name), then run `node pipeline/records.js` from the project folder.
4. A one-page printable flyer per row that has a `page_url` (`docs/flyers/<id>.pdf`) refills. Rows without one, such as the directory researchers, only get a flyer if you add `--all-flyers`. To refill the website pages too, add `--pages <the site pages folder>` to the command.
5. `short_description` feeds cards and flyers; `intro` is the opening line on a facility page.
6. Only public work information belongs here: no room numbers, serial numbers, prices or personal phone numbers.
7. `content/site.csv` holds BU-wide accounts (Instagram, etc.), for later use.
8. The website's People directory lists every row with `type` = `researcher`. Extra columns for it (all optional): `research_interests` (the bio, as published by BU), `research_area`, `keywords` (separated by `;`), `available_for` (separated by `;`, for example `Media enquiries;Collaboration`), `fields` (departments, separated by `;`) and `photo` (a file name from the site's `img` folder; empty shows the person's initials). Leave `available_for` empty if it is not known. A `page_url` ending in `#some-page` links the row to that profile page; otherwise the name links to `website`.
8. The two researcher profile pages (Nick Brown, Dr. Majumder) also read three optional columns: `google_scholar` and `researchgate` (full web addresses) and `media_formats` (separated by `;`, for example `TV;Radio;Print/Online`). Together with `website`, `orcid`, `linkedin`, `x`, `youtube` and `instagram` they fill the "Links" block, and `media_formats` the "Media:" line, in the side panel. A link or line only appears when its cell is filled. Leave `media_formats` empty until it has been confirmed with the person.
9. `suffix` (optional, any row with `type` = `researcher`): letters after the name, such as `PhD` or `PhD, RN`, in the order the person uses them. It shows on the person's profile page after the name and a comma, not on directory cards. Use Dr. or PhD, not both: a row with a suffix of `PhD` shows the name without "Dr." on the profile.
