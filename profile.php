<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH USER */
$stmt = $conn->prepare("
    SELECT name, email, height, weight, profile_photo
    FROM users WHERE id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* UPDATE PROFILE */
if (isset($_POST['update'])) {
    $name   = trim($_POST['name']);
    $height = (float)$_POST['height'];
    $weight = (float)$_POST['weight'];

    /* IMAGE UPLOAD */
    $photoName = $user['profile_photo'];
    if (!empty($_FILES['photo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $photoName = "user_{$user_id}_" . time() . "." . $ext;

        move_uploaded_file(
    $_FILES['photo']['tmp_name'],
    $_SERVER['DOCUMENT_ROOT'] . "/fitness_tracker/asset/images/" . $photoName
);

    }

    /* UPDATE DB */
    $stmt = $conn->prepare("
        UPDATE users 
        SET name=?, height=?, weight=?, profile_photo=? 
        WHERE id=?
    ");
    $stmt->bind_param("sddsi", $name, $height, $weight, $photoName, $user_id);
    $stmt->execute();

    /* REFRESH USER DATA */
    $stmt = $conn->prepare("
        SELECT name, email, height, weight, profile_photo
        FROM users WHERE id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $_SESSION['name'] = $user['name'];
}

/* BMI */
$bmi = 0;
if (!empty($user['height']) && $user['height'] > 0) {
    $bmi = round($user['weight'] / ($user['height'] ** 2), 1);
}

$bmiCategory = "N/A";
$bmiColor = "secondary";
if ($bmi > 0) {
    if ($bmi < 18.5) { $bmiCategory="Underweight"; $bmiColor="warning"; }
    elseif ($bmi < 25) { $bmiCategory="Normal"; $bmiColor="success"; }
    elseif ($bmi < 30) { $bmiCategory="Overweight"; $bmiColor="danger"; }
    else { $bmiCategory="Obese"; $bmiColor="dark"; }
}

/* AVATAR */
$avatar = !empty($user['profile_photo'])
    ? "/fitness_tracker/asset/images/" . $user['profile_photo'] . "?v=" . time()
    : "";
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:
        linear-gradient(rgba(0,0,0,.65),rgba(0,0,0,.65)),
        url("images/profile.avif") no-repeat center center fixed;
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
    border:none; color:#fff;
}
.avatar{
    width:120px; height:120px;
    border-radius:50%;
    border:4px solid #fff;
    object-fit:cover;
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
    <a href="profile.php" class="active">👤 Profile</a>
    <a href="auth/logout.php">🚪 Logout</a>
</div>

<div class="content">
<div class="row justify-content-center">
<div class="col-md-7">

<div class="card p-4 shadow-lg">

<h4 class="fw-bold text-center mb-3">My Profile</h4>

<?php if (isset($_POST['update'])): ?>
<div class="alert alert-success bg-success bg-opacity-75 text-white border-0 text-center">
    Profile updated successfully
</div>
<?php endif; ?>

<?php if (!empty($avatar)): ?>
<div class="text-center mb-3">
    <img src="<?= $avatar ?>" class="avatar mb-2">
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label>Profile Photo</label>
    <input type="file" name="photo" class="form-control">
</div>

<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control"
           value="<?= htmlspecialchars($user['name']) ?>" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" class="form-control"
           value="<?= htmlspecialchars($user['email']) ?>" readonly>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Height (m)</label>
        <input type="number" step="0.01" name="height"
               class="form-control" value="<?= $user['height'] ?>" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Weight (kg)</label>
        <input type="number" step="0.1" name="weight"
               class="form-control" value="<?= $user['weight'] ?>" required>
    </div>
</div>

<div class="alert alert-light bg-light bg-opacity-75 text-dark text-center">
    <strong>BMI:</strong> <?= $bmi ?>
    <span class="badge bg-<?= $bmiColor ?> ms-2"><?= $bmiCategory ?></span>
</div>

<button name="update" class="btn btn-success w-100">
    Update Profile
</button>

</form>

</div>
</div>
</div>
</div>

</body>
</html>
