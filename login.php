<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$email = trim($_POST['email']);
$password = $_POST['password'];

// prepared statement
$stmt = $conn->prepare("SELECT id, email, password FROM user WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        session_regenerate_id(true); // anti session hijacking
        $_SESSION['email'] = $user['email'];

        header("Location: dashboard.php");
        exit();

    } else {
        echo "Password salah!";
    }

} else {
    echo "Email tidak ditemukan!";
}

$stmt->close();
$conn->close();
?>