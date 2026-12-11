# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel 12 (PHP 8.2+), Blade templates, Tailwind CSS, Alpine.js, Vite (Node 24), and MySQL 8 / MariaDB under XAMPP (`dearfuture` database), deployed for public production web use.

## Users

- **Sender (primary):** Everyday, non-technical individuals writing a private letter to their future self (e.g. a milestone birthday, a year-ahead reflection) or to someone they care about, without wanting to create an account or learn security jargon.
- **Recipient:** A person receiving a future-dated letter via email link on the scheduled day, who wants a warm, private reading experience with any attached keepsake photos in a stacked photocard collage, the option to save the letter as a PNG, JPG, or WebP image, and simple one-click opt-out or abuse reporting if unwanted.
- **Admin:** An operator signing in via a configurable private admin URL (`ADMIN_PATH`) to monitor delivery queue health, retry failed deliveries, manage email/domain blocklists and abuse reports, adjust system limits, and inspect audit logs — while remaining 100% blind to letter contents.

## Product Purpose

DearFuture lets anyone write, seal, and schedule a private letter for future delivery without creating an account. Success means a first-time visitor trusts the service immediately, writes and seals a letter in plain everyday language, receives a meaningful opening ritual on the delivery day, and knows nobody — not even DearFuture's own admins — can peek inside sealed letters.

## Positioning

Account-free, sealed-until-arrival future letter delivery combining server-side encryption by default, optional browser-side "secret phrase" locking where the server never sees the phrase or plaintext, anti-harassment guardrails (mandatory sender email verification, minimum 1-day delay, named non-anonymous sending to others, recipient opt-out), and a content-blind admin architecture.

## Operating Context

- **Writing ritual (`/write`):** Single-column writing experience with a live preview of the chosen paper theme, quick date presets (6 months, 1 year, 3 years, 5 years), custom date, or Surprise Date range (random arrival date hidden even from the sender until delivery day), timezone and delivery-hour selection, and collapsible optional sections (letter title, paper style, Today's snapshot mood + rotating reflection prompt, optional keepsake photos up to 3 images / 2 MB combined, optional secret phrase lock).
- **Verification & management (`/verify/{code}`, `/manage/{code}`):** Sender confirms email within 24 hours to seal the letter, then receives a private manage link to check status, change sender/recipient email, or cancel and permanently delete — never to read or edit the sealed contents.
- **Delivery & opening ritual (`/open/{code}`):** Delivery emails contain zero letter contents and link to `/open/{code}`. Early visits show a sealed envelope and countdown (or hidden-date notice for Surprise Date). On arrival day, an interactive wax-seal opening animation unlocks the letter (with optional secret phrase prompt), displays the letter on its chosen paper theme with any attached keepsake photos in an interactive Stacked Photo Collage and Today's snapshot, offers Save as image (PNG, JPG, or WebP), and gives the sender link a permanent delete option.
- **Safety & transparency (`/preferences/{code}`, `/report/{code}`, `/how-it-works`, `/privacy`):** Plain-English recipient opt-out, content-blind abuse reporting, and accessible guides.
- **Admin operations (`/admin/login`, `/admin`, `/admin/deliveries`, `/admin/moderation`, `/admin/settings`):** Aggregate delivery metrics, trend charts, failed delivery retry, masked emails (`a***@example.com`), exact-email HMAC hash lookup, blocklist/opt-out management, and immutable audit logs.

## Capabilities and Constraints

- **No public accounts or login** for senders or recipients; no public wall or gallery of letters; no video/audio/document attachments (optional keepsake photos up to 3 images / 2 MB total only); no read receipts; no editing or reading after sealing; English only (no language switcher).
- **Mandatory plain-English public copy:** Zero technical, cryptographic, or infrastructure jargon on public pages or user emails. Banned public terms include: *Encryption, E2EE, AES-GCM, ciphertext, Token, hash, UUID, payload, Queue, cron, scheduler, worker, job, Database, record, server, API, Verification token expired, Decryption failed, Rate limit exceeded*. Approved everyday replacements: *Private lock, sealed letter, secret phrase, private link, letter link, confirmation link, scheduled delivery, on its way, DearFuture, saved letter*.
- **Public screen exclusions:** Public screens must exclude dashboard layouts, metric cards, and technical status badges.
- **Four v1 letter paper themes (required product capability):** Classic Ivory (default), Midnight Ink, Botanical Sage, Vintage Postcard.
- **Interactive wax-seal opening control** on the letter reveal page, interactive Stacked Photo Collage for keepsake photos, and Save as image (PNG, JPG, WebP) support.
- **Security & anti-abuse rules:** Minimum 1-day delivery delay, default 10-year max, mandatory sender email verification (24h expiry), Cloudflare Turnstile (with honeypot + timing fallback locally), non-anonymous sending to others, HTML allowlist sanitization (`p`, `strong`, `em`, `blockquote`, `ul`, `ol`, `li`, `br`).

## Brand Commitments

- **Name:** DearFuture.
- **Voice:** Warm, calm, trustworthy, plain everyday English written for non-technical readers.
- **Binding PRD visual notes:** Public pages use cream and paper-tinted backgrounds, serif fonts for letter body text, sans-serif fonts for form controls, wide reading margins, and a wax-seal opening control on the letter page; senders choose among Classic Ivory, Midnight Ink, Botanical Sage, and Vintage Postcard paper themes.
- **Assets:** No existing logo, wordmark, photography, or brand files yet; all brand visuals are created fresh.

## Evidence on Hand

- Full product specification in [PRD.md](file:///home/syam/xampp/htdocs/dearfuture/PRD.md).
- **Absences (do not fabricate):** No live user counts, letter volume claims, press logos, testimonials, or real user letters exist yet. Illustrative sample letters, moods, and reflections used to demonstrate the product must be authored at full fidelity and clearly labeled as synthetic examples.

## Product Principles

1. **Human warmth over technical theater:** Privacy and delivery reliability are felt through calm ceremony and plain English, never through cryptographic or server jargon.
2. **Sealed means sacred:** Once sealed, neither sender nor admin can peek inside; every state before delivery reinforces patience and anticipation.
3. **Zero-friction sincerity:** Anyone should be able to sit down and write a meaningful letter without creating an account or facing dashboard clutter.
4. **Trust through transparency and control:** Non-anonymous sending to others, effortless recipient opt-out, and permanent sender deletion make future letters safe for everyone.
5. **Strict separation of worlds:** Public surfaces feel like personal correspondence and stationery; the admin panel is an uncluttered, strictly content-blind operational tool.

## Accessibility & Inclusion

- Readable typography with wide margins and clear contrast across all four paper themes (including dark Midnight Ink and light parchment/sage grounds).
- Full keyboard accessibility and reduced-motion fallbacks for interactive rituals (such as the wax-seal opening animation) and clean image export (PNG, JPG, WebP).
