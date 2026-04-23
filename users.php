<?php
require_once "admin_auth.php";
require_once "../includes/db.php";

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
    exit();
}

$res = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Users | Admin Panel</title>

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
.table thead{
    background:#020617;
}
.table-hover tbody tr:hover{
    background:#1e293b;
}
</style>
</head>

<body>

<div class="d-flex">

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>

    <a href="dashboard.php"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="users.php" class="active"><i class="bi bi-people"></i> Users</a>
    <a href="workouts.php"><i class="bi bi-activity"></i> Workouts</a>
    <a href="diet.php"><i class="bi bi-journal-text"></i> Diet</a>
    <a href="slides.php"><i class="bi bi-images"></i> Home Slides</a>
</div>

<!-- Main -->
<div class="flex-grow-1">

<!-- Navbar -->
<nav class="navbar px-4 py-3">
    <span class="fw-bold fs-5">Users Management</span>

    <a href="dashboard.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</nav>

<div class="container-fluid p-4">

<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-primary">All Registered Users</h5>
        <span class="badge bg-primary">
            Total: <?= $res->num_rows ?>
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($u = $res->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td class="text-end">
                        <a onclick="return confirm('Delete this user permanently?')"
                           href="?delete=<?= $u['id'] ?>"
                           class="btn btn-sm btn-outline-danger">
                           <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
