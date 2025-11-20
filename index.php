<?php
session_start();

// Jika user sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

// Data login statis
$login_data = [
    "username" => "admin",
    "password" => "1234"
];

$error = "";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $login_data['username'] && $pass === $login_data['password']) {
        $_SESSION['username'] = $user;
        $_SESSION['role'] = "Dosen";
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Polgan Mart</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; text-align:center; }
        .box { width: 320px; background:white; padding:20px; margin:auto; margin-top:60px; border-radius:10px; }
        input { width: 90%; padding:10px; margin:8px 0; }
        .btn { background:#007BFF; color:white; border:none; padding:10px; width:95%; }
        .btn-cancel { background:#bbb; margin-top:5px; }
        .error { background:#ffdddd; color:#a00; padding:8px; border-radius:5px; margin-bottom:10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>POLGAN MART</h2>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br>

        <button class="btn" type="submit" name="login">Login</button>
        <button class="btn btn-cancel" type="reset">Batal</button>
    </form>
</div>

</body>
</html>