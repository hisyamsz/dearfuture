# DearFuture product requirements document

## Overview

DearFuture is a Laravel 12 web application that lets a sender write a private letter to themselves or to another person for delivery on a future date. Senders do not create accounts or log in. A sender enters an email address, confirms ownership through an email link, and seals the letter until the scheduled arrival date. On that date, DearFuture emails a personal link to the recipient and a separate personal link to the sender.

The application targets public production deployment and runs on XAMPP at `/home/syam/xampp/htdocs/dearfuture` with the MySQL database `dearfuture`. Every public page and user email uses English written in everyday language. Public screens exclude technical terms and system jargon.

Admins log in through a dedicated admin page to monitor delivery queues, view aggregate counts, and manage abuse controls. Admins cannot read any letter title, body, mood, reflection answer, or secret phrase hint.

## Goals and non-goals

### Goals

- Let any sender schedule an encrypted future letter without creating an account.
- Protect letter privacy through server-side encryption by default and optional client-side encryption with a secret phrase.
- Block email spam and anonymous harassment through mandatory sender email verification, a minimum 1-day delivery delay, rate limits, bot checks, and recipient opt-out links.
- Deliver every letter on a dedicated web page with a wax-seal opening animation, selectable paper styling, optional keepsake photos in a stacked photocard collage, and PNG, JPG, or WebP image download.
- Keep the admin panel 100 percent blind to letter content while giving admins full control over delivery retries and abuse prevention.

### Non-goals for v1

- Public sender accounts, login pages, or account-based drafts.
- Video, audio, or arbitrary document attachments (optional keepsake photos up to 3 images / 2 MB combined are supported).
- Read receipts or notifications when a recipient opens a letter.
- A public wall or gallery of shared letters.
- Reading or editing letter content after the sender seals the letter.
- A language switcher or non-English translations.
- Public registration for admin accounts.

## User roles

**Sender.** A sender writes a letter to themselves or to another person, confirms their email address, receives a private manage link before delivery, and receives a personal link to open the letter on the delivery date.

**Recipient.** A recipient receives an email with a personal link on the delivery date, opens the letter on DearFuture, views any attached keepsake photos in a stacked photocard collage, saves the letter as a PNG, JPG, or WebP image, and can opt out of future letters or report abuse.

**Admin.** An admin logs in at the configured admin URL to view delivery metrics, retry failed email jobs, block abusive email addresses or domains, review abuse reports, update system limits, and inspect admin audit logs. An admin has no access to letter contents.

## Public copywriting and visual standards

All public pages and user emails use English. Every label, button, error message, and email sentence must address non-technical readers in plain everyday language. Senders and recipients must never see infrastructure, cryptography, or database terms.

### Banned terms and everyday replacements

| Banned public term | Approved public replacement |
| --- | --- |
| Encryption, E2EE, AES-GCM, ciphertext | Private lock, sealed letter, secret phrase |
| Token, hash, UUID, payload | Private link, letter link, confirmation link |
| Queue, cron, scheduler, worker, job | Scheduled delivery, on its way |
| Database, record, server, API | DearFuture, saved letter |
| Verification token expired | This confirmation link has expired. Write a new letter to try again. |
| Decryption failed | That phrase did not unlock this letter. Check your hint and try again. |
| Rate limit exceeded | You have sent several letters in a short time. Wait a little while before writing another. |

### Visual style and paper themes

Public pages use cream and paper-tinted backgrounds, serif fonts for letter body text, sans-serif fonts for form controls, wide reading margins, and a wax-seal opening control on the letter page. Public screens exclude dashboard layouts, metric cards, and technical status badges.

Senders pick from 4 paper themes in v1.

| Paper theme | Visual specification |
| --- | --- |
| Classic Ivory | Cream background, dark charcoal serif text, crimson wax-seal accent |
| Midnight Ink | Deep navy background, pale ivory serif text, muted gold accent |
| Botanical Sage | Pale sage green background, dark slate serif text, olive wax-seal accent |
| Vintage Postcard | Warm parchment background, thin border rules, monospace heading accents |

## Functional requirements

### Writing and sealing a letter

The `/write` page displays a single-column writing form alongside a live preview of the selected paper theme.

Required inputs:

