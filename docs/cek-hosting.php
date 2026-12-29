<?php
// Hapus file ini setelah pengecekan.
header('Content-Type: text/plain');
$check = fn (string $label, bool $ok) => print ($ok ? 'OK    ' : 'GAGAL ').$label."\n";
$check('PHP >= 8.2 (terpasang '.PHP_VERSION.')', version_compare(PHP_VERSION, '8.2.0', '>='));
foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'pdo_mysql', 'session', 'tokenizer', 'xml'] as $ext) {
    $check("ekstensi $ext", extension_loaded($ext));
}
foreach (['core/storage/framework/views', 'core/storage/framework/sessions', 'core/storage/framework/cache/data', 'core/storage/logs', 'core/bootstrap/cache', 'uploads'] as $dir) {
    $check("bisa ditulis: $dir", is_writable(__DIR__.'/'.$dir));
}
