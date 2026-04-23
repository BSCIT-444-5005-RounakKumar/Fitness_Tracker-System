<?php
require_once "admin_auth.php";
require_once "../includes/db.php";

$msg = "";
$msgType = "";

/* --- ADD SLIDE --- */
if(isset($_POST['add_slide'])){
    $title = trim($_POST['title']);
    $image = $_FILES['image'];

    if($image['error'] !== 0){
        $msg = "Image upload failed.";
        $msgType = "danger";
    } else {
        $imgName = time() . "_" . basename($image['name']);
        if(move_uploaded_file($image['tmp_name'], "../uploads/slides/" . $imgName)){
            $stmt = $conn->prepare("INSERT INTO home_slides (title, image, status) VALUES (?, ?, 1)");
            $stmt->bind_param("ss", $title, $imgName);
            $stmt->execute();
            $msg = "Slide added successfully.";
            $msgType = "success";
        } else {
            $msg = "Upload error.";
            $msgType = "danger";
        }
    }
}

/* --- DELETE SLIDE --- */
if(isset($_POST['delete_slide'])){
    $id = $_POST['slide_id'];

    $stmt = $conn->prepare("SELECT image FROM home_slides WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($row = $res->fetch_assoc()){
        $path = "../uploads/slides/" . $row['image'];
        if(file_exists($path)) unlink($path);

        $del = $conn->prepare("DELETE FROM home_slides WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();

        $msg = "Slide deleted.";
        $msgType = "success";
    }
}

/* --- UPDATE SLIDE --- */
if(isset($_POST['update_slide'])){
    $stmt = $conn->prepare("UPDATE home_slides SET title=? WHERE id=?");
    $stmt->bind_param("si", $_POST['edit_title'], $_POST['edit_id']);
    $stmt->execute();

    $msg = "Slide updated successfully.";
    $msgType = "success";
}

/* --- FETCH SLIDES --- */
$slides = $conn->query("SELECT * FROM home_slides ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Slides | Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:linear-gradient(135deg,#eef2f7,#f9fbfd);
    font-family:system-ui,-apple-system,"Segoe UI",Roboto;
}
.page-title{
    font-weight:700;
}
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
}
.card-header{
    background:#111827;
    color:#fff;
    border-radius:18px 18px 0 0;
    font-weight:600;
}
.btn-premium{
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:#fff;
    border:none;
    font-weight:600;
}
.btn-premium:hover{opacity:.9}
.slide-preview{
    width:120px;
    height:80px;
    object-fit:cover;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.15);
}
.table thead{
    background:#1f2937;
    color:#fff;
}
.table tbody tr:hover{
    background:#f1f5ff;
}
.back-btn{
    background:#fff;
    padding:6px 14px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title"><i class="bi bi-images"></i> Manage Home Slides</h3>
        <a href="dashboard.php" class="back-btn text-decoration-none fw-semibold">
            ← Dashboard
        </a>
    </div>

    <?php if($msg): ?>
    <div class="alert alert-<?= $msgType ?> alert-dismissible fade show shadow-sm">
        <?= $msg ?>
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Add Slide -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Add New Slide
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="fw-semibold">Slide Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-5">
                        <label class="fw-semibold">Slide Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <button name="add_slide" class="btn btn-premium w-100">
                            <i class="bi bi-upload"></i> Add
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Slides Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-list-ul"></i> Existing Slides
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($s = $slides->fetch_assoc()): ?>
                <tr>
                    <td>
                        <img src="../uploads/slides/<?= htmlspecialchars($s['image']) ?>" class="slide-preview">
                    </td>
                    <td class="fw-semibold"><?= htmlspecialchars($s['title']) ?></td>
                    <td>
                        <?= $s['status'] ? 
                            '<span class="badge bg-success">Active</span>' :
                            '<span class="badge bg-secondary">Hidden</span>' ?>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-primary me-2"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="<?= $s['id'] ?>"
                                data-title="<?= htmlspecialchars($s['title']) ?>">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Delete this slide?');">
                            <input type="hidden" name="slide_id" value="<?= $s['id'] ?>">
                            <button name="delete_slide" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Slide</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_id" id="edit_id">
                    <label class="fw-semibold">Slide Title</label>
                    <input type="text" name="edit_title" id="edit_title" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button name="update_slide" class="btn btn-premium">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('editModal').addEventListener('show.bs.modal', e => {
    const b = e.relatedTarget;
    document.getElementById('edit_id').value = b.dataset.id;
    document.getElementById('edit_title').value = b.dataset.title;
});
</script>

</body>
</html>