- **Your email.** The sender enters a valid email address.
- **Who is this for.** A toggle switches between Myself and Someone else. Picking Myself sets the recipient email equal to the sender email. Picking Someone else shows the recipient email input and an optional recipient name input.
- **Your name.** This field is optional when writing to Myself and required when writing to Someone else so the recipient knows who wrote the letter.
- **Your letter.** A rich text editor accepts paragraphs, bold text, italic text, block quotes, and bullet lists up to 20,000 characters.
- **When should it arrive.** A date picker offers quick presets, a custom date input, or a Surprise Date range.

Optional inputs placed inside collapsible sections to keep the main form focused on writing:

- **Letter title.** The sender can add a short heading such as "To me on my 30th birthday".
- **Paper style.** The sender picks Classic Ivory, Midnight Ink, Botanical Sage, or Vintage Postcard. Classic Ivory is the default.
- **Today's snapshot.** The sender can pick 1 mood from Hopeful, Grateful, Restless, Reflective, Joyful, or Determined, and answer 1 optional rotating reflection prompt such as "What is one thing you hope you never forget about today?".
- **Add photos.** The sender can optionally attach up to 3 photos (`JPG`, `PNG`, or `WebP`) with a combined total size limit of 2 MB and an optional short caption per photo. Standard letter photos upload to Cloudinary as private authenticated assets; secret-phrase letter photos are encrypted in the browser with AES-GCM before uploading as private authenticated raw blobs.
- **Add a secret phrase.** A toggle enables client-side locking and reveals a secret phrase input, an optional hint input, and a mandatory confirmation checkbox stating that nobody can recover a lost secret phrase.

### Scheduling, timezones, and Surprise Date

- The write page detects the browser timezone on load and lets the sender choose a different timezone.
- Default delivery time is 08:00 in the chosen timezone, and the sender can pick another hour of the day.
- Minimum delivery date is tomorrow, at least 1 calendar day after submission, to block instant email relay abuse.
- Maximum delivery date defaults to 10 years in the future, and admins can adjust this limit in system settings.
- Quick presets set the date to 6 months, 1 year, 3 years, or 5 years from today.
- Surprise Date lets the sender select a window such as between 6 and 12 months from now. When the sender verifies the letter, DearFuture picks a random date inside that window. DearFuture hides that exact date from the sender on both the manage page and the pre-delivery countdown page until delivery day arrives.

### Sender email verification

1. When the sender submits `/write`, DearFuture saves the letter with status `pending_verification` and queues a confirmation email to the sender email address.
2. DearFuture redirects the sender to a status page telling them to check their inbox to seal the letter.
3. Clicking the confirmation link updates the letter status to `scheduled`, records the verification timestamp, generates the secret manage code, and queues a confirmation email containing the private manage link.
4. Confirmation links expire 24 hours after creation.
5. An hourly scheduled command deletes expired `pending_verification` letters and their encrypted data after 24 hours.

### Managing a sealed letter without login

DearFuture emails a private link to `/manage/{code}` right after verification. The manage page enforces the sealed letter rule.

- The sender can view the current delivery status and scheduled date. For Surprise Date letters, the page shows only the chosen window and hides the exact date.
- The sender cannot read, preview, or edit the letter title, body, mood, or reflection answer after sealing.
- The sender can change the recipient email address before delivery.
- The sender can change their own sender email address before delivery. DearFuture emails a confirmation link to the new sender address and replaces the stored address only after confirmation.
- The sender can cancel and delete the letter at any time before delivery. Cancellation removes the letter row, encrypted data, all access links from MySQL, and dispatches queued cleanup to delete any attached `letter_photos` assets from Cloudinary.

### Delivery and opening a letter

