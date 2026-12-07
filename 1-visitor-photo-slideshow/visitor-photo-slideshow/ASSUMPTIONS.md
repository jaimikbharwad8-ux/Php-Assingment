# Assumptions
| Gap | Choice | Why |
|---|---|---|
| Returning visitor identity | Random 256-bit cookie (stored hashed in DB, 1 year) | No login friction; cannot be guessed. Limitation: new device/cleared cookies = new visitor. |
| Name uniqueness | Names are labels only, not identifiers | Two "Sam"s must not see each other's photos. |
| Slide duration | 8 s (`SLIDE_SECONDS`) | Configurable. |
| Display order | New photo queued first, then up to 10 earlier photos of same visitor; idle screen loops the 20 latest | Meets "plays as soon as upload completes". |
| Consent | Mandatory checkbox per upload, stored per photo | Photos are shown publicly. |
| Deletion | Visitor can delete own photos any time (file removed) | Consent withdrawal. |
| Formats / size | JPG, PNG, WebP; 5 MB each; 5 per request; 50 per visitor | Prevent abuse/disk fill. |
| Metadata | Images re-encoded to JPEG (strips EXIF/GPS) | Privacy + removes hidden payloads. |
| Concurrency | Random filenames, one DB row per photo, display polls every 3 s | No collisions; no locking needed. |
| Moderation | None built in (admin could delete rows) | Out of scope; listed as future work. |
| Display auth | Display page is public | Simplicity; use a private network/kiosk. |
