<?php
require __DIR__.'/../lib.php'; start();
$v = current_visitor(); $mine = [];
if ($v) { $s = db()->prepare('SELECT id,filename FROM photos WHERE visitor_id=? AND deleted=0 ORDER BY id DESC'); $s->execute([$v['id']]); $mine = $s->fetchAll(); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Visitor Photo Slideshow</title><link rel="stylesheet" href="style.css"></head><body><main>
<h1>📸 Share your photo</h1>
<p><?= $v ? 'Welcome back, <b>'.h($v['name']).'</b>! Your earlier photos will replay with your new ones.' : 'Tell us your name and add photos. They appear on the big screen right after upload.' ?></p>
<form id="f"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
<?php if (!$v): ?><label>Your name</label><input type="text" name="name" maxlength="60" required><?php endif; ?>
<label>Photos (JPG/PNG/WebP, max <?= (int)env('MAX_UPLOAD_MB',5) ?> MB each, up to <?= (int)env('MAX_FILES_PER_REQUEST',5) ?>)</label>
<input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
<label style="font-weight:400"><input type="checkbox" name="consent" value="1" required> I consent to my photo being shown publicly on the display. I can delete it any time from this page.</label>
<button>Upload</button></form><div id="out"></div>
<?php if ($mine): ?><h3>Your photos</h3><div class="thumbs"><?php foreach ($mine as $p): ?><div id="p<?= $p['id'] ?>"><img src="uploads/<?= h($p['filename']) ?>.jpg" alt=""><button class="small danger" onclick="del(<?= $p['id'] ?>)">Delete</button></div><?php endforeach; ?></div><?php endif; ?>
<p><a href="display.html" target="_blank">Open slideshow screen →</a></p></main>
<script>
const out=document.getElementById('out'),csrf=document.querySelector('[name=csrf]').value;
document.getElementById('f').onsubmit=async e=>{e.preventDefault();out.className='msg';out.textContent='Uploading…';
 try{const r=await fetch('upload.php',{method:'POST',body:new FormData(e.target)});const d=await r.json();
 if(d.error){out.className='msg err';out.textContent=d.error;return}
 out.className='msg ok';out.innerHTML=d.results.map(x=>x.ok?`✅ ${esc(x.file)}`:`❌ ${esc(x.file)}: ${esc(x.error)}`).join('<br>');
 if(d.results.some(x=>x.ok))setTimeout(()=>location.reload(),1500)}catch{out.className='msg err';out.textContent='Network error'}};
function esc(s){const d=document.createElement('div');d.textContent=s;return d.innerHTML}
async function del(id){if(!confirm('Delete this photo?'))return;const b=new FormData();b.set('id',id);b.set('csrf',csrf);
 const r=await fetch('delete.php',{method:'POST',body:b});if(r.ok)document.getElementById('p'+id).remove()}
</script></body></html>
