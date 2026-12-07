<?php
require __DIR__.'/../lib.php';
$after = (int)($_GET['after'] ?? 0); $u = fn($f) => 'uploads/'.$f.'.jpg';
$max = (int)db()->query('SELECT COALESCE(MAX(id),0) FROM photos')->fetchColumn();
$out = ['max_id' => $max, 'seconds' => (int)env('SLIDE_SECONDS', 8), 'new' => [], 'recent' => []];
$s = db()->prepare('SELECT p.id,p.filename,p.visitor_id,v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.id>? AND p.deleted=0 AND p.consent=1 ORDER BY p.id LIMIT 20');
$s->execute([$after]);
foreach ($s->fetchAll() as $r) {
  $h = db()->prepare('SELECT filename FROM photos WHERE visitor_id=? AND id<? AND deleted=0 AND consent=1 ORDER BY id DESC LIMIT 10'); $h->execute([$r['visitor_id'], $r['id']]);
  $out['new'][] = ['id' => $r['id'], 'name' => $r['name'], 'url' => $u($r['filename']), 'history' => array_map($u, array_column($h->fetchAll(), 'filename'))];
}
foreach (db()->query('SELECT p.filename,v.name FROM photos p JOIN visitors v ON v.id=p.visitor_id WHERE p.deleted=0 AND p.consent=1 ORDER BY p.id DESC LIMIT 20') as $r)
  $out['recent'][] = ['name' => $r['name'], 'url' => $u($r['filename'])];
json_out($out);
