<?php
require_once "admin_auth.php";
require_once "../includes/db.php";

/* Fetch all users for dropdown */
$users = $conn->query("SELECT id, name FROM users ORDER BY name");

/* Selected user */
$selected_user = $_GET['user_id'] ?? '';

/* Fetch diet records */
$sql = "
SELECT u.name, d.calories, d.diet_date
FROM diet d
JOIN users u ON u.id = d.user_id
";

if ($selected_user) {
    $sql .= " WHERE u.id = " . (int)$selected_user;
}

$sql .= " ORDER BY d.diet_date DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Diet Records | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#f9fbfd);
    font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
}

/* Page title */
.page-title{
    font-weight:700;
    letter-spacing:.3px;
}

/* Cards */
.card{
    border:none;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

/* Filter header */
.filter-card{
    background: linear-gradient(135deg,#1e1e2f,#2b2b45);
    color:#fff;
}

.filter-card label{
    color:#cfd3ff;
}

/* Buttons */
.btn-premium{
    background: linear-gradient(135deg,#6c63ff,#8a85ff);
    border:none;
    color:#fff;
    font-weight:600;
}
.btn-premium:hover{
    opacity:.9;
}

/* Table */
.table thead{
    background:#111827;
    color:#fff;
}
.table tbody tr:hover{
    background:#f1f4ff;
}
.badge-cal{
    background:#e0e7ff;
    color:#3730a3;
    font-weight:600;
}

/* Back button */
.back-btn{
    background:#fff;
    border-radius:10px;
    padding:6px 14px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title">🥗 Diet Records</h3>
        <a href="dashboard.php" class="back-btn text-decoration-none fw-semibold">
            ← Dashboard
        </a>
    </div>

    <!-- Filter -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Select User</label>
                    <select name="user_id" class="form-select shadow-sm">
                        <option value="">All Users</option>
                        <?php while($u = $users->fetch_assoc()): ?>
                            <option value="<?= $u['id'] ?>"
                                <?= ($selected_user == $u['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-premium w-100">
                        View Records
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Calories</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php if($res->num_rows > 0): ?>
                    <?php while($d = $res->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold">
                                <?= htmlspecialchars($d['name']) ?>
                            </td>
                            <td>
                                <span class="badge badge-cal">
                                    <?= $d['calories'] ?> kcal
                                </span>
                            </td>
                            <td>
                                <?= date("d M Y", strtotime($d['diet_date'])) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-5">
                            No diet records found
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
