# MultiScanner Demo

A portfolio demo of a multi-scanner dashboard built with Laravel. It uses sample activity and session-only interactions to demonstrate the interface without connecting to a scanner service or storing user-created records in a database.

**Live static demo:** https://ghifaripg.github.io/multi-scanner-demo/

The GitHub Pages version is in `docs/`. It runs entirely in the browser; the Laravel source remains available in the repository for the server-backed implementation.

## Demo accounts

Both accounts use password `demo123`:

| Role | Email |
| --- | --- |
| Admin | `admin@demo.test` |
| User | `user@demo.test` |

The role is shown in the dashboard profile. The accounts demonstrate the login flow; this portfolio demo does not provide different permissions by role. GitHub Pages is static hosting, so this login is a demo-only browser-side gate and is not secure authentication.

## Run locally

Requirements: PHP 8.2+, Composer, and Node.js/npm.

```sh
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Open the local URL printed by `php artisan serve`. No database migration is needed for demo activity: added scans are stored in the Laravel session and are cleared when that session expires or is reset. Use a file session driver for a database-free local setup. To preview the GitHub Pages version locally, open `docs/index.html` in a browser.

## Demo behavior

- The dashboard includes illustrative sample records and counters.
- New scan results are randomly selected from Clean, Review, and Threat. They do not inspect the submitted target.
- User-created scan records are kept in the current session, with a maximum of 20 records.
- In the GitHub Pages version, the demo login and scan records use `sessionStorage` in the browser tab.
- The UI displays a warning that results are simulated and should not be used for security decisions.
- No real scanner integration, production authentication, or durable user data storage is included.

Only use the published demo credentials. Do not enter real or sensitive data.

## GitHub Pages

The site is published from `docs/` by the GitHub Actions workflow in `.github/workflows/deploy-pages.yml`. Pushes to `main` redeploy it automatically. GitHub Pages cannot run the Laravel/PHP server; the `docs/` version implements the portfolio demo as a static browser app.
