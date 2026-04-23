<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ======================
   DELETE WORKOUT
====================== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM workouts WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    header("Location: workout_history.php?deleted=1");
    exit();
}

/* ======================
   SEARCH & FILTER
====================== */
$search = $_GET['search'] ?? '';
$date   = $_GET['date'] ?? '';

$where  = "WHERE user_id=?";
$params = [$user_id];
$types  = "i";

if ($search) {
    $where .= " AND workout_type LIKE ?";
    $params[] = "%$search%";
    $types   .= "s";
}

if ($date) {
    $where .= " AND workout_date=?";
    $params[] = $date;
    $types   .= "s";
}

/* ======================
   PAGINATION
====================== */
$limit = 5;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

/* Count total */
$countSql = "SELECT COUNT(*) FROM workouts $where";
$stmt = $conn->prepare($countSql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$totalPages = ceil($total / $limit);

/* Fetch records */
$sql = "
    SELECT id, workout_type, calories_burned, workout_date
    FROM workouts
    $where
    ORDER BY workout_date DESC
    LIMIT $limit OFFSET $offset
";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Workout History | Fitness Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:
        linear-gradient(rgba(2,6,23,.85),rgba(2,6,23,.95)),
        url('uploads/slides/1771321274_1770654870_training.jpg') center/cover no-repeat;
    color:#e5e7eb;
}

/* ===== SIDEBAR ===== */
.sidebar{
    min-height:100vh;
    background:rgba(15,23,42,.85);
    backdrop-filter:blur(8px);
    border-right:1px solid rgba(255,255,255,.1);
    padding:20px;
}

.sidebar a{
    display:block;
    color:#e5e7eb;
    text-decoration:none;
    padding:12px 14px;
    border-radius:12px;
    margin-bottom:6px;
}

.sidebar a:hover,
.sidebar a.active{
    background:rgba(148,163,184,.2);
}

/* ===== CARD ===== */
.card{
    background:rgba(15,23,42,.65);
    backdrop-filter:blur(8px);
    border-radius:22px;
    border:1px solid rgba(255,255,255,.12);
    box-shadow:0 25px 50px rgba(0,0,0,.6);
}

/* ===== TABLE ===== */
.table{
    color:#e5e7eb;
}

.table th{
    color:#f9fafb;
}

.table-hover tbody tr:hover{
    background:rgba(148,163,184,.08);
}

/* ===== INPUTS ===== */
.form-control{
    background:rgba(2,6,23,.7);
    color:#f8fafc;
    border-radius:12px;
    border:1px solid rgba(148,163,184,.3);
}

.form-control:focus{
    border-color:#22c55e;
    box-shadow:0 0 0 .2rem rgba(34,197,94,.3);
}

/* ===== PAGINATION ===== */
.page-link{
    background:rgba(2,6,23,.7);
    color:#e5e7eb;
    border:none;
}

.page-item.active .page-link{
    background:#22c55e;
}
</style>
</head>
<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">
        <h5 class="fw-bold mb-4">🏋️ Fitness</h5>
        <a href="auth/dashboard.php">Dashboard</a>
        <a href="add_workout.php">Add Workout</a>
        <a href="add_diet.php">Add Diet</a>
        <a href="workout_history.php" class="active">Workout History</a>
        <a href="diet_history.php">Diet History</a>
        <a href="auth/logout.php" class="text-danger">Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 p-4">
        <div class="card p-4">

            <h4 class="fw-bold mb-4 text-primary">📊 Workout History</h4>

            <!-- SEARCH & FILTER -->
            <form class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search workout type"
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control"
                           value="<?= htmlspecialchars($date) ?>">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-success w-100">🔍 Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="workout_history.php" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>

            <!-- TABLE -->
            <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Workout</th>
                        <th>Calories</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($result->num_rows):
                    $i = $offset + 1;
                    while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['workout_date'] ?></td>
                        <td><?= htmlspecialchars($row['workout_type']) ?></td>
                        <td><?= $row['calories_burned'] ?> kcal</td>
                        <td>
                            <a href="edit_workout.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="?delete=<?= $row['id'] ?>"
                               onclick="return confirm('Delete workout?')"
                               class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">No records found</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
            </div>

            <!-- PAGINATION -->
            <nav>
                <ul class="pagination justify-content-center mt-3">
                    <?php for ($p=1; $p<=$totalPages; $p++): ?>
                        <li class="page-item <?= $p==$page?'active':'' ?>">
                            <a class="page-link"
                               href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&date=<?= urlencode($date) ?>">
                               <?= $p ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>

        </div>
    </div>

</div>
</div>

</body>
</html>
