<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = (int)$_GET['id'];

/* ======================
   FETCH DIET ENTRY
====================== */
$stmt = $conn->prepare("
    SELECT calories, diet_date
    FROM diet
    WHERE id = ? AND user_id = ?
");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: diet_history.php");
    exit();
}

/* ======================
   UPDATE DIET
====================== */
if (isset($_POST['update'])) {
    $calories = (int)$_POST['calories'];
    $date = $_POST['diet_date'];

    $stmt = $conn->prepare("
        UPDATE diet
        SET calories = ?, diet_date = ?
        WHERE id = ? AND user_id = ?
    ");
    $stmt->bind_param("isii", $calories, $date, $id, $user_id);
    $stmt->execute();

    header("Location: diet_history.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Diet</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<div class="card p-4 shadow-sm">

<h4 class="fw-bold mb-3">Edit Diet Entry</h4>

<form method="POST">
    <div class="mb-3">
        <label>Diet Date</label>
        <input type="date" name="diet_date" class="form-control"
               value="<?= $data['diet_date'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Calories Intake</label>
        <input type="number" name="calories" class="form-control"
               value="<?= $data['calories'] ?>" required>
    </div>

    <button name="update" class="btn btn-success">Update</button>
    <a href="diet_history.php" class="btn btn-secondary">Cancel</a>
</form>

</div>
</div>

</body>
</html>
