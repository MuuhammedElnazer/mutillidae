# Mutillidae II — Semgrep Assignment
**Student:** MOHAMED ATEF ESMAIL  
**ID:** 2305032

## Purpose
Detect SQL Injection and Cross-Site Scripting (XSS) patterns in the Mutillidae II codebase using custom Semgrep rules.

## Requirements
- Linux / WSL
- Docker & Docker Compose (to run Mutillidae)
- Semgrep installed (https://semgrep.dev/docs/installation/)
- Git

## Files
- `semgrep/sql-injection.yaml` — custom rule for SQLi
- `semgrep/xss.yaml` — custom rule for XSS
- `tests/` — positive & negative PHP snippets for each rule
- `run_semgrep.sh` — convenience script to run rules against mutillidae/ and tests/
- `MOHAMED_ATEF_Report.pdf` — the assignment report (separate file)

## How to run
1. Clone Mutillidae and start it (recommended via Docker Compose):
   ```
   git clone https://github.com/webpwnized/mutillidae
   cd mutillidae
   docker-compose up -d
   ```
2. From this project directory (where these files are), run:
   ```
   chmod +x run_semgrep.sh
   ./run_semgrep.sh
   ```
   Or run individual semgrep commands:
   ```
   semgrep --config semgrep/sql-injection.yaml mutillidae/
   semgrep --config semgrep/xss.yaml mutillidae/
   ```

## Git workflow example
```
git init
git checkout -b semgrep/MOHAMED-ATEF
git add semgrep tests run_semgrep.sh README.md
git commit -m "Add Semgrep rules for SQLi and XSS with tests"
git remote add origin <your-repo-url>
git push -u origin semgrep/MOHAMED-ATEF
```

## Notes & Limitations
- Rules are intentionally simple and may need tuning to reduce false positives.
- For production-grade detection, expand patterns and add semantic checks.
