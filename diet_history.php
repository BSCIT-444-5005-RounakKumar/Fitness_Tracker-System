<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* DELETE DIET ENTRY */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM diet WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    header("Location: diet_history.php?deleted=1");
    exit();
}

/* SEARCH + FILTER */
$search = $_GET['search'] ?? '';
$date   = $_GET['date'] ?? '';

$where = "WHERE user_id = ?";
$params = [$user_id];
$types  = "i";

if ($search !== '') {
    $where .= " AND calories LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}
if ($date !== '') {
    $where .= " AND diet_date = ?";
    $params[] = $date;
    $types .= "s";
}

/* PAGINATION */
$limit = 6;
$page  = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$countStmt = $conn->prepare("SELECT COUNT(*) FROM diet $where");
$countStmt->bind_param($types, ...$params);
$countStmt->execute();
$total = $countStmt->get_result()->fetch_row()[0];
$pages = ceil($total / $limit);

/* FETCH DATA */
$sql = "SELECT id, calories, diet_date FROM diet $where
        ORDER BY diet_date DESC LIMIT $limit OFFSET $offset";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Diet History</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* BACKGROUND IMAGE */
body {
    min-height:100vh;
    background:
        linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
        url("images/food.avif") no-repeat center center fixed;
    background-size:cover;
    background-position:center;
    background-attachment:fixed;
}

/* SIDEBAR */
.sidebar {
    width:230px;
    min-height:100vh;
    background:rgba(17,24,39,.85);
    backdrop-filter: blur(8px);
}
.sidebar a {
    color:#e5e7eb;
    text-decoration:none;
    display:block;
    padding:12px 20px;
}
.sidebar a:hover, .sidebar .active {
    background:rgba(255,255,255,.12);
    color:#fff;
}

/* CONTENT */
.content {
    margin-left:230px;
    padding:30px;
}

/* GLASS CARD */
.card {
    background:rgba(255,255,255,.12);
    backdrop-filter: blur(14px);
    border-radius:18px;
    border:1px solid rgba(255,255,255,.2);
    color:#fff;
}

/* TABLE */
.table {
    color:#fff;
}
.table-hover tbody tr:hover {
    background:rgba(255,255,255,.08);
}
.table-dark {
    --bs-table-bg: rgba(0,0,0,.6);
}

/* INPUTS */
.form-control {
    background:rgba(255,255,255,.15);
    border:none;
    color:#fff;
}
.form-control::placeholder { color:#e5e7eb; }
.form-control:focus {
    background:rgba(255,255,255,.2);
    color:#fff;
}

/* PAGINATION */
.page-link {
    background:rgba(255,255,255,.15);
    border:none;
    color:#fff;
}
.page-item.active .page-link {
    background:#2563eb;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar position-fixed">
    <h5 class="text-white text-center py-3 border-bottom">Fitness Tracker</h5>
    <a href="auth/dashboard.php">🏠 Dashboard</a>
    <a href="workout_history.php">💪 Workouts</a>
    <a href="diet_history.php" class="active">🥗 Diet</a>
    <a href="auth/logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">
<div class="card shadow-lg p-4">

<h4 class="fw-bold mb-3">Diet History</h4>

<?php if (isset($_GET['deleted'])): ?>
<div class="alert alert-success bg-success bg-opacity-75 text-white border-0">
    Diet entry deleted successfully.
</div>
<?php endif; ?>

<form class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control"
               placeholder="Search calories..."
               value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-3">
        <input type="date" name="date" class="form-control"
               value="<?= htmlspecialchars($date) ?>">
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary">Search</button>
        <a href="diet_history.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-hover align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Date</th>
    <th>Calories Intake</th>
    <th width="160">Actions</th>
</tr>
</thead>
<tbody>

<?php if ($result->num_rows > 0):
$i = $offset + 1;
while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= $row['diet_date'] ?></td>
    <td><?= $row['calories'] ?> kcal</td>
    <td>
        <a href="edit_diet.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="?delete=<?= $row['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this entry?')">Delete</a>
    </td>
</tr>
<?php endwhile; else: ?>
<tr>
    <td colspan="4" class="text-center">No diet records found</td>
</tr>
<?php endif; ?>

</tbody>
</table>

<nav>
<ul class="pagination">
<?php for ($p=1; $p<=$pages; $p++): ?>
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

</body>
</html>
