# LaporHAM

Bilingual civic-tech human rights reporting and democracy aspiration portal built with **Laravel 13**, **PHP 8.5**, **Tailwind CSS v4**, and **PostgreSQL**, engineered as an academic portfolio project following **Secure SDLC** principles. Grounded in the three Asta Cita pillars (*Pancasila Ideology*, *Participatory Democracy*, and *Human Rights Protection*), the application ships with a *fail-closed* production lock and a stateless cookie-backed interactive demo mode.

**Live Demo (Stateless Portfolio Demo Mode):** [lapor-ham-production.up.railway.app](https://lapor-ham-production.up.railway.app)

> **Public Preview Notice:** The live deployment runs with `PORTFOLIO_LOCK_MODE=true` and `PORTFOLIO_DEMO_MODE=true`. Visitors can sign in with a single click as a simulated citizen and try report submission without database or disk writes. Registration, password reset, profile editing, evidence storage uploads, and all `/admin/*` endpoints remain locked behind HTTP `404`. Never enter real NIK numbers, phone numbers, or sensitive personal reports on the public demo.

---

## Core Features

- **Editorial Landing Page & Bilingual UI (ID/EN):** Presents the three Asta Cita pillars, a four-stage reporting workflow, and stateless query-based language switching (`?lang=id|en`, defaulting to `id`) via `SetLocale`.
- **Stateless Interactive Demo Mode** *(active when `PORTFOLIO_LOCK_MODE=true` and `PORTFOLIO_DEMO_MODE=true`)*:
  - One-click simulated citizen sign-in at `/login` with no empty password input to avoid collecting real credentials.
  - Combines 3 static bilingual seed reports (`DemoReportCatalog`, IDs `1..3`) stored in PHP with up to 2 visitor-created FIFO reports stored inside the encrypted session cookie (IDs starting at `101`).
  - Dynamic-year simulation ticket codes (`SIM-{year}-XXXX` via `random_int()`), offline Indonesian region autocomplete (`public/data/wilayah-id.json`), live UTF-8 byte counters (`demo-byte-counter.js`), pre-cookie NIK/phone masking, and simulated `text/plain` evidence downloads with `X-Content-Type-Options: nosniff`.
- **Full Citizen Reporting & Ticket Tracking** *(active in local/full deployments)*: Report creation, history listing, ticket detail timeline, server-side NIK/phone masking, dynamic-year cryptographic ticket codes, and authorized evidence downloads with no exposed local storage routes.
- **Authentication & Account Management** *(locked in public demo)*: Registration, login/logout, non-enumerating token-based forgot/reset password flows, and profile/password updates.
- **Admin Verification Panel & Security Audit Logs** *(locked in public demo)*: Report triage dashboard, status updates, two-step admin MFA verification with throttled resend, and DB-aggregated security event logs.

---

## Security Architecture & Secure SDLC

| Layer | Implementation | Purpose |
| --- | --- | --- |
| **Fail-Closed Portfolio Lock** | Global `EnforcePortfolioLock`, `App\Support\PortfolioLock`, `config/portfolio.php` | Denies all non-public routes and methods by default outside `local`/`testing`. `PortfolioLock::isDemoEnabled()` activates only when both `PORTFOLIO_LOCK_MODE=true` and `PORTFOLIO_DEMO_MODE=true`, while `isEnabled()` remains `true`. |
| **Strict Routing & Anti-Spoofing** | `\A...\z` regex allowlists and `hasMethodSpoofing()` | Rejects trailing newlines, malformed IDs, `X-HTTP-Method-Override`, and `_method` spoofing in query/body before hitting any route handler. |
| **Anti-Enumeration** | Uniform HTTP `404` (`{"message": ""}` for JSON clients) | Keeps `/register`, `/lupa-sandi`, `/reset-sandi/*`, `/profil*`, `/admin/*`, `/admin/mfa*`, `/admin/security-logs`, and `/storage/*` indistinguishable from nonexistent routes. |
| **Stateless Cookie & Zero-Write Demo** | `DemoSession`, `DemoReportCatalog`, `InterceptDemoAuth`, `EnsureCitizenOrDemo` | Zero reads/writes to `users`, `reports`, or `security_logs` and zero disk uploads (`->store()` / `->move()`). Enforces byte caps (`80 B` title, `80 B` location, `240 B` description) and cookie budget guards (`3650 B` estimated max, `320 B` `_old_input` JSON cap) so `Set-Cookie` stays `< 4096 B` even with multi-byte emoji and validation failures. |
| **Rate Limiting & Log Isolation** | `InterceptDemoAuth` (`RateLimiter`) & guarded `bootstrap/app.php` `429` handler | Caps demo `POST /login` (`10/min/IP`) and `POST /logout` (`20/min/IP`) using SHA-1 hashed IP cache keys, returning direct HTTP `429` + `Retry-After` (ID/EN HTML or JSON) without touching the database. `POST /laporan` uses `throttle:5,1`, and `SecurityLogger::log()` is skipped when demo mode is enabled. |
| **Security Headers & CSP** | `SecurityHeadersMiddleware` | Enforces strict CSP (`default-src 'self'`, `script-src 'self'`, `style-src 'self'`, `font-src 'self' data:`, `img-src 'self' data: blob:`, `connect-src 'self'`, `object-src 'none'`, `frame-ancestors 'none'`, `base-uri 'self'`, `form-action 'self'`, `upgrade-insecure-requests` in production), `HSTS` (`max-age=31536000`), `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy`. |
| **Crawler Blocking** | `X-Robots-Tag: noindex, nofollow` & dynamic `/robots.txt` | Serves `Disallow: /` whenever `PortfolioLock::isEnabled()` is `true`. |
| **Trusted Proxy Hardening** | `config/proxy.php` & `$app->booted()` in `bootstrap/app.php` | Defaults to `null` (fail-closed) and trusts only `X-Forwarded-For`, `X-Forwarded-Proto`, and `X-Forwarded-Port` — explicitly excluding `X-Forwarded-Host` to prevent host header injection. |
| **Container & Nginx Hardening** | Multi-stage `Dockerfile`, `docker/entrypoint.sh`, `docker/nginx.conf` | Runs PHP-FPM + Nginx as non-root `www-data` without Composer in runtime; validates `PORT` and `APP_KEY` fail-closed; strips `HTTP_PROXY` and `X-Powered-By`; blocks direct access to dotfiles (`/.env`, `/.git/HEAD`); serves hashed Vite assets with a single `Cache-Control: public, max-age=31536000, immutable`. |

*Note on unlocked mode:* In `SecurityHeadersMiddleware`, when `PortfolioLock` is disabled, `connect-src` still permits `https://nominatim.openstreetmap.org` and `geolocation=(self)` as a legacy allowance from before report location entry migrated to the offline `public/data/wilayah-id.json` dataset.

### Demo Mode Route Surface

| Method | Allowed Path | Handler |
| --- | --- | --- |
| `GET`, `HEAD` | `/`, `/up`, `/robots.txt` | Public landing page, health check, crawler policy |
| `GET`, `HEAD` | `/login` | One-click demo sign-in page (`demo.auth`) |
| `POST` | `/login`, `/logout` | Demo session start/clear with isolated `RateLimiter` (`10/min`, `20/min`) |
| `GET`, `HEAD` | `/laporan-saya`, `/laporan/buat` | Seed + session reports list & creation form (`citizen.auth`) |
| `POST` | `/laporan` | Cookie-only simulated submission (`throttle:5,1`, `citizen.auth`) |
| `GET`, `HEAD` | `/laporan/{id}`, `/laporan/{id}/bukti` | Seed or caller-owned demo report detail & synthetic evidence (`id`: `1..999999`) |

---

## Architecture & Diagrams

![LaporHAM Four-Layer System Architecture](docs/diagram/Diagram%20Arsitektur%20Empat%20Lapis%20Sistem%20LaporHAM.drawio.png)

All system design and Secure SDLC diagrams are stored in `docs/diagram/`:

- [Four-Layer System Architecture](docs/diagram/Diagram%20Arsitektur%20Empat%20Lapis%20Sistem%20LaporHAM.drawio.png)
- [Security Assessment & Application Hardening Workflow](docs/diagram/Alur%20Tahapan%20Security%20Assessment%20dan%20Application%20Hardening.drawio.png)
- [Entity Relationship Diagram (ERD)](docs/diagram/ERD-Laporan%20ham.png)
- [Use Case Diagram](docs/diagram/Use%20Case%20Diagram.png)
- [Citizen Report Submission Flow](docs/diagram/Pengajuan%20Laporan%20HAM%20%28Warga%20-%20Pelapor%29%20-%20Landscape.png)
- [Admin Verification & Follow-Up Flow](docs/diagram/Verifikasi%20%26%20Tindak%20Lanjut%20Laporan%20%28Admin%29%20-%20Landscape.png)

### Remediation Branch History

Historical milestone branches are intentionally preserved in the repository to document the Secure SDLC progression:

`v1-vulnerable` -> `v2-patched` -> `v2.1-ui-polish` -> `master` (hardened, bilingual editorial UI, stateless demo mode)

---

## Tech Stack

- **Backend:** PHP 8.5, Laravel 13
- **Frontend:** Tailwind CSS v4 (`@tailwindcss/vite`), Vite 8, `laravel-vite-plugin`, self-hosted fonts (`@fontsource/inter`, `@fontsource/plus-jakarta-sans`), and subsetted `material-symbols-outlined` (`8.58 kB` WOFF2 generated via `scripts/subset-material-symbols.py` from `resources/fonts/material-symbols-icons.txt`)
- **PHP Extensions:** `PDO`, `pdo_pgsql`, `pdo_sqlite` (local/testing), `pgsql`, `bcmath`, `intl`, `zip`, `mbstring`, `opcache`
- **Container & Deployment:** Docker (Node 22 + PHP 8.5-FPM), Nginx, Railway PaaS (auto-deploy from `master`)
- **Testing:** PHPUnit via `php artisan test`

---

## Running Locally

Use `APP_ENV=local` to unlock all features for local testing with synthetic data (tested on WSL Ubuntu, Linux, and Laragon):

```bash
git clone [https://github.com/Khalilfwz/lapor-ham.git](https://github.com/Khalilfwz/lapor-ham.git)
cd lapor-ham
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
php artisan serve
```

If you modify frontend assets or icon subsets, run `npm install && npm run build`. Leave `TRUSTED_PROXIES` empty locally when running without a reverse proxy to keep proxy handling fail-closed.

To preview the public stateless demo mode locally, set `PORTFOLIO_LOCK_MODE=true`, `PORTFOLIO_DEMO_MODE=true`, and `SESSION_DRIVER=cookie` in `.env`, then run `php artisan config:clear`.

---

## Production Configuration (Railway)

| Variable | Demo Value | Notes |
| --- | --- | --- |
| `APP_ENV` | `production` | Enables production policies including HSTS and `upgrade-insecure-requests`. |
| `APP_DEBUG` | `false` | Prevents stack trace or environment leaks. |
| `APP_KEY` | `base64:...` (32 bytes) | Stored in platform secrets; never committed. |
| `PORTFOLIO_LOCK_MODE` | `true` | Defaults to locked outside `local` and `testing`. |
| `PORTFOLIO_DEMO_MODE` | `true` | Ignored unless `PORTFOLIO_LOCK_MODE=true`. Set `false` for lock-only mode. |
| `TRUSTED_PROXIES` | `*` | Required behind Railway's edge proxy for HTTPS detection and HSTS; never expose directly without a proxy. |
| `SESSION_DRIVER` | `cookie` | Stateless encrypted cookie storage for the zero-DB-write demo. |
| `SESSION_SECURE_COOKIE` | `true` | Sends session cookie over HTTPS only. |
| `SESSION_HTTP_ONLY` | `true` | Blocks JavaScript access to the session cookie. |
| `SESSION_SAME_SITE` | `lax` | Mitigates CSRF on cross-site requests. |
| `CACHE_STORE` | `file` | Single-replica rate-limit store for the demo container. |

Variable changes on Railway require a redeploy because `docker/entrypoint.sh` runs `config:cache`, `route:cache`, and `view:cache` at container startup.

---

## Testing & Verification

Run `php artisan test` to execute the full unit and feature suite covering:

- `PortfolioLockTest`: Lock-only allowlist (`GET`/`HEAD`), uniform `404` + security headers on sensitive endpoints, hidden links on `/`, and unlocked auth routes.
- `PortfolioDemoGateTest`: Fail-closed flag coupling, `\A...\z` regex allowlist, malformed path rejection, trailing newline checks, and `_method` / header spoofing defense.
- `PortfolioDemoModeTest`: Demo CTA visibility, zero-DB cookie login, FIFO + pre-cookie masking, zero-disk upload handling, actual `Set-Cookie < 4096 B` verification with multi-byte emoji overflow, session expiry, and `SecurityLogger` bypass on `429`.
- `PortfolioDemoThrottleTest`: Isolated `InterceptDemoAuth` rate limits (`10/min` login, `20/min` logout), ID/EN HTML & JSON `429` + `Retry-After`, zero DB queries, and bypass when demo mode is off.
- `ProductionHardeningTest`: `robots.txt`, CSP/security headers (locked vs unlocked), absent local storage routes, `SecurityLogger` channel config, and `X-Forwarded-Host` exclusion.
- `LocaleSwitchTest`, `AuthLocaleTest`, `ReportsProfileLocaleTest`, `AdminMfaLocaleTest`, `TechDebtHardeningTest`: ID/EN localization, inline error handling, RBAC + MFA flow, DB-level audit KPIs, dynamic-year cryptographic ticket codes, offline `wilayah-id.json` validation, and Nginx cache rules.

---

## Prerequisites for Full Production Launch

Before disabling `PORTFOLIO_LOCK_MODE` for real citizen submissions:

1. **Persistent PostgreSQL:** Provision a managed PostgreSQL instance with migrations and automated backups.
2. **Centralized Session & Cache:** Move `SESSION_DRIVER` and `CACHE_STORE` to `database` or `redis` for server-side session revocation and shared rate limiting across replicas/redeploys.
3. **Transactional SMTP:** Configure production SMTP for admin MFA codes and password reset links.
4. **Private Object Storage:** Store evidence attachments in S3-compatible private storage or a persistent private volume served strictly through authorized controllers.
5. **Data Governance & Key Rotation:** Define retention/privacy policies, key rotation using `APP_PREVIOUS_KEYS`, and remove legacy `nominatim.openstreetmap.org` / `geolocation=(self)` allowances from `SecurityHeadersMiddleware`.

---

## Author

Built by **Khalil Fawwaz Assadel** ([@Khalilfwz](https://github.com/Khalilfwz)).
