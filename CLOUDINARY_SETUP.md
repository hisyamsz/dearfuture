# Cloudinary Setup Guide for DearFuture Letter Photos

DearFuture supports up to **3 optional photos per letter** with a **2 MB combined total size limit** (`JPG`, `PNG`, `WebP`), rendered for readers as an interactive **Stacked Photo Collage** and exportable as a keepsake image (`PNG`, `JPG`, or `WebP`).

Photos are uploaded via Laravel's native HTTP client (`App\Services\CloudinaryPhotoStorageService`) using Cloudinary's signed REST API with **no extra Composer packages**:

- **Standard letters:** Uploaded to Cloudinary as private `authenticated` `image` assets (`type=authenticated`) and served only after `deliver_at_utc` through `/open/{code}/photos/{photo}`.
- **Secret-phrase letters:** Encrypted in the browser with AES-GCM before submission and uploaded to Cloudinary as private `authenticated` `raw` assets (`.bin`), so neither DearFuture nor Cloudinary can view the plaintext images.
- **Automatic cleanup:** Canceling a letter (`/manage/{code}`), deleting a delivered letter (`/open/{code}`), or running the 24-hour unverified cleanup command (`php artisan dearfuture:cleanup-unverified-letters`) dispatches `DeleteLetterPhotosJob` to remove the assets from Cloudinary.
- **Local fallback:** When `CLOUDINARY_*` values are left blank in `.env`, DearFuture falls back automatically to Laravel's private local disk (`storage/app/private/letter-photos`) so local development and automated tests work immediately.

---

## Step 1: Create a Cloudinary Account

1. Go to [https://cloudinary.com](https://cloudinary.com) and sign up for a free **Programmable Media** account.
2. Confirm your email address and sign in to the **Cloudinary Console**.

---

## Step 2: Copy Your API Credentials

1. In the left navigation of the Cloudinary Console, open **Settings** (gear icon) -> **API Keys** (or look at the **Product Environment Credentials** panel on the Dashboard).
2. Note these three values:
   - **Cloud Name** (e.g. `dxyz123abc`)
   - **API Key** (a numeric string, e.g. `123456789012345`)
   - **API Secret** (click the eye/copy icon to reveal it — keep this strictly server-side and never commit `.env` to Git)

---

## Step 3: Verify Cloudinary Security Settings (Important for Private Photos)

DearFuture uploads all letter photos with `type=authenticated` and fetches them server-side via Cloudinary's signed Private Download endpoint (`/v1_1/{cloud_name}/{resource_type}/download`).

1. In the Cloudinary Console, open **Settings** -> **Security**.
2. Confirm **Restricted media types** does **not** block `Authenticated` delivery or API downloads (default free accounts allow signed `authenticated` `image` and `raw` uploads/downloads out of the box).
3. You do **not** need an unsigned upload preset — every upload, download, and deletion is signed server-side using your `CLOUDINARY_API_SECRET`.

---

## Step 4: Add Cloudinary Variables to `.env`

Open `/home/syam/xampp/htdocs/dearfuture/.env` and add (or update) these four lines:

```env
CLOUDINARY_CLOUD_NAME=your_cloud_name
CLOUDINARY_API_KEY=your_api_key
CLOUDINARY_API_SECRET=your_api_secret
CLOUDINARY_FOLDER=dearfuture/letters
```

Optional overrides (defaults are already 3 photos and 2 MB combined):

```env
DEARFUTURE_PHOTO_MAX_COUNT=3
DEARFUTURE_PHOTO_MAX_TOTAL_BYTES=2097152
```

If you previously cached Laravel configuration, clear it so the new values load:

```bash
php artisan config:clear
```

---

## Step 5: Run Database Migrations and Start the Queue Worker

1. Apply the `letter_photos` migration to your MySQL `dearfuture` database:

```bash
php artisan migrate
```

2. Build frontend assets (includes the photo uploader, Stacked Photo Collage, and PNG/JPG/WebP image exporter):

```bash
npm run build
```

3. Run the queue worker so email jobs and Cloudinary deletion jobs (`DeleteLetterPhotosJob`) execute cleanly:

```bash
php artisan queue:work --tries=3
```

---

## Step 6: Verify End-to-End

1. **Test upload (Standard letter):**
   - Visit `/write`, expand **Add photos**, select 1 to 3 photos totaling 2 MB or less, add optional captions, and inspect the live stacked photocard preview.
   - Submit the form and verify the letter.
   - Check the Cloudinary **Media Library** -> `dearfuture/letters` folder: you should see the uploaded asset(s) marked as **Authenticated** (not publicly accessible without signature).
2. **Test sealed-until-arrival:**
   - Before the scheduled delivery time, opening `/open/{code}` shows only the sealed envelope and zero photo links.
   - Once delivery time passes, break the wax seal to see the interactive **Stacked Photo Collage** (click background cards to bring them forward, click the front card to open the lightbox).
3. **Test image download (PNG / JPG / WebP):**
   - Click **Save as image** on `/open/{code}` and choose **Save as PNG**, **Save as JPG**, or **Save as WebP**. The downloaded image renders the full stationery sheet with fanned Polaroid photocards and captions.
4. **Test Secret-Phrase zero-knowledge photos:**
   - Enable **Add a secret phrase** on `/write` and attach 1–3 photos.
   - In Cloudinary **Media Library**, the uploaded file appears as a `raw` `.bin` authenticated file (unreadable encrypted bytes).
   - On `/open/{code}`, entering the secret phrase decrypts both the letter text and the photos locally in the browser.
5. **Test automatic Cloudinary cleanup:**
   - Cancel a scheduled letter on `/manage/{code}` or click **Delete this letter forever** on `/open/{code}`.
   - With `php artisan queue:work` running, refresh Cloudinary **Media Library** and confirm the deleted letter's assets are gone.

---

## Troubleshooting

| Symptom | Cause & Fix |
| --- | --- |
| Photos save into `storage/app/private/letter-photos` instead of Cloudinary | One or more of `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, or `CLOUDINARY_API_SECRET` is empty in `.env`, or config is cached (`php artisan config:clear`). |
| "We could not save your photos right now" on submit | Double-check `CLOUDINARY_CLOUD_NAME` (exact lowercase cloud name), `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET`, and ensure your machine clock is synced (Cloudinary rejects signed timestamps skewed by > 1 hour). |
| Deleted letters still show assets in Cloudinary | Make sure `php artisan queue:work` is running so `DeleteLetterPhotosJob` executes, or check `failed_jobs` for details. |
| Large photos rejected on `/write` | Combined size across all 1–3 photos must be **2 MB (2,097,152 bytes) or smaller**, and only `JPG`, `PNG`, or `WebP` files are accepted. |
