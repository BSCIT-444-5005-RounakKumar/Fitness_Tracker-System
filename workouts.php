<?php
require_once "admin_auth.php";
require_once "../includes/db.php";

/* Fetch users for dropdown */
$usersList = $conn->query("SELECT id, name FROM users ORDER BY name");

/* Selected user */
$userId = $_GET['user_id'] ?? '';

$records = null;
if ($userId) {
    $userId = (int)$userId;
    $records = $conn->query("
        SELECT u.name, w.workout_type, w.calories_burned, w.workout_date
        FROM workouts w
        JOIN users u ON u.id = w.user_id
        WHERE u.id = $userId
        ORDER BY w.workout_date DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Workouts | Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#0b1220;
    color:#e5e7eb;
}

/* Sidebar */
.sidebar{
    width:260px;
    min-height:100vh;
    background:#020617;
    padding:20px;
}
.sidebar h4{
    font-weight:700;
}
.sidebar a{
    color:#94a3b8;
    padding:12px 14px;
    border-radius:12px;
    display:flex;
    align-items:center;
    gap:10px;
    text-decoration:none;
    margin-bottom:6px;
}
.sidebar a:hover,
.sidebar a.active{
    background:#1e293b;
    color:#fff;
}

/* Navbar */
.navbar{
    background:#020617;
    border-bottom:1px solid #1e293b;
}

/* Card */
.card{
    background:#020617;
    border:1px solid #1e293b;
    border-radius:18px;
}

/* Table */
.table{
    color:#e5e7eb;
}
.table-hover tbody tr:hover{
    background:#1e293b;
}

/* Form */
.form-select{
    background:#020617;
    color:#e5e7eb;
    border:1px solid #1e293b;
}
</style>
</head>

<body>

<div class="d-flex">

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>

    <a href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="users.php"><i class="bi bi-people"></i> Users</a>
    <a href="workouts.php" class="active"><i class="bi bi-activity"></i> Workouts</a>
    <a href="diet.php"><i class="bi bi-journal-text"></i> Diet</a>
    <a href="slides.php"><i class="bi bi-images"></i> Home Slides</a>
</div>

<!-- Main -->
<div class="flex-grow-1">

<!-- Navbar -->
<nav class="navbar px-4 py-3">
    <span class="fw-bold fs-5">Workout Records</span>

    <a href="dashboard.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</nav>

<div class="container-fluid p-4">

<!-- Filter -->
<div class="card p-4 mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold text-primary">Select User</label>
            <select name="user_id" class="form-select" required>
                <option value="">-- Choose User --</option>
                <?php while($u = $usersList->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>"
                        <?= $userId == $u['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($u['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">
                <i class="bi bi-search"></i> View
            </button>
        </div>
    </form>
</div>

<!-- Records -->
<?php if ($records): ?>
<div class="card p-4 shadow-sm">
    <h5 class="fw-bold mb-3 text-primary">Workout History</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Workout</th>
                    <th>Calories Burned</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php while($w = $records->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($w['workout_type']) ?></td>
                    <td><?= $w['calories_burned'] ?> kcal</td>
                    <td><?= date("d M Y", strtotime($w['workout_date'])) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
