<?php
require_once 'config/Database.php';
session_start();
$db = new Database();
$conn = $db->getConnection();

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = '$username'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php?pesan=login_sukses");
        exit();
    } else {
        header("Location: login.php?pesan=password_salah");
        exit();
    }
} else {
    header("Location: login.php?pesan=user_tidak_ditemukan");
    exit();
}
?>