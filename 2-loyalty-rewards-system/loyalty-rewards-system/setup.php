<?php
// CLI only: php setup.php  -> creates the first admin from .env
if (PHP_SAPI !== 'cli') exit('CLI only');
require __DIR__.'/lib.php';
$e = env('ADMIN_EMAIL'); $p = env('ADMIN_PASSWORD'); if (!$e || strlen($p) < 10) exit("Set ADMIN_EMAIL and ADMIN_PASSWORD (10+ chars) in .env\n");
db()->prepare("INSERT INTO users(email,name,pass_hash,role) VALUES(?,?,?, 'admin')")->execute([$e, 'Owner', password_hash($p, PASSWORD_DEFAULT)]);
echo "Admin created: $e\n";
