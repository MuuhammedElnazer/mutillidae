#!/bin/bash
echo "Running Semgrep rules on 'mutillidae' directory (adjust path if needed)..."
semgrep --no-git-ignore --config semgrep/sql-injection.yaml mutillidae/ || true
semgrep --no-git-ignore --config semgrep/xss.yaml mutillidae/ || true
echo "Running tests..."
semgrep --config semgrep/sql-injection.yaml tests/ || true
semgrep --config semgrep/xss.yaml tests/ || true
echo "Done."
