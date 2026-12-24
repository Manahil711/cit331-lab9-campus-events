# Lab 9 notes

## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array?
   It leaves a gap in the keys (it does not renumber them). For example, removing key 1 leaves keys 0 and 2.
2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
   Because array_filter preserves the original keys of the matching elements. Wrap the result in array_values() to get a fresh list indexed from 0.
3. What is the PHP equivalent of JavaScript's map, filter and reduce?
   array_map(), array_filter(), and array_reduce().
4. What does usort need as its second argument, and what does <=> return?
   It needs a comparison callback function. The spaceship operator (<=>) returns -1 if the left value is less, 0 if equal, and 1 if greater.
5. Why is an array of records the same shape as JSON?
   Because JSON is a list of objects (key-value pairs), which maps directly to an indexed array of associative arrays in PHP (json_decode with true).
   ## Task 3: list
| Address | Events shown |
| --- | --- |
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 3 |
| category=Talk&when=past | 0 |

1. What does `use ($category, $when, $q, $today)` do in the filter function?
   It imports those outer variables into the closure (anonymous function) scope so the callback can access them.
2. Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work?
   Because the ISO 8601 format (YYYY-MM-DD) orders values from largest unit to smallest unit, so alphabetical comparison matches chronological order.
3. Why are the flash messages looked up in an array instead of printed?
   To prevent Cross-Site Scripting (XSS). Only predefined, safe messages in the whitelist are ever displayed.
4. Which array functions calculate the statistics?
   count(), array_filter(), array_sum(), array_column(), and array_count_values().
   ## Task 4: add
1. What is Post-Redirect-Get and which problem does it solve?
   After processing a successful POST request, the server responds with a redirect to a GET page. It solves the duplicate form submission problem when a user refreshes the page (F5).
2. Which function validated the seats? What does it return for "ten"?
   filter_var() with FILTER_VALIDATE_INT and min/max range options (1 to 500). It returns false for "ten".
3. How is the date validated (two checks)?
   First, DateTimeImmutable::createFromFormat("!Y-m-d", $old["date"]) checks that it is a real calendar date matching the exact YYYY-MM-DD format. Second, it checks that the date is not in the past ($date < new DateTimeImmutable("today")).
4. What was the message when I changed the category value in DevTools?
   "Choose a category from the list."
5. Where should text be escaped: when it is saved or when it is printed? Why?
   When it is printed. That keeps the stored data clean and accurate in JSON, and prevents XSS regardless of how the data is later displayed or exported.
   ## Task 5: delete and export
| Address | Status | What the page shows |
| --- | --- | --- |
| events.php | 200 | The events list with stats and filters |
| delete.php (typed in address bar) | 405 | 405 Method Not Allowed: use the Delete button |
| nonexistent.php | 404 | Not Found |
| data/events.json | 403 | Forbidden (on Apache with .htaccess) |
| export.php | 200 | Triggers CSV file download |

1. Why must delete use POST?
   Because GET requests can be prefetched by browsers, followed by crawlers, or triggered by malicious image tags. State-changing actions must use POST.
2. What do the two headers in export.php do?
   Content-Type tells the browser the data is a UTF-8 CSV file. Content-Disposition: attachment tells the browser to download it with a given filename instead of displaying it.
3. Why does delete.php use basename() before unlink()?
   To strip any directory path characters (like ../) and prevent path traversal attacks so only a file inside uploads/ can be deleted.
4. What does fputcsv do for a value that contains a comma?
   It automatically wraps the value in double quotes so the comma is treated as part of the text, not a column separator.
   ## Task 6: upload
| Test | Result |
| --- | --- |
| Normal PNG | Uploaded with random name and thumbnail shown |
| File over 1 MB | Rejected: "The poster must be smaller than 1 MB." |
| fake.jpg (really text) | Rejected: "The poster must be a real JPG, PNG or WEBP image." |
| shell.png (really PHP) | Rejected: "The poster must be a real JPG, PNG or WEBP image." |

1. Why is the real type checked with finfo and not with the file name or the browser's type?
   Because a user can easily rename any malicious file (e.g., .php to .jpg) or fake the browser's Content-Type header. finfo inspects the actual file content on the server.
2. Why does the file get a random name?
   To prevent overwriting existing files and block path traversal tricks or dangerous filenames provided by users.
3. What does .htaccess in uploads protect against?
   It prevents the server from executing any uploaded PHP/script files and disables directory listing (Options -Indexes).
4. Which PHP settings limit upload size? (Search upload_max_filesize in php.ini.)
   upload_max_filesize and post_max_size.
   ## Task 7: attack table
| # | What I did | What happened | Code that stopped it |
| --- | --- | --- | --- |
| 1 | Added event with title `<img src=x onerror=alert(1)>` | Shown as literal text, no alert | `e()` (`htmlspecialchars`) in `includes/functions.php` |
| 2 | Opened `events.php?q=<script>alert(1)</script>` | Shown as text in the search box | `e($q)` in `events.php` |
| 3 | Opened `delete.php` directly in address bar | 405 Method Not Allowed, no data changed | `$_SERVER["REQUEST_METHOD"] !== "POST"` in `delete.php` |
| 4 | Sent POST to `delete.php` with `id=abc` | Redirected with "That event does not exist." | `filter_var(..., FILTER_VALIDATE_INT)` in `delete.php` |
| 5 | Uploaded a 2 MB image | Rejected with size error, nothing saved | `$file["size"] > 1_000_000` in `add.php` |
| 6 | Uploaded a text file renamed to `.png` | Rejected with real image error, nothing saved | `finfo(FILEINFO_MIME_TYPE)` and `getimagesize()` in `add.php` |
| 7 | Opened `data/events.json` and `uploads/` | 403 Forbidden and directory listing disabled (on Apache) | `.htaccess` (`Require all denied`, `Options -Indexes`) |
| 8 | Opened `api/events.php?id=1%20OR%201=1` | 404 JSON error (`Event not found`) | `filter_var($_GET["id"], FILTER_VALIDATE_INT)` in `api/events.php` |

Something I would still improve: Add CSRF tokens to forms, implement user login/authentication with password hashing for add/delete pages, and move data from JSON to a real MySQL database.