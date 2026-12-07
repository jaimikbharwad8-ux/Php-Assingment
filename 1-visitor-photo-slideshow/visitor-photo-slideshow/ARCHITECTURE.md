# Architecture
**Why this stack:** plain PHP + MySQL runs on any cheap host, needs no build step, easy to explain line by line. Polling (3 s) was chosen over WebSockets because it is simple and robust on smart-TV browsers.

## Data model
`visitors(id, name, token_hash, created_at)` 1—N `photos(id, visitor_id, filename, consent, deleted, created_at)`

```mermaid
sequenceDiagram
  Visitor->>upload.php: name, consent, photos (+cookie)
  upload.php->>upload.php: CSRF, size, MIME, getimagesize, re-encode
  upload.php->>DB: INSERT photo (random filename)
  Display->>api.php: GET ?after=lastId (every 3s)
  api.php->>DB: new photos + visitor history
  api.php-->>Display: queue [new, earlier...]
```
## Security
CSRF token; uploads dir has PHP execution disabled; prepared statements; output escaped; cookie HttpOnly + SameSite; token stored hashed.
