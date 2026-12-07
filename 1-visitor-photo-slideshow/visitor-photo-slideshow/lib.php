<?php
function env($k, $d = null) {
  static $e = null;
  if ($e === null) { $e = []; $f = __DIR__.'/.env';
    if (is_file($f)) foreach (file($f, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES) as $l)
      if ($l[0] !== '#' && strpos($l, '=')) { [$a, $b] = explode('=', $l, 2); $e[trim($a)] = trim($b); } }
  return $e[$k] ?? (getenv($k) ?: $d);
}
function db(): PDO {
  static $p = null;
  if (!$p) $p = new PDO('mysql:host='.env('DB_HOST','127.0.0.1').';dbname='.env('DB_NAME').';charset=utf8mb4',
    env('DB_USER'), env('DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
  return $p;
}
function start() { if (session_status() === PHP_SESSION_NONE) { session_start(); if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); } }
function json_out($d, $c = 200) { http_response_code($c); header('Content-Type: application/json'); echo json_encode($d); exit; }
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function clean_name(string $n): string { return trim(preg_replace('/[\x00-\x1F<>]/u', '', $n)); }
function current_visitor(): ?array {
  $t = $_COOKIE['vtoken'] ?? ''; if (!preg_match('/^[a-f0-9]{64}$/', $t)) return null;
  $s = db()->prepare('SELECT * FROM visitors WHERE token_hash=?'); $s->execute([hash('sha256', $t)]);
  return $s->fetch() ?: null;
}
function create_visitor(string $name): array {
  $t = bin2hex(random_bytes(32));
  db()->prepare('INSERT INTO visitors(name,token_hash) VALUES(?,?)')->execute([$name, hash('sha256', $t)]);
  setcookie('vtoken', $t, ['expires' => time()+86400*365, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
  return ['id' => (int)db()->lastInsertId(), 'name' => $name];
}
/** Returns null if valid, else an error string. */
function validate_image(string $path, int $size, int $maxBytes): ?string {
  if ($size <= 0) return 'Empty file';
  if ($size > $maxBytes) return 'File too large (max '.round($maxBytes/1048576,1).' MB)';
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
  if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) return 'Only JPG, PNG or WebP images allowed';
  $i = @getimagesize($path);
  if (!$i || $i[0] < 50 || $i[1] < 50 || $i[0]*$i[1] > 40000000) return 'Invalid image dimensions';
  return null;
}
/** Re-encode as JPEG (strips EXIF/GPS and any embedded payload), max width 1920. */
function save_image(string $src, string $dest): bool {
  $i = getimagesize($src);
  $im = match ($i[2]) { IMAGETYPE_JPEG => imagecreatefromjpeg($src), IMAGETYPE_PNG => imagecreatefrompng($src), IMAGETYPE_WEBP => imagecreatefromwebp($src), default => false };
  if (!$im) return false;
  if ($i[0] > 1920) $im = imagescale($im, 1920);
  $ok = imagejpeg($im, $dest, 85); imagedestroy($im); return $ok;
}
