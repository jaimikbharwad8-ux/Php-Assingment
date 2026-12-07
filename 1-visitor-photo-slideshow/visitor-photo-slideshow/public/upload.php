<?php
require __DIR__.'/../lib.php'; start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'POST only'], 405);
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) json_out(['error' => 'Bad CSRF token'], 403);
if (empty($_POST['consent'])) json_out(['error' => 'Consent is required to display your photo publicly'], 422);
$v = current_visitor();
$name = clean_name($_POST['name'] ?? '');
if (!$v) { if ($name === '' || mb_strlen($name) > 60) json_out(['error' => 'Name is required (max 60 chars)'], 422); }
$files = $_FILES['photos'] ?? null;
if (!$files) json_out(['error' => 'No photos sent (check size limits)'], 422);
$n = count($files['name']); $maxF = (int)env('MAX_FILES_PER_REQUEST', 5);
if ($n > $maxF) json_out(['error' => "Max $maxF photos per upload"], 422);
$max = (int)env('MAX_UPLOAD_MB', 5) * 1048576; $v = $v ?: create_visitor($name);
$cnt = db()->prepare('SELECT COUNT(*) FROM photos WHERE visitor_id=? AND deleted=0'); $cnt->execute([$v['id']]);
$left = (int)env('MAX_PHOTOS_PER_VISITOR', 50) - (int)$cnt->fetchColumn();
$res = [];
for ($k = 0; $k < $n; $k++) {
  $label = basename($files['name'][$k]);
  if ($files['error'][$k] !== UPLOAD_ERR_OK) { $res[] = ['file' => $label, 'error' => 'Upload failed']; continue; }
  if ($left <= 0) { $res[] = ['file' => $label, 'error' => 'Photo limit reached']; continue; }
  if ($e = validate_image($files['tmp_name'][$k], $files['size'][$k], $max)) { $res[] = ['file' => $label, 'error' => $e]; continue; }
  $fn = bin2hex(random_bytes(18));               // unique name => simultaneous uploads never collide
  if (!save_image($files['tmp_name'][$k], __DIR__."/uploads/$fn.jpg")) { $res[] = ['file' => $label, 'error' => 'Could not process image']; continue; }
  db()->prepare('INSERT INTO photos(visitor_id,filename,consent) VALUES(?,?,1)')->execute([$v['id'], $fn]);
  $left--; $res[] = ['file' => $label, 'ok' => true];
}
json_out(['results' => $res]);
