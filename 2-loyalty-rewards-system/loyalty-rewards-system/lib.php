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
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function start() {
  if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']); session_start(); }
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
function csrf_field() { return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function check_csrf() { if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit('Bad CSRF token'); } }
function user(): ?array { start(); if (empty($_SESSION['uid'])) return null; $s = db()->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$_SESSION['uid']]); return $s->fetch() ?: null; }
function require_role(string $r): array { $u = user(); if (!$u || ($r === 'admin' && $u['role'] !== 'admin')) { header('Location: index.php'); exit; } return $u; }
function balance(int $uid): int { $s = db()->prepare('SELECT COALESCE(SUM(delta),0) FROM points_ledger WHERE user_id=?'); $s->execute([$uid]); return (int)$s->fetchColumn(); }
function pepper(): string { $p = env('CODE_PEPPER'); if (!$p || strlen($p) < 16) throw new RuntimeException('Set CODE_PEPPER in .env'); return $p; }

// ---- codes: 11 random chars + 1 checksum char, printed as XXXX-XXXX-XXXX ----
const ALPHA = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';   // no 0/O/1/I
function normalize_code(string $c): string { return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $c)); }
function checksum_char(string $body, string $pepper): string { return ALPHA[hexdec(substr(hash_hmac('sha256', $body, $pepper), 0, 4)) % 32]; }
function generate_code(string $pepper): string {
  $b = ''; for ($i = 0; $i < 11; $i++) $b .= ALPHA[random_int(0, 31)];
  $c = $b.checksum_char($b, $pepper); return implode('-', str_split($c, 4));
}
function code_format_ok(string $code, string $pepper): bool {
  $c = normalize_code($code); return strlen($c) === 12 && strspn($c, ALPHA) === 12 && checksum_char(substr($c, 0, 11), $pepper) === $c[11];
}
function code_hash(string $code, string $pepper): string { return hash_hmac('sha256', normalize_code($code), $pepper); }

/** Customer redeems a code. Returns [bool ok, string message]. */
function redeem_code(int $uid, string $code, string $ip): array {
  $pdo = db(); $p = pepper(); $max = (int)env('MAX_FAILED_ATTEMPTS', 5); $mins = (int)env('LOCKOUT_MINUTES', 15);
  $s = $pdo->prepare('SELECT COUNT(*) FROM attempts WHERE user_id=? AND success=0 AND created_at > NOW() - INTERVAL ? MINUTE'); $s->execute([$uid, $mins]);
  if ($s->fetchColumn() >= $max) return [false, "Too many failed attempts. Try again in $mins minutes."];
  $log = fn($ok) => $pdo->prepare('INSERT INTO attempts(user_id,ip,success) VALUES(?,?,?)')->execute([$uid, $ip, $ok ? 1 : 0]);
  if (!code_format_ok($code, $p)) { $log(false); return [false, 'That code is not valid.']; }
  $pdo->beginTransaction();
  try {
    // Atomic single-use: only one concurrent request can flip redeemed_by from NULL
    $u = $pdo->prepare("UPDATE codes c JOIN batches b ON b.id=c.batch_id SET c.redeemed_by=?, c.redeemed_at=NOW()
      WHERE c.code_hash=? AND c.redeemed_by IS NULL AND b.status='active' AND (b.expires_on IS NULL OR b.expires_on >= CURDATE())");
    $u->execute([$uid, code_hash($code, $p)]);
    if ($u->rowCount() !== 1) { $pdo->rollBack(); $log(false); return [false, 'Code is invalid, already used, expired or cancelled.']; }
    $g = $pdo->prepare('SELECT b.points,b.product FROM codes c JOIN batches b ON b.id=c.batch_id WHERE c.code_hash=?'); $g->execute([code_hash($code, $p)]); $r = $g->fetch();
    $pdo->prepare('INSERT INTO points_ledger(user_id,delta,reason) VALUES(?,?,?)')->execute([$uid, $r['points'], 'Purchase: '.$r['product']]);
    $pdo->commit(); $log(true); return [true, "+{$r['points']} points for {$r['product']}!"];
  } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
/** Spend points on a reward, atomically. */
function claim_reward(int $uid, int $rid): array {
  $pdo = db(); $pdo->beginTransaction();
  try {
    $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE')->execute([$uid]);       // serialise this user's spending
    $s = $pdo->prepare('SELECT * FROM rewards WHERE id=? AND active=1 FOR UPDATE'); $s->execute([$rid]); $r = $s->fetch();
    if (!$r || $r['stock'] < 1) { $pdo->rollBack(); return [false, 'Reward unavailable.']; }
    if (balance($uid) < $r['cost']) { $pdo->rollBack(); return [false, 'Not enough points.']; }
    $pdo->prepare('UPDATE rewards SET stock=stock-1 WHERE id=?')->execute([$rid]);
    $pdo->prepare('INSERT INTO points_ledger(user_id,delta,reason) VALUES(?,?,?)')->execute([$uid, -$r['cost'], 'Reward: '.$r['title']]);
    $pdo->prepare('INSERT INTO claims(user_id,reward_id,cost) VALUES(?,?,?)')->execute([$uid, $rid, $r['cost']]);
    $pdo->commit(); return [true, 'Reward claimed! The factory will contact you.'];
  } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
}
function audit(int $admin, string $a) { db()->prepare('INSERT INTO audit_log(admin_id,action) VALUES(?,?)')->execute([$admin, $a]); }
