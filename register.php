<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid!");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // cek email
    $check = $conn->prepare("SELECT id FROM user WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Email sudah terdaftar!";
    } else {

        $stmt = $conn->prepare("INSERT INTO user (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $hashed_password);

        if ($stmt->execute()) {
            echo "Registrasi berhasil! <a href='index.php'>Login sekarang</a>";
        } else {
            echo "Terjadi kesalahan.";
        }

        $stmt->close();
    }

    $check->close();
    $conn->close();
}
?>