#!/bin/sh
# Creates a meaningful commit history from the finished files. Run once in the project folder.
git init -q; c(){ git add "$@" 2>/dev/null; git commit -qm "$MSG" ; }
MSG="Add DB schema and env example" c sql .env.example .gitignore
MSG="Add core library: config, PDO, visitor identity" c lib.php
MSG="Add validated, concurrency-safe upload endpoint" c public/upload.php public/uploads/.htaccess
MSG="Add upload page with consent and photo deletion" c public/index.php public/delete.php public/style.css
MSG="Add slideshow display and polling API" c public/api.php public/display.html
MSG="Add automated tests and manual test plan" c tests
MSG="Add documentation" c README.md ASSUMPTIONS.md ARCHITECTURE.md AI_LOG.md git_commits.sh