- When sending to Myself, DearFuture sends 1 delivery email on the scheduled date.
- When sending to Someone else, DearFuture sends zero emails to the recipient before the scheduled date so the recipient does not learn about the letter early. On the scheduled date, DearFuture sends 1 email to the recipient with a personal link and 1 email to the sender with a separate personal link.
- Delivery emails never contain plaintext letter contents. Every delivery email uses a sealed-envelope layout with a single button linking to `/open/{code}`.
- Opening `/open/{code}` tailors the greeting to the link holder, such as "A letter from your past self", "A letter for you from Alex", or "Your letter to Maya has arrived".
- Opening `/open/{code}` before the scheduled delivery timestamp shows a sealed envelope and a live countdown. Surprise Date letters omit the countdown and state that the letter stays sealed until a surprise day ahead.
- On or after the scheduled delivery timestamp, the page displays an interactive wax-seal opening animation. If the letter uses a secret phrase, the page shows the optional hint and prompts the reader to enter the phrase so the browser can decrypt the letter.
- After opening, the page renders the letter in the chosen paper theme alongside any attached photos as an interactive Stacked Photo Collage, Today's snapshot, and a Save as image control (PNG, JPG, or WebP).
- Delivered letters stay open at their links with no expiration date so readers can return and save copies. The sender link includes a "Delete this letter forever" button with a confirmation dialog that deletes the letter row and all access links from MySQL and dispatches queued cleanup to delete any attached `letter_photos` assets from Cloudinary.

### Recipient opt-out and abuse reporting

- Every email addressed to another person includes two plain links in the footer, "Do not send me letters from DearFuture" and "Report a concern".
- The opt-out link opens `/preferences/{code}` and lets the recipient block their email address from receiving future DearFuture letters with one confirmation click.
- The report link opens `/report/{code}` and lets the recipient submit a short reason for review. Submitting a report creates a moderation entry linked to the letter reference ID and hashed email addresses, without copying or exposing letter content to admins.

## Privacy, encryption, and security

### Hybrid encryption model

DearFuture offers two encryption modes so standard letters unlock on schedule without a password while secret phrase letters hide content even from the server.

**Standard letters.** When the sender leaves the secret phrase toggle off, the Laravel backend encrypts the letter title, letter body, mood, and reflection answer with Laravel `Crypt` before writing to MySQL. Admin queries, models, and Blade views never select or decrypt these encrypted columns.

**Secret phrase letters.** When the sender enables the secret phrase toggle, browser JavaScript derives a 256-bit key using the Web Crypto API with PBKDF2, SHA-256, at least 600,000 iterations, and a random 16-byte salt. The browser encrypts a JSON bundle containing the title, body, mood, and reflection answer using AES-GCM and a random 12-byte initialization vector. The form submits only the Base64 ciphertext, salt, initialization vector, and encryption mode flag to the server. The server never receives or stores the secret phrase. The server stores only delivery timestamps, email addresses, paper theme, and the optional plaintext hint.

### Anti-spam and abuse controls

- Cloudflare Turnstile protects `/write`. When Turnstile keys are absent in local development, the form falls back to a hidden honeypot input and a minimum form-fill timing check.
- Laravel rate limiters throttle letter creation, verification requests, manage actions, and open-page requests by IP address and email hash.
- The backend checks the `blocked_emails` and `opt_out_emails` tables on form submission and again right before sending each email.
- Letters addressed to another person always show the sender name and sender email on delivery. DearFuture rejects anonymous letters addressed to other people.
- The backend sanitizes rich text HTML against an allowlist permitting only `p`, `strong`, `em`, `blockquote`, `ul`, `ol`, `li`, and `br` tags before server-side encryption, and the client sanitizes rendered HTML against the same allowlist before display in both encryption modes.

### Data retention and deletion

- An hourly scheduled command deletes `pending_verification` letters older than 24 hours and dispatches queued cleanup for any attached `letter_photos` assets on Cloudinary.
- Canceling a scheduled letter or clicking "Delete this letter forever" deletes the letter row and its associated access links from MySQL and removes attached `letter_photos` assets from Cloudinary.
- Audit logs record admin actions using masked email strings and never store letter content.

## Edge cases and failure handling

**Opening a link early.** The server compares `deliver_at_utc` against the current UTC time. Before unlock time, the controller returns zero ciphertext to the browser for both standard and secret phrase letters. The view renders only the sealed envelope and either the countdown or the Surprise Date notice.

**Recipient opts out after scheduling.** Before dispatching a scheduled letter to another person, the delivery job checks `opt_out_emails` and `blocked_emails`. If the recipient opted out after the sender scheduled the letter, DearFuture skips the recipient email, sets the recipient delivery status to `suppressed_opt_out`, notifies the sender that the recipient chose not to receive letters, and still sends the sender's own link.

