<?php
session_start();
require_once "../includes/db.php";

if (isset($_POST['register'])) {

    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $pass   = $_POST['password'];
    $age    = $_POST['age'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, age, height, weight)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssidd", $name, $email, $hashed, $age, $height, $weight);

        if ($stmt->execute()) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Fitness Tracker</title>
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
        url("../images/workout.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* Glass Card */
.register-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
}

/* Text */
.register-card h3,
.register-card p,
.register-card label {
    color: #fff;
}

/* Inputs */
.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
    padding: 7px;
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
    padding: 7px;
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
    <div class="col-md-5 col-sm-11">
        <div class="card register-card shadow-lg">
            <div class="card-body p-5">
                <h3 class="text-center fw-bold mb-2">Create Account</h3>
                <p class="text-center mb-4">Join Fitness Tracker today</p>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create password" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" placeholder="Age">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Height (m)</label>
                            <input type="number" step="0.01" name="height" class="form-control" placeholder="Height">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Weight (kg)</label>
                        <input type="number" step="0.1" name="weight" class="form-control" placeholder="Weight">
                    </div>

                    <button type="submit" name="register" class="btn btn-success w-100">
                        Register
                    </button>
                </form>

                <p class="text-center mt-4">
                    Already have an account?
                    <a href="login.php" class="fw-semibold">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
