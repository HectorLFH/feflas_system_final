<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    redirect_to('/feflas_system_final/descarga.php');
}

$item = get_public_download_by_id($id);

if (!$item) {
    redirect_to('/feflas_system_final/descarga.php');
}

increment_download_count($id);

if (!empty($item['file_path'])) {
    redirect_to('/feflas_system_final/' . ltrim($item['file_path'], '/'));
}

if (!empty($item['external_url'])) {
    redirect_to($item['external_url']);
}

redirect_to('/feflas_system_final/descarga.php');