**Email bounce or delivery failure.** Queue workers retry failed mail jobs with exponential backoff across 3 attempts. If all 3 attempts fail, DearFuture sets the delivery status to `failed` so the entry appears in the admin deliveries monitor for manual retry. If the recipient email fails all 3 attempts while the sender email succeeds, DearFuture sends the sender a plain notice stating that the letter could not reach the recipient address.

**Wrong secret phrase.** The browser decrypts secret phrase letters on the user's device. A wrong phrase fails AES-GCM authentication, and the page shows the retry notice and optional hint without reloading. Rate limiting on `/open/{code}` blocks automated scraping of access codes.

**Sender changes email via manage link.** Updating the sender email stores the new address in a pending column and emails a confirmation link to that new address. The existing verified sender email remains active until the sender confirms the new address.

## Admin panel

### Authentication and audit logging

- The admin login route reads its URL path from `ADMIN_PATH` in `.env` and defaults to `/admin/login`.
- Public admin registration does not exist. Operators create admin accounts only through the CLI command `php artisan dearfuture:create-admin`.
- The login route enforces rate limiting by IP address and email address.
- Every mutating admin action writes a row to `admin_audit_logs` containing the admin ID, action name, target reference, timestamp, and IP address.

### Content-blind architecture

The admin layer enforces content blindness in code.

- Admin controllers query a dedicated metadata projection that excludes all encrypted content columns and the secret phrase hint column.
- All admin tables and logs mask email addresses by default. For example, `alex@example.com` displays as `a***@example.com`.
- When moderating spam or honoring an opt-out request, an admin searches by entering the exact full email address. The backend computes an HMAC-SHA256 hash using an application pepper and matches against indexed hash columns.

### Admin modules

**Overview dashboard.** This page displays totals for scheduled, pending verification, delivered, failed, and canceled letters, plus daily and monthly creation charts, delivery charts, and current queue health.

**Deliveries monitor.** This page lists letters by opaque reference code, masked sender email, masked recipient email, encryption mode, scheduled date, and status. Admins can filter by status and trigger a manual retry on failed deliveries. The page shows zero titles, bodies, moods, reflections, or hints.

**Safety and moderation.** This page manages the email and domain blocklist, displays the recipient opt-out list, lists incoming abuse reports with status toggles, and provides exact-email hash search for moderation actions.

**Settings and audit log.** This page lets admins update maximum scheduling years, daily letter quotas per email address, and maintenance mode, and displays the searchable admin audit log.

## Sitemap

### Public routes

| Route | Purpose |
| --- | --- |
| `/` | Home page with the DearFuture story, paper theme preview, 3-step guide, and Write a Letter button |
| `/write` | Single-column letter editor with live paper preview and collapsible optional controls |
| `/verify/{code}` | Confirms sender email ownership and seals the letter |
| `/manage/{code}` | Shows status, updates sender or recipient email, or deletes a sealed letter before delivery |
| `/manage/{code}/countdown` | Displays the pre-delivery sealed countdown (or hidden-date notice for Surprise Date) for the sender without revealing letter contents |
| `/open/{code}` | Displays the sealed countdown, wax-seal reveal, secret phrase prompt, letter reader, Stacked Photo Collage, Save as image (PNG/JPG/WebP), and sender delete |
| `/open/{code}/photos/{photo}` | Time-locked photo streaming endpoint serving authenticated Cloudinary (or local private) photo bytes only after `deliver_at_utc` |
| `/preferences/{code}` | Confirms recipient opt-out from future DearFuture emails |
| `/report/{code}` | Submits a recipient abuse report without exposing letter content |
| `/how-it-works` | Plain-English guide to writing, sealing, and opening a letter |
| `/privacy` | Plain-English privacy explanation detailing why nobody can read private letters |

### Admin routes

| Route | Purpose |
| --- | --- |
| `/admin/login` | Admin sign-in page, path configurable through `ADMIN_PATH` |
| `/admin` | Overview dashboard with aggregate metrics, trend charts, and queue health |
| `/admin/deliveries` | Content-blind deliveries monitor and retry controls |
| `/admin/moderation` | Email and domain blocklist, opt-out list, abuse reports, and hash lookup |
| `/admin/settings` | System limits, maintenance mode toggle, and admin audit log |

## Technical architecture and data model

### Stack and local setup

