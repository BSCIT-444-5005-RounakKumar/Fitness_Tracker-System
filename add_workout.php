<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

if (isset($_POST['add_workout'])) {

    $type     = trim($_POST['workout_type']);
    $duration = (int) $_POST['duration'];
    $calories = (int) $_POST['calories'];
    $date     = $_POST['workout_date'];

    if ($type && $duration > 0 && $calories > 0) {

        $stmt = $conn->prepare(
            "INSERT INTO workouts (user_id, workout_type, duration, calories_burned, workout_date)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isiis", $user_id, $type, $duration, $calories, $date);

        if ($stmt->execute()) {
            $success = "Workout added successfully!";
        } else {
            $error = "Something went wrong. Try again!";
        }

    } else {
        $error = "All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Workout | Fitness Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
/* ===== BACKGROUND ===== */
body{
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    background:
        linear-gradient(rgba(2,6,23,0.75), rgba(2,6,23,0.85)),
        url('uploads/slides/1770654827_workout.jpg') center/cover no-repeat;
    color:#e5e7eb;
}

/* ===== GLASS CARD ===== */
.card{
    background:rgba(15,23,42,0.65);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(3px);
    border-radius:22px;
    border:1px solid rgba(255,255,255,0.12);
    box-shadow:0 25px 50px rgba(0,0,0,0.6);
}

/* ===== TEXT ===== */
h3{
    color:#f9fafb;
}

.text-muted{
    color:#cbd5f5 !important;
}

label{
    color:#f1f5f9;
    font-weight:500;
    margin-bottom:6px;
}

/* ===== INPUTS ===== */
.form-control,
.form-select{
    background:rgba(2,6,23,0.7);
    color:#f8fafc;
    border:1px solid rgba(148,163,184,0.3);
    border-radius:14px;
    padding:12px 14px;
}

.form-control::placeholder{
    color:#94a3b8;
}

.form-control:focus,
.form-select:focus{
    background:rgba(2,6,23,0.85);
    color:#ffffff;
    border-color:#22c55e;
    box-shadow:0 0 0 0.2rem rgba(34,197,94,0.35);
}

/* ===== BUTTONS ===== */
.btn-success{
    background:linear-gradient(135deg,#22c55e,#16a34a);
    border:none;
    border-radius:14px;
    font-weight:600;
    padding:10px;
}

.btn-success:hover{
    transform:translateY(-1px);
    box-shadow:0 10px 25px rgba(34,197,94,0.4);
}

.btn-outline-secondary{
    color:#e5e7eb;
    border:1px solid rgba(148,163,184,0.4);
    border-radius:14px;
}

.btn-outline-secondary:hover{
    background:rgba(148,163,184,0.15);
}

/* ===== ALERTS ===== */
.alert{
    border-radius:14px;
    font-weight:500;
}

.alert-success{
    background:rgba(22,163,74,0.2);
    color:#86efac;
    border:1px solid #22c55e;
}

.alert-danger{
    background:rgba(220,38,38,0.2);
    color:#fecaca;
    border:1px solid #ef4444;
}
</style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card">
                <div class="card-body p-4 p-md-5">

                    <h3 class="fw-bold text-center mb-2">🏋️ Add Workout</h3>
                    <p class="text-muted text-center mb-4">
                        Log your daily fitness activity
                    </p>

                    <?php if ($success): ?>
                        <div class="alert alert-success text-center">
                            <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Workout Type</label>
                            <select name="workout_type" class="form-select" required>
                                <option value="">-- Select Workout --</option>
                                <option>Running</option>
                                <option>Walking</option>
                                <option>Gym</option>
                                <option>Yoga</option>
                                <option>Cycling</option>
                                <option>Swimming</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Duration (minutes)</label>
                            <input type="number" name="duration" class="form-control" placeholder="e.g. 45" required>
                        </div>

                        <div class="mb-3">
                            <label>Calories Burned</label>
                            <input type="number" name="calories" class="form-control" placeholder="e.g. 350" required>
                        </div>

                        <div class="mb-4">
                            <label>Workout Date</label>
                            <input type="date"
                                   name="workout_date"
                                   class="form-control"
                                   value="<?= date('Y-m-d'); ?>"
                                   required>
                        </div>

                        <button type="submit" name="add_workout" class="btn btn-success w-100">
                            💾 Save Workout
                        </button>

                        <a href="auth/dashboard.php"
                           class="btn btn-outline-secondary w-100 mt-3">
                            ← Back to Dashboard
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
