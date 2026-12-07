<?php
// Run: php tests/run_tests.php   (pure-logic tests, no DB needed)
require __DIR__.'/../lib.php';
$f = 0; function t($n, $c) { global $f; echo ($c ? 'PASS' : 'FAIL')." $n\n"; if (!$c) $f++; }
$p = 'test-pepper-0123456789abcdef';
$c = generate_code($p);
t('format XXXX-XXXX-XXXX', (bool)preg_match('/^[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $c));
t('valid code passes checksum', code_format_ok($c, $p));
t('lowercase/no dashes accepted', code_format_ok(strtolower(str_replace('-', '', $c)), $p));
$bad = $c; $bad[0] = $bad[0] === 'A' ? 'B' : 'A'; t('typo detected', !code_format_ok($bad, $p));
t('wrong pepper rejects', !code_format_ok($c, 'another-pepper-0123456789'));
t('garbage rejected', !code_format_ok('HELLO', $p) && !code_format_ok('', $p));
t('hash ignores formatting', code_hash($c, $p) === code_hash(strtolower(str_replace('-', '', $c)), $p));
$s = []; for ($i = 0; $i < 2000; $i++) $s[generate_code($p)] = 1; t('2000 codes unique', count($s) === 2000);
exit($f ? 1 : 0);
