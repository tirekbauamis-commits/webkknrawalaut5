# Hosting KKN-PLP Rawa Laut 5

## GitHub repository

Create a private repository named `kkn-plp-rawa-laut-5`, then push this project to its `main` branch. GitHub Actions runs the frontend build and checks the PHP syntax on each push.

Keep the repository private while it contains unpublished group material. Never commit `api/admin-config.local.php`, database passwords, hosting credentials, or real member data that should not be public. `.gitignore` excludes the local admin password file and local uploads.

## Website and admin hosting

Use a web host that supports PHP 8.2 or newer and MySQL/MariaDB. GitHub Pages cannot run the PHP API or MySQL database, so it cannot provide shared, permanent admin edits for this project.

1. Build the site with `npm ci` and `npm run build`.
2. Upload the project PHP files, the generated `dist/` directory, and the contents of `api/` to the host's document root. Do not upload `node_modules/`, `.git/`, local logs, or `api/admin-config.local.php` from a development computer.
3. Create a MySQL database and database user in the hosting control panel. Import `database/schema.sql` using phpMyAdmin.
4. Configure database credentials for PHP using the host's environment settings, or edit `api/config.php` to match the database account if the host does not provide environment variables.
5. Copy `api/admin-config.example.php` on the server to `api/admin-config.local.php` and set a unique admin password. Keep this local config out of Git.
6. Give the PHP process write permission to `uploads/` so member and weekly activity photos can be stored.
7. Open the host's website URL, then test public viewing and admin sign-in. Admin changes are written through the PHP API to MySQL and `uploads/`.

The repository is the source of the code; the PHP host serves the live website and stores its data. To update the live site, push code to GitHub, rebuild with `npm run build`, and upload the updated project files to the PHP host. The database and `uploads/` should be retained during code updates.

## GitHub setup from this computer

After creating the repository on GitHub, open PowerShell in the project folder and run:

```powershell
git add -A
git commit -m "Prepare KKN-PLP Rawa Laut 5 website"
git remote add origin https://github.com/USERNAME/kkn-plp-rawa-laut-5.git
git push -u origin main
```

Replace `USERNAME` with the GitHub account or organization that owns the repository. GitHub will ask you to sign in during the push if this computer is not authenticated.
