<?php
require __DIR__.'/../lib.php'; start();
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) json_out(['error' => 'Bad CSRF'], 403);
$v = current_visitor(); if (!$v) json_out(['error' => 'Not recognised'], 403);
$s = db()->prepare('SELECT filename FROM photos WHERE id=? AND visitor_id=? AND deleted=0'); $s->execute([(int)$_POST['id'], $v['id']]);
if (!$p = $s->fetch()) json_out(['error' => 'Not found'], 404);
db()->prepare('UPDATE photos SET deleted=1 WHERE id=?')->execute([(int)$_POST['id']]);
@unlink(__DIR__.'/uploads/'.$p['filename'].'.jpg'); json_out(['ok' => true]);
