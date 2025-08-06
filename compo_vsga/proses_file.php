<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

if (isset($_FILES['file'])) {
  $file_name = $_FILES['file']['name'];
  $file_tmp = $_FILES['file']['tmp_name'];
  $upload_dir = 'uploads/';

  if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
  }

  $file_path = $upload_dir . basename($file_name);

  if (move_uploaded_file($file_tmp, $file_path)) {
    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO uploads (user_id, filename) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $file_name);
    $stmt->execute();
    header("Location: file_list.php");
    exit;
  } else {
    echo "Gagal upload file.";
  }
}
?>