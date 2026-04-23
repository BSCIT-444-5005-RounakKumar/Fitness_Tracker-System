<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

/* ======================
   FETCH WORKOUT
====================== */
$stmt = $conn->prepare("
    SELECT workout_type, calories_burned
    FROM workouts
    WHERE id = ? AND user_id = ?
");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    header("Location: workout_history.php");
    exit();
}

/* ======================
   UPDATE WORKOUT
====================== */
if (isset($_POST['update'])) {
    $type = trim($_POST['workout_type']);
    $cal  = (int)$_POST['calories'];

    $stmt = $conn->prepare("
        UPDATE workouts
        SET workout_type = ?, calories_burned = ?
        WHERE id = ? AND user_id = ?
    ");
    $stmt->bind_param("siii", $type, $cal, $id, $user_id);
    $stmt->execute();

    header("Location: workout_history.php?updated=1");
    exit();
}

/* ======================
   DELETE WORKOUT
====================== */
if (isset($_POST['delete'])) {
    $stmt = $conn->prepare("
        DELETE FROM workouts
        WHERE id = ? AND user_id = ?
    ");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();

    header("Location: workout_history.php?deleted=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Workout</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }
.card { border-radius:15px; }
</style>
</head>
<body>

<div class="container py-5">
<div class="card p-4 shadow-sm">

<h4 class="fw-bold mb-4">Edit Workout</h4>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Workout Type</label>
        <input type="text"
               name="workout_type"
               class="form-control"
               value="<?= htmlspecialchars($data['workout_type']) ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Calories Burned</label>
        <input type="number"
               name="calories"
               class="form-control"
               value="<?= $data['calories_burned'] ?>"
               required>
    </div>

    <div class="d-flex justify-content-between">
        <div>
            <button type="submit" name="update" class="btn btn-success">
                Update Workout
            </button>
            <a href="workout_history.php" class="btn btn-secondary">
                Cancel
            </a>
        </div>

        <button type="submit"
                name="delete"
                class="btn btn-danger"
                onclick="return confirm('Are you sure you want to delete this workout?');">
            Delete Workout
        </button>
    </div>

</form>

</div>
</div>

</body>
</html>
