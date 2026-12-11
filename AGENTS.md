# DearFuture Agent Rules

DearFuture is a Laravel 12 (PHP 8.2+), Blade, Tailwind CSS v4, Alpine.js, Vite, and MySQL (`dearfuture` on XAMPP) web application for account-free, sealed-until-arrival future letters.

## Reference Documents

- **[PRD.md](PRD.md)** — Read before modifying routes, database schema, hybrid encryption, scheduling/queue jobs, mail flows, anti-abuse controls, public copy, or v1 acceptance criteria.
- **[DESIGN.md](DESIGN.md)** — Read before editing Blade views, CSS tokens, typography, the four stationery stocks, wax-seal/print rituals, motion, or Admin Operations Console styling.
- **[PRODUCT.md](PRODUCT.md)** — Read when checking v1 non-goals, user roles, brand voice, or synthetic-sample labeling rules.

---

## 1. Component-Based Project Structure

Build both UI and backend from small, composable units with clear ownership.

### Frontend & Blade Components

Organize Blade UI around reusable anonymous or class-based components under `resources/views/components/`:

```text
resources/views/
├── components/
│   ├── ui/          # Primitives: button, input, alert, collapsible-panel, confirm-delete, empty-state
│   ├── layout/      # Shared chrome: archival-rail, mobile-header, public-footer, admin-sidebar
│   ├── stationery/  # Four-stock fidelity: paper-card, letter-sheet, theme-selector, mood-chips, snapshot-block
│   ├── write/       # Composer units: recipient-toggle, rich-editor, schedule-picker, secret-phrase-panel, live-preview
│   ├── open/        # Opening ritual: sealed-envelope, countdown-display, wax-seal-control, phrase-unlock-form, print-bar
│   ├── manage/      # Pre-delivery controls: status-summary, email-change-form, cancel-letter-box
│   ├── admin/       # Content-blind console: metric-card, volume-chart, queue-health-panel, delivery-row, audit-log-row
│   └── mail/        # Email blocks: envelope-shell, primary-button, recipient-safety-footer
├── layouts/         # Document shells (public.blade.php, admin.blade.php)
├── mail/            # Mailable views (verification, manage-link, delivery, opt-out-notice, delivery-failed-notice)
├── admin/           # Route-level Admin Operations Console pages
└── *.blade.php      # Route-level public pages (home, write, verify, manage, open, preferences, report, how-it-works, privacy)
```

- **Pages compose components**: Route views assemble layout and domain components with explicit `@props([...])`. Split any Blade view exceeding ~150 lines into focused child components. When modifying existing large preview views (`home.blade.php`, `write.blade.php`, `open.blade.php`), extract touched sections into `components/` instead of adding to the monolith.
- **Single source of truth for paper themes**: Render all four stocks (`classic-ivory`, `midnight-ink`, `botanical-sage`, `vintage-postcard`) through shared `components/stationery/` components so Home previews, the `/write` live preview, and `/open/{code}` reading sheets stay visually identical.
- **Modular JavaScript**: Place interactive modules in `resources/js/components/` (such as `secret-phrase-lock.js`, `html-sanitizer.js`, `letter-composer.js`, `letter-opener.js`, `suminagashi-drift.js`) and register Alpine components (`Alpine.data(...)`) in `resources/js/app.js`. Pass server values through JSON `data-*` attributes or `@js(...)` props so Blade views stay free of multi-line inline `<script>` or large inline `x-data` objects.
- **Self-hosted assets & clean print**: Serve fonts exclusively from `public/fonts/` and raster plates from `public/assets/plates/` (zero external CDNs). Mark navigation rails, ink washes, theme switchers, and safety/delete bars with `.no-print` so `/open/{code}` prints cleanly on white paper.

### Backend Modularity

Keep controllers **thin** (HTTP input/response orchestration only). As real persistence replaces the initial preview handlers in `DearFutureController` and `AdminController`, split routes into focused controllers (e.g., `WriteLetterController`, `VerifyLetterController`, `ManageLetterController`, `OpenLetterController`, `RecipientSafetyController`, and `Admin\*Controller`) and separate responsibilities by layer:

- `app/Services/` — Domain and security logic: `LetterEncryptionService` (server-side Laravel `Crypt` for standard letters), `EmailPrivacyService` (HMAC-SHA256 peppered lookup hashes and `a***@example.com` masking), `HtmlSanitizerService` (strict tag allowlist), `AccessLinkService` (code generation, hashing, expiration, revocation), `LetterSchedulingService` (timezone-to-UTC conversion, bounds, Surprise Date sampling), `AbuseGuardService` (Turnstile + local honeypot/timing fallback, blocklist/opt-out checks, daily quotas), and `AdminAuditService`.
- `app/Http/Requests/` — Dedicated Form Request classes for all validation, custom plain-English messages, and request-level checks (`StoreLetterRequest`, `UpdateRecipientEmailRequest`, `UpdateSenderEmailRequest`, `SubmitAbuseReportRequest`, `AdminLoginRequest`, `UpdateSystemSettingsRequest`, `AddBlocklistEntryRequest`).
- `app/Enums/` — PHP 8.2+ backed enums as the single source of truth for `LetterStatus`, `EncryptionMode`, `PaperTheme`, `LetterMood`, `RecipientMode`, `AccessLinkRole`, `AbuseReportStatus`, and `BlocklistType`.
- `app/Models/` — Eloquent models with explicit `$fillable`, enum casts, and a dedicated content-blind scope on `Letter` (e.g., `scopeAdminMetadata()`) that selects only non-content columns and excludes encrypted payloads and `secret_phrase_hint`.
- `app/Jobs/` & `app/Mail/` — Queued delivery and notification jobs on the `database` driver (3 attempts with exponential backoff) paired with sealed-envelope Mailables that contain zero plaintext letter content.
- `app/Console/Commands/` — CLI and scheduled commands: `dearfuture:create-admin` (sole path for creating admin accounts), the every-minute due-letter dispatcher, and the hourly 24-hour unverified-letter cleanup command.
- `app/Policies/` — Authorization checks for the dedicated `admin` guard and access-link role/state transitions (verify, manage, open, opt-out, report).

