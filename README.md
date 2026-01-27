# Electricity Billing System (Modular Version)

This is a refactored, modular version of the Electricity Billing System. Changes include:

- Modular includes: `includes/header.php`, `includes/footer.php`, `includes/functions.php`
- Prepared statements for DB operations and HTML escaping for safety
- Module specs: `MODULE_SPECS.md`
- Test plan: `TEST_PLAN.md`
- Simple architecture diagram: `architecture.drawio`

How to publish to GitHub (one-time setup):

1. Install Git on Windows if not installed.
2. From `C:\xampp\htdocs` run:

```powershell
git init
git checkout -b modular-version
git add .
git commit -m "Modularize includes, add docs and tests"
git remote add origin https://github.com/Udaykumar940/electricity-billing-system.git
git push -u origin modular-version
```

If the remote doesn't exist, create a repo at https://github.com/new first (name: `electricity-billing-system`). Use a Personal Access Token (PAT) for HTTPS authentication or configure SSH.

If you want, I can prepare the remote-create commands using `gh` (GitHub CLI) or generate a small PowerShell push script — tell me which you prefer.
