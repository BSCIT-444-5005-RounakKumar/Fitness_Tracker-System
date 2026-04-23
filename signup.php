<?php
session_start();
require_once "../includes/db.php";

$msg = "";
$type = "danger";

if (isset($_POST['signup'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $msg = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM admin WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $msg = "Admin username already exists!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                "INSERT INTO admin (username, password) VALUES (?,?)"
            );
            $stmt->bind_param("ss", $username, $hash);
            $stmt->execute();

            $msg = "Admin account created successfully!";
            $type = "success";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Signup | Fitness Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:
        linear-gradient(rgba(0,0,0,.7),rgba(0,0,0,.7)),
        url("../images/profile.avif") no-repeat center center fixed;
    background-size:cover;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-card{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(14px);
    border-radius:22px;
    padding:35px;
    width:100%;
    max-width:420px;
    color:#fff;
    border:1px solid rgba(255,255,255,.25);
    box-shadow:0 20px 40px rgba(0,0,0,.4);
}

.form-control{
    background:rgba(255,255,255,.15);
    border:none;
    color:#fff;
    padding:12px;
}
.form-control::placeholder{
    color:#ddd;
}
.form-control:focus{
    background:rgba(255,255,255,.22);
    color:#fff;
    box-shadow:none;
}

.btn-admin{
    background:#16a34a;
    border:none;
    padding:12px;
    font-weight:600;
}
.btn-admin:hover{
    background:#15803d;
}

.brand{
    font-size:22px;
    font-weight:700;
}
.subtitle{
    font-size:14px;
    opacity:.85;
}
</style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand">🛡️ Admin Panel</div>
        <div class="subtitle">Fitness & Diet Tracker</div>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-<?= $type ?> bg-opacity-75 text-white border-0 text-center">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text" name="username" class="form-control"
                   placeholder="Admin Username" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control"
                   placeholder="Password" required>
        </div>

        <div class="mb-4">
            <input type="password" name="confirm" class="form-control"
                   placeholder="Confirm Password" required>
        </div>

        <button name="signup" class="btn btn-admin w-100">
            Create Admin Account
        </button>

    </form>

    <div class="text-center mt-4">
        <small class="text-light opacity-75">
            Secure Admin Access Only
        </small><br>
        <a href="login.php" class="text-decoration-none text-light opacity-75">
            Back to Login
        </a>
    </div>

</div>

</body>
</html>
