<?php
/**
 * Pembentuk URL aplikasi yang aman untuk instalasi di root maupun subfolder.
 * Contoh: https://domain.test/perpustakaan/view/dashboard.php
 * APP_BASE_URL akan bernilai /perpustakaan.
 */
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
$folderTerakhir = strtolower(basename($scriptDir));

if (in_array($folderTerakhir, ['view', 'controller', 'models'], true)) {
    $basePath = dirname($scriptDir);
} else {
    $basePath = $scriptDir;
}

$basePath = str_replace('\\', '/', $basePath);
if ($basePath === '.' || $basePath === '/') {
    $basePath = '';
}

if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', rtrim($basePath, '/'));
}

if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        return APP_BASE_URL . '/' . $path;
    }
}
