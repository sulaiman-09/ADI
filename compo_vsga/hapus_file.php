<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file dari database
    $query = $conn->prepare("SELECT filename FROM uploads WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $file = $result->fetch_assoc();

    if ($file) {
        $file_path = 'uploads/' . $file['file_name'];

        // Hapus file dari folder
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Hapus dari database
        $delete = $conn->prepare("DELETE FROM uploads WHERE id = ?");
        $delete->bind_param("i", $id);
        $delete->execute();
    }
}

header("Location: file_list.php");
exit;
?>