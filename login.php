<?php
session_start();
require_once "../includes/db.php";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Fitness Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background:
        linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
        url("../images/login.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Glass Card */
.login-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
}

/* Text */
.login-card h3,
.login-card p,
.login-card label {
    color: #fff;
}

/* Inputs */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
    padding: 12px;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.7);
}

.form-control:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: none;
    color: #fff;
}

/* Button */
.btn-success {
    background: #00c853;
    border: none;
    padding: 12px;
    font-weight: 600;
    border-radius: 30px;
}

.btn-success:hover {
    background: #00b248;
}

a {
    color: #00e676;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<?php if(isset($error)) : ?>
    <p class="text-danger text-center mt-3 fw-semibold">
        <?= $error ?>
    </p>
<?php endif; ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-4 col-sm-10">
        <div class="card login-card shadow-lg">
            <div class="card-body p-5">
                <h3 class="text-center fw-bold mb-2">Welcome Back</h3>
                <p class="text-center mb-4">Login to Fitness Tracker</p>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-success w-100">
                        Login
                    </button>
                </form>

                <p class="text-center mt-4">
                    Don’t have an account?
                    <a href="register.php" class="fw-semibold">Register</a>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
