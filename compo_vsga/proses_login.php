<?php
session_start();
include 'koneksi.php';

$identity = $_POST['identity'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = ? OR email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $identity, $identity);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['user_id'] = $user['id'];

        // Cek role
        if ($user['role'] === 'admin') {
            header("Location: upload.php");
        } else {
            header("Location: beranda.php");
        }
        exit;
    } else {
        echo "Password salah.";
    }
} else {
    echo "Akun tidak ditemukan.";
}
?>