| Component | Choice |
| --- | --- |
| Framework | Laravel 12 on PHP 8.2 or newer |
| Database | MySQL 8 or MariaDB under XAMPP with database `dearfuture` |
| Frontend | Blade templates, Tailwind CSS, and Alpine.js built with Vite on Node 24 |
| Project directory | `/home/syam/xampp/htdocs/dearfuture` |
| Environment files | `.env.example` documenting local XAMPP defaults, mail provider keys, Turnstile keys, and `ADMIN_PATH` |

### Queue, scheduler, and mail

- Laravel Queue runs on the `database` driver so HTTP requests never wait on SMTP connections.
- Laravel Scheduler runs a due-letter dispatcher command every minute to enqueue delivery jobs for verified letters whose `deliver_at_utc` timestamp has passed.
- Laravel Scheduler runs a cleanup command every hour to delete unverified letters older than 24 hours.
- Production mail connects through standard Laravel `.env` drivers such as Resend, Postmark, Mailgun, or Amazon SES. Local development uses Mailpit, Mailtrap, or the `log` driver.

### Database tables

| Table | Purpose and privacy notes |
| --- | --- |
| `letters` | Stores opaque `reference_code`, `encryption_mode`, encrypted content payload, `crypto_salt`, `crypto_iv`, optional `secret_phrase_hint`, `paper_theme`, `is_surprise_date`, `surprise_range_label`, `sender_name`, `recipient_name`, encrypted sender and recipient emails, deterministic HMAC email hashes for lookup, `timezone`, `deliver_at_utc`, `status`, and timestamps |
| `letter_photos` | Stores opaque `public_token`, `sort_order`, private Cloudinary (or local fallback) storage pointers (`storage_driver`, `storage_public_id`, `storage_resource_type`, `storage_format`), `mime_type`, `size_bytes`, `is_client_encrypted`, per-photo `crypto_iv`, and server-encrypted captions for standard letters; never queried or rendered by Admin routes |
| `letter_access_links` | Stores hashed access codes for verification, manage, recipient open, sender open, opt-out, and report actions alongside link role, expiration timestamp, and revocation state |
| `blocked_emails` | Stores hashed email addresses or blocked domains, reason, and creating admin ID |
| `opt_out_emails` | Stores hashed email addresses of recipients who declined future letters and opt-out timestamps |
| `abuse_reports` | Stores letter reference ID, reporter email hash, reason category, short note, moderation status, and reviewed admin ID |
| `system_settings` | Stores key-value settings for maximum scheduling years, daily quota per email, and maintenance mode |
| `admins` | Stores CLI-created admin name, email, hashed password, and last login timestamp |
| `admin_audit_logs` | Stores immutable rows of admin ID, action type, target identifier, IP address, and timestamp |

## Acceptance criteria for v1

1. A sender can write and verify a letter to themselves without logging in, run the scheduled delivery job, receive 1 email, and open the letter at `/open/{code}` with the selected paper theme and Today's snapshot.
2. A sender can write and verify a letter to another person, confirm the recipient receives zero emails before `deliver_at_utc`, and verify that both sender and recipient receive distinct personal links when delivery runs.
3. A letter created with a secret phrase sends only ciphertext, salt, and initialization vector in the HTTP request. Inspecting the database row confirms zero plaintext title, body, mood, or reflection answer on the server, and only the exact phrase decrypts the letter in the browser.
4. Opening `/open/{code}` before `deliver_at_utc` returns zero letter ciphertext in the HTML or JSON response and shows the sealed countdown, or the hidden-date notice for Surprise Date letters.
5. Opening `/manage/{code}` lets the sender update email addresses or delete a sealed letter from MySQL without ever displaying or editing the letter contents.
6. The hourly cleanup command deletes unverified letters older than 24 hours.
7. Opting out at `/preferences/{code}` blocks future submissions to that email and suppresses pending deliveries on arrival day while notifying the sender.
8. Logging in at `/admin/login` with a CLI-created admin account shows metrics, masked emails, failed delivery retries, blocklist controls, and audit logs while exposing zero letter titles, bodies, moods, reflections, or secret phrase hints.
9. Auditing every public Blade view, JavaScript alert, validation message, and email template confirms English-only copy with zero banned technical terms.
10. Automated feature tests cover verification, encryption boundaries, pre-delivery lockout, manage actions, opt-out suppression, rate limits, and admin content blindness, and all tests pass on the local Laravel 12 and MySQL setup.
