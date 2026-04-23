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

if (isset($_POST['add_diet'])) {

    $calories = (int) $_POST['calories'];

    if ($calories > 0) {

        $stmt = $conn->prepare(
            "INSERT INTO diet (user_id, calories)
             VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $user_id, $calories);

        if ($stmt->execute()) {
            $success = "Diet calories added successfully!";
        } else {
            $error = "Database error!";
        }

    } else {
        $error = "Please enter valid calories!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Diet | Fitness Tracker</title>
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
        url('uploads/slides/1770654870_training.jpg') center/cover no-repeat;
    color:#e5e7eb;
}

/* ===== GLASS CARD ===== */
.card{
    background:rgba(15,23,42,0.65);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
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

/* ===== INPUT ===== */
.form-control{
    background:rgba(2,6,23,0.7);
    color:#f8fafc;
    border:1px solid rgba(148,163,184,0.3);
    border-radius:14px;
    padding:14px;
}

.form-control::placeholder{
    color:#94a3b8;
}

.form-control:focus{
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
    padding:12px;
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
        <div class="col-md-5 col-lg-4">

            <div class="card">
                <div class="card-body p-4 p-md-5">

                    <h3 class="fw-bold text-center mb-2">🥗 Add Diet</h3>
                    <p class="text-muted text-center mb-4">
                        Log your daily calorie intake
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

                        <div class="mb-4">
                            <label>Calories Intake</label>
                            <input type="number"
                                   name="calories"
                                   class="form-control"
                                   placeholder="e.g. 2200 kcal"
                                   required>
                        </div>

                        <button type="submit"
                                name="add_diet"
                                class="btn btn-success w-100">
                            💾 Save Diet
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
