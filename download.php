<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();

if (!isset($_GET['id'])) {
    header('Location: resources.php');
    exit();
}

$resource_id = (int)$_GET['id'];
$resource = $db->fetchOne(
    "SELECT * FROM resources WHERE id = ?",
    [$resource_id]
);

if (!$resource) {
    header('Location: resources.php');
    exit();
}

// Check if resource is premium and user is logged in
if ($resource['is_premium'] && !isLoggedIn()) {
    header('Location: auth/login.php?redirect=download.php?id=' . $resource_id);
    exit();
}

// Update download count
$db->query(
    "UPDATE resources SET download_count = download_count + 1 WHERE id = ?",
    [$resource_id]
);

// Set headers for file download
$file_path = $resource['file_path'];
$file_name = $resource['title'] . '.' . $resource['file_type'];

if (file_exists($file_path)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $file_name . '"');
    header('Content-Length: ' . filesize($file_path));
    
    readfile($file_path);
    exit();
} else {
    header('Location: resources.php?error=file_not_found');
    exit();
}
?>

