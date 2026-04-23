<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['change'])) {
    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $error = "New passwords do not match";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['password'];

        if (!password_verify($current, $hash)) {
            $error = "Current password is incorrect";
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $newHash, $user_id);
            $stmt->execute();

            $success = "Password changed successfully";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:
        linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
        url("uploads/slides/1770650976_venti-views-I1EWTM5mFEM-unsplash.jpg") no-repeat center center fixed;
    background-size:cover;
}

.sidebar{
    width:230px; min-height:100vh;
    background:rgba(17,24,39,.85);
    backdrop-filter:blur(8px);
}
.sidebar a{
    color:#e5e7eb; display:block;
    padding:12px 20px; text-decoration:none;
}
.sidebar a:hover,.sidebar .active{
    background:rgba(255,255,255,.15); color:#fff;
}

.content{ margin-left:230px; padding:30px; }

.card{
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(14px);
    border-radius:20px;
    color:#fff;
    border:1px solid rgba(255,255,255,.2);
}

.form-control{
    background:rgba(255,255,255,.15);
    border:none;
    color:#fff;
}
.form-control::placeholder{ color:#ddd; }

.toggle{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#ccc;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar position-fixed">
    <h5 class="text-white text-center py-3 border-bottom">Fitness Tracker</h5>
    <a href="auth/dashboard.php">🏠 Dashboard</a>
    <a href="workout_history.php">💪 Workouts</a>
    <a href="diet_history.php">🥗 Diet</a>
    <a href="profile.php">👤 Profile</a>
    <a href="change_password.php" class="active">🔒 Change Password</a>
    <a href="auth/logout.php">🚪 Logout</a>
</div>

<div class="content">
<div class="row justify-content-center">
<div class="col-md-6 col-lg-5">

<div class="card p-4 shadow-lg">

<h4 class="fw-bold text-center mb-4">🔒 Change Password</h4>

<?php if (!empty($error)): ?>
<div class="alert alert-danger bg-danger bg-opacity-75 text-white border-0">
    <?= $error ?>
</div>
<?php endif; ?>

<?php if (!empty($success)): ?>
<div class="alert alert-success bg-success bg-opacity-75 text-white border-0">
    <?= $success ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3 position-relative">
    <input type="password" name="current_password" id="current"
           class="form-control" placeholder="Current Password" required>
</div>

<div class="mb-3 position-relative">
    <input type="password" name="new_password" id="new"
           class="form-control" placeholder="New Password" required>
</div>

<div class="mb-4 position-relative">
    <input type="password" name="confirm_password" id="confirm"
           class="form-control" placeholder="Confirm New Password" required>
</div>

<button name="change" class="btn btn-success w-100 py-2 fw-bold">
    Update Password
</button>

</form>

<a href="profile.php" class="btn btn-outline-light w-100 mt-3">
    ← Back to Profile
</a>

</div>
</div>
</div>
</div>

</body>
</html>