---

## 2. Code Readability Standards

Write code that a new developer or fresh agent session understands on the first read.

- **Formatting**: Format all PHP files with Laravel Pint (`./vendor/bin/pint`). Match Laravel conventions for Blade templates and ES modules.
- **Language & copywriting boundary**:
  - Write all code identifiers (classes, methods, variables, migrations, route names, tests, commit messages) in **English**.
  - Write all public UI labels, buttons, validation messages, flash notices, and user emails in **plain everyday English** (v1 is English-only with no language switcher).
  - Keep technical, cryptographic, and infrastructure terms strictly inside code and Admin Operations screens; on public screens and user emails, use approved everyday wording (`private lock`, `sealed letter`, `secret phrase`, `private link`, `letter link`, `confirmation link`, `scheduled delivery`, `on its way`, `DearFuture`, `saved letter`) rather than banned terms (`encryption`, `E2EE`, `AES-GCM`, `ciphertext`, `token`, `hash`, `UUID`, `payload`, `queue`, `cron`, `scheduler`, `worker`, `job`, `database`, `record`, `server`, `API`). Check `PRD.md` for the full replacement table.
- **Clear naming**: Use explicit domain names (`calculateDeliverAtUtc`, `isEligibleForUnlock`, `maskEmailForAdmin`, `hashEmailWithPepper`, `sanitizeLetterHtml`). Write full words rather than cryptic abbreviations (`$letter` instead of `$ltr`, `$recipientEmail` instead of `$rcpt`, `$accessLink` instead of `$lnk`).
- **Flat, simple logic**:
  - Favor **early returns and guard clauses** over deep `if/else` trees (keep nesting ≤ 3 levels).
  - Keep methods single-purpose (~30–40 lines max). Extract a private helper or service method whenever a function mixes validating, encrypting/sanitizing, persisting, and dispatching jobs.
- **Explicit types**: Declare parameter types, return types, and typed properties on all PHP classes, Services, Jobs, Enums, Models, and Form Requests.
- **Intent-only comments**: Comment *why* a non-obvious domain or security constraint exists (e.g., why `/open/{code}` returns zero ciphertext before `deliver_at_utc`, why PBKDF2 runs ≥ 600,000 iterations, why minimum delivery is +1 calendar day, why Surprise Date hides the chosen date on `/manage/{code}`, why admin queries exclude `secret_phrase_hint`); let clear naming explain *what* the code does.

---

## 3. Non-Negotiable Domain & Security Invariants

Preserve these invariants across every change:

- **Sealed-until-arrival**: Before `deliver_at_utc` (UTC), `/open/{code}` returns zero ciphertext in HTML or JSON for both standard and secret-phrase letters. `/manage/{code}` shows status and email/cancel controls only—never letter title, body, mood, or reflection answer. Surprise Date letters hide the exact date on `/manage/{code}` and pre-delivery `/open/{code}`.
- **Hybrid encryption & HTML allowlist**: Standard letters encrypt title, body, mood, and reflection answer server-side with Laravel `Crypt` after HTML sanitization. Secret-phrase letters encrypt in-browser with Web Crypto (`PBKDF2`, `SHA-256`, ≥ 600,000 iterations, 16-byte salt, `AES-GCM`, 12-byte IV) so the server never receives or stores the phrase or plaintext. Both server and client sanitize letter HTML to the exact allowlist: `p`, `strong`, `em`, `blockquote`, `ul`, `ol`, `li`, `br`.
- **Content-blind admin boundary**: Admin queries, controllers, views, and `admin_audit_logs` never select, pass, or render encrypted content columns or `secret_phrase_hint`. Display masked emails (`a***@example.com`) by default, match exact moderation lookups via peppered HMAC-SHA256 hashes, serve admin login from `ADMIN_PATH` (default `/admin/login`), and log every mutating admin action.
- **Zero-leak recipient safety**: Send zero emails to another person before `deliver_at_utc`, require sender name + email when writing to someone else (no anonymous sending to others), check `blocked_emails` and `opt_out_emails` at both submission and delivery time, and include plain-English opt-out (`/preferences/{code}`) and report (`/report/{code}`) links in every email sent to another person.
- **Two distinct visual worlds**: Keep public pages on warm paper stationery (`DESIGN.md`) free of dashboard grids, metric cards, technical status badges, and decorative heading kickers. Keep `/admin/*` flat (`#F5F5F0` canvas, `#0B192F` rail, `#FFFFFF` cards) free of paper grain, ink washes, and wax seals.

---

## 4. Verification Before Finishing

Run these checks to prove changes are clean and complete:

1. `./vendor/bin/pint --test` (or `./vendor/bin/pint` to auto-format touched PHP files).
2. `php artisan test` — all feature and unit tests pass (keep migrations and queries compatible with both SQLite in-memory tests and MySQL 8 / MariaDB `dearfuture`).
3. `npm run build` — whenever touching `resources/css/`, `resources/js/`, or Blade templates.
4. Audit any modified public Blade views, Form Request messages, JS notices, and Mailable views to confirm plain everyday English with zero banned technical jargon.
