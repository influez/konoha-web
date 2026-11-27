<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ./');
    exit();
}

include('../includes/config.php');

if (isset($_GET['file'])) {
    $file = $_GET['file'];
    $filepath = "../uploads/" . $file;

    // Update download count
    $query = "UPDATE downloads SET download_count = download_count + 1 WHERE file_path = '$file'";
    mysqli_query($conn, $query);

    if (file_exists($filepath)) {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit();
    } else {
        die("File not found.");
    }
}
