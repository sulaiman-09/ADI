<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

if (isset($_FILES['file'])) {
  $target = "uploads/" . basename($_FILES['file']['name']);
  if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
    echo "<script>alert('File berhasil diupload!'); window.location='dashboard.php';</script>";
  } else {
    echo "<script>alert('Gagal upload file.'); window.location='dashboard.php';</script>";
  }
}
?>