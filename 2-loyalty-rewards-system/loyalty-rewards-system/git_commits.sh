#!/bin/sh
# Creates a meaningful commit history from the finished files. Run once in the project folder.
git init -q; c(){ git add "$@" 2>/dev/null; git commit -qm "$MSG"; }
MSG="Add DB schema and env example" c sql .env.example .gitignore
MSG="Add core library: codes, atomic redeem, rewards" c lib.php setup.php
MSG="Add customer registration, login and dashboard" c index.php dashboard.php logout.php style.css
MSG="Add owner dashboard: batches, rewards, claims, fraud watch" c admin.php
MSG="Add automated tests and manual test plan" c tests
MSG="Add documentation" c README.md ASSUMPTIONS.md ARCHITECTURE.md AI_LOG.md git_commits.sh
