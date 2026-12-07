<?php
require __DIR__.'/lib.php'; start(); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf(); $em = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
  if (($_POST['mode'] ?? '') === 'register') {
    if (!filter_var($em, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8 || trim($_POST['name'] ?? '') === '') $err = 'Valid name, email and 8+ character password required.';
    else try { db()->prepare("INSERT INTO users(email,name,pass_hash) VALUES(?,?,?)")->execute([$em, mb_substr(trim($_POST['name']), 0, 80), password_hash($pw, PASSWORD_DEFAULT)]);
      session_regenerate_id(true); $_SESSION['uid'] = (int)db()->lastInsertId(); header('Location: dashboard.php'); exit; } catch (PDOException $x) { $err = 'Email already registered.'; }
  } else { $s = db()->prepare('SELECT * FROM users WHERE email=?'); $s->execute([$em]); $u = $s->fetch();
    if ($u && password_verify($pw, $u['pass_hash'])) { session_regenerate_id(true); $_SESSION['uid'] = $u['id']; header('Location: '.($u['role'] === 'admin' ? 'admin.php' : 'dashboard.php')); exit; }
    $err = 'Wrong email or password.'; } }
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Rewards</title><link rel="stylesheet" href="style.css"></head><body><main>
<h1>🎁 Loyalty Rewards</h1><p>Enter the code inside your product box, earn points, win rewards.</p>
<?php if ($err) echo '<div class="msg err">'.h($err).'</div>'; ?>
<h3>Log in</h3><form method="post"><?= csrf_field() ?><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button>Log in</button></form>
<h3>New here? Register</h3><form method="post"><?= csrf_field() ?><input type="hidden" name="mode" value="register"><label>Name</label><input type="text" name="name" required><label>Email</label><input type="email" name="email" required><label>Password (8+)</label><input type="password" name="password" required><button>Create account</button></form>
</main></body></html>
