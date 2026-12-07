<?php
require __DIR__.'/lib.php'; $u = require_role('customer'); $msg = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf();
  if (isset($_POST['code'])) [$ok, $msg] = redeem_code($u['id'], $_POST['code'], $_SERVER['REMOTE_ADDR'] ?? '0');
  if (isset($_POST['reward'])) [$ok, $msg] = claim_reward($u['id'], (int)$_POST['reward']); }
$rewards = db()->query('SELECT * FROM rewards WHERE active=1 AND stock>0 ORDER BY cost')->fetchAll();
$hist = db()->prepare('SELECT delta,reason,created_at FROM points_ledger WHERE user_id=? ORDER BY id DESC LIMIT 15'); $hist->execute([$u['id']]);
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>My rewards</title><link rel="stylesheet" href="style.css"></head><body><main>
<nav><b><?= h($u['name']) ?></b> <a href="logout.php">Log out</a></nav>
<div class="cards"><div class="card"><b><?= balance($u['id']) ?></b>points</div></div>
<?php if ($msg) echo '<div class="msg '.($ok ? 'ok' : 'err').'">'.h($msg).'</div>'; ?>
<h3>Enter box code</h3><form method="post"><?= csrf_field() ?><input type="text" name="code" placeholder="XXXX-XXXX-XXXX" maxlength="20" required style="text-transform:uppercase"><button>Redeem</button></form>
<h3>Rewards</h3><table><?php foreach ($rewards as $r): ?><tr><td><?= h($r['title']) ?></td><td><?= (int)$r['cost'] ?> pts</td><td><form method="post" onsubmit="return confirm('Spend <?= (int)$r['cost'] ?> points?')"><?= csrf_field() ?><input type="hidden" name="reward" value="<?= (int)$r['id'] ?>"><button class="small">Claim</button></form></td></tr><?php endforeach; if (!$rewards) echo '<tr><td>No rewards yet</td></tr>'; ?></table>
<h3>History</h3><table><?php foreach ($hist as $x): ?><tr><td><?= h($x['created_at']) ?></td><td><?= h($x['reason']) ?></td><td><?= ($x['delta'] > 0 ? '+' : '').(int)$x['delta'] ?></td></tr><?php endforeach; ?></table>
</main></body></html>
