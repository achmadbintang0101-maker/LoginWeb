<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
        }

        h1 {
            margin-bottom: 10px;
            color: #333;
        }

        p {
            color: #666;
            margin-bottom: 25px;
        }

        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff4b5c;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #e43a4a;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>🎉 Login Berhasil</h1>
        <p>Selamat datang <b><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></b></p>
        <a class="logout-btn" href="logout.php">Logout</a>
    </div>

</body>
</html>