# ThreatPeek Demo

Static portfolio demo based on the UI and flow of the original [multi-scanner-web app](https://github.com/ghifaripg/multi-scanner-web). This repository publishes the browser-only version on GitHub Pages:

**Live website:** https://ghifaripg.github.io/multi-scanner-demo/

GitHub Pages cannot execute the original Laravel/PHP backend. This demo keeps the ThreatPeek branding, home page, scanner choices, report/history views, and safety tips while replacing network scanning with random example results.

## Demo login

Both accounts use password `demo123`:

| Role | Email |
| --- | --- |
| Admin | `admin@demo.test` |
| User | `user@demo.test` |

The role is shown in the navigation. Both accounts have the same demo access. The login is a browser-side demo gate, not secure authentication; there is no registration flow.

## Demo behavior

- URL, `.exe`/`.pdf`, and `.eml` scanner flows are available.
- Each scan result is selected randomly from **Safe**, **Suspicious**, and **Not Safe**. The target is not analyzed and no request is sent to the scanner APIs from the original app.
- File selection only uses the filename for display. File contents are not read or uploaded.
- Scan records and the signed-in demo account are stored in `sessionStorage` for the current browser tab, up to 30 records. They clear when the tab session ends or when cleared from History.
- Report details are fabricated sample values. Downloading a report creates a local text file marked as simulated.
- Sample home page records use fictional example targets.

Do not enter real or sensitive data. The warning shown in the app is intentional: this demo cannot determine whether a real URL, file, or email is safe.

## Preview locally

Open `docs/index.html` in a browser. The site is deployed automatically from the `docs/` folder when changes are pushed to `main` using `.github/workflows/deploy-pages.yml`.
