<?php
// Run: php tests/run_tests.php   (needs php-gd and php-fileinfo)
require __DIR__.'/../lib.php';
$f = 0; function t($n, $c) { global $f; echo ($c ? 'PASS' : 'FAIL')." $n\n"; if (!$c) $f++; }
$d = sys_get_temp_dir(); $png = "$d/t.png"; $im = imagecreatetruecolor(100, 100); imagepng($im, $png);
t('valid png accepted', validate_image($png, filesize($png), 5e6) === null);
t('oversize rejected', validate_image($png, 6e6, 5e6) !== null);
file_put_contents("$d/fake.png", '<?php echo 1;'); t('php disguised as png rejected', validate_image("$d/fake.png", 13, 5e6) !== null);
file_put_contents("$d/e.png", ''); t('empty file rejected', validate_image("$d/e.png", 0, 5e6) !== null);
$tiny = imagecreatetruecolor(10, 10); imagepng($tiny, "$d/tiny.png"); t('tiny image rejected', validate_image("$d/tiny.png", filesize("$d/tiny.png"), 5e6) !== null);
t('save_image makes jpeg', save_image($png, "$d/o.jpg") && (new finfo(FILEINFO_MIME_TYPE))->file("$d/o.jpg") === 'image/jpeg');
t('name sanitised', clean_name("  <b>Ann</b>\x00 ") === 'bAnn/b');
exit($f ? 1 : 0);
