# Manual test plan (fill Result column when you run it)
| # | Test | Expected | Result |
|---|---|---|---|
| 1 | Upload valid JPG with consent | Appears on display ≤ 5 s | |
| 2 | Submit without consent | Rejected | |
| 3 | Upload 10 MB file | "File too large" | |
| 4 | Rename .php/.txt to .jpg and upload | Rejected | |
| 5 | Return same browser, upload again | Welcome back; old photos replay after new | |
| 6 | Two browsers upload at once | Both appear, no overwrite | |
| 7 | Delete a photo | Gone from page, disk and display | |
| 8 | Upload 6 files in one request | Rejected (max 5) | |
