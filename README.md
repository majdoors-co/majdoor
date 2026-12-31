# Website

This repository contains a website built with HTML, CSS, JavaScript, and static assets.

## Publish with GitHub

Replace `OWNER/REPOSITORY` with your GitHub account or organization and repository name. These examples use `main`; replace it with your deployment branch if different.

### First-time setup

If this folder is not already a Git repository, initialize it and make the first commit:

```bash
git init
git branch -M main
git add .
git commit -m "Initial website"
```

Connect it to the GitHub repository and push:

```bash
git remote add origin https://github.com/OWNER/REPOSITORY.git
git remote -v
git push -u origin main
```

If `origin` is already configured, do not add it again. Check or update it with:

```bash
git remote -v
git remote set-url origin https://github.com/OWNER/REPOSITORY.git
```

### Push website changes

Run these commands from the project folder whenever you want to publish new changes:

```bash
git status
git add .
git commit -m "Fix : Deploy website changes"
git push
git push -u origin main
```

For the run locally:

```bash


python3 -m http.server 8080 --directory /Users/sumit/Desktop/ravi/public_html
```

To push a particular branch by name:

```bash
git push origin main
```

### Hostinger FTP deployment

The workflow at `.github/workflows/deploy.yml` runs on pushes to `main` and can also be started manually from the repository's **Actions** tab. It is intentionally configured with `dry-run: true`; it previews file changes and does not modify the live site.

Configure these under **Settings → Secrets and variables → Actions**:

- Secrets: `FTP_SERVER`, `FTP_USERNAME`, and `FTP_PASSWORD`.
- Repository variable: `FTP_SERVER_DIR` must be set exactly to `./`, because the FTP login root is the website's `public_html` directory. Add it as a repository variable, not as a secret; the workflow stops before connecting for any other value.

The workflow uses explicit FTPS on port 21 with strict certificate validation. Set `FTP_SERVER` to the Hostinger-provided hostname that matches the FTP certificate; a hostname or IP that does not match will fail safely before deployment.

The workflow excludes uploads, PHP, environment files, database/config files, server `.htaccess`, generated-data folders, development metadata, and `README.md`. It does not enable `dangerous-clean-slate`. Review the dry-run output under **GitHub → Actions → Deploy to Hostinger (dry run)** before authorizing any live deployment; do not turn off dry-run until the target and proposed file changes are verified.

To inspect runs with the GitHub CLI:

```bash
gh auth login
gh run list --workflow deploy.yml --branch main
gh run rerun RUN_ID
gh run watch RUN_ID
```

Replace `RUN_ID` with the run ID shown by `gh run list`. To rerun only failed jobs:

```bash
gh run rerun RUN_ID --failed
```

### Push again after a rejected push

If someone else pushed to the same branch, first bring those changes into your local branch, then push again:

```bash
git pull --rebase origin main
git push origin main
```


If Git reports conflicts, resolve them in the affected files, then continue:

```bash
git add .
git rebase --continue
git push origin main
```

To cancel the rebase and return to its starting point:

```bash
git rebase --abort
```

Avoid `git push --force` on shared branches because it can overwrite other people's commits. Only if you intentionally need to replace remote history, coordinate first and use the safer variant:

```bash
git push --force-with-lease origin main
```

### Check deployment status

```bash
git status
git log -5 --oneline
git remote -v
gh run list --workflow deploy.yml --branch main
```

Deployment logs and dry-run details are available by opening the run in the repository's **Actions** tab.
