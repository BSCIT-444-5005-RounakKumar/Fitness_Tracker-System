<?php
require_once "includes/db.php";

/* FETCH ACTIVE SLIDES */
$slides = $conn->query(
    "SELECT * FROM home_slides WHERE status=1 ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Fitness & Diet Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>

/* ====== NAVBAR UPGRADE ====== */
.navbar {
    background: rgba(25, 135, 84, 0.85) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255,255,255,0.15);
}

.navbar-brand {
    font-size: 1.4rem;
    letter-spacing: 0.5px;
}

.navbar-nav .nav-link {
    position: relative;
    font-weight: 500;
    margin: 0 6px;
    padding: 8px 4px;
    transition: color 0.3s;
}

/* underline animation */
.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    width: 0%;
    height: 2px;
    background: #fff;
    transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover::after,
.navbar-nav .nav-link.active::after {
    width: 100%;
}

.navbar-nav .nav-link:hover {
    color: #eafff3 !important;
}

/* buttons */
.navbar .btn {
    border-radius: 20px;
    padding: 6px 16px;
    font-weight: 500;
}

/* dark mode navbar */
.dark-mode .navbar {
    background: rgba(15, 81, 50, 0.9) !important;
}


:root {
    --primary:#198754;
    --bg-light:#ffffff;
    --bg-dark:#121212;
    --card-dark:#1e1e1e;
    --text-dark:#eaeaea;
}

body {
    font-family: 'Poppins', sans-serif;
    padding-top:57px;
    background:var(--bg-light);
    transition:0.3s;
}

/* DARK MODE */
body.dark-mode {
    background:var(--bg-dark);
    color:var(--text-dark);
}

.dark-mode .navbar,
.dark-mode footer {
    background:#0f5132 !important;
}

.dark-mode .card,
.dark-mode .feature-card {
    background:var(--card-dark);
    color:var(--text-dark);
}

.dark-mode .text-muted {
    color:#aaa !important;
}

/* SLIDER */
.carousel-item img {
    height:calc(100vh - 57px);
    object-fit:cover;
}
.slider-overlay {
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
}

/* FEATURES */
.feature-card {
        border: none;
        transition: 0.2s ease-in-out; /* Smooth animation */
        background: #fff;
    }

    /* The 'Looping' interaction - What happens on Hover */
    .feature-card:hover {
        transform: translateY(-10px); /* Moves up slightly */
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important; /* Adds deeper shadow */
    }
.feature-icon {
    font-size:40px;
    color:var(--primary);
}

/* ABOUT */
.about-box {
    background:linear-gradient(135deg,#198754,#20c997);
    color:white;
    border-radius:16px;
    padding:40px;
}

/* FOOTER */
footer {
    background:#198754;
    color:white;
}
</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
<div class="container">
    <a class="navbar-brand fw-bold" href="#">
        <i class="bi bi-heart-pulse-fill me-1"></i> FitnessTracker
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="nav">
        <ul class="navbar-nav align-items-lg-center">
            <li class="nav-item">
                <a class="nav-link active" href="#">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#features">Features</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#about">About</a>
            </li>

            <li class="nav-item ms-lg-3">
                <button class="btn btn-outline-light btn-sm" onclick="toggleDarkMode()" title="Toggle dark mode">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </li>

            <li class="nav-item ms-lg-3">
                <a class="btn btn-light btn-sm" href="auth/login.php">Login</a>
            </li>
            <li class="nav-item ms-2">
                <a class="btn btn-outline-light btn-sm" href="auth/register.php">Register</a>
            </li>
        </ul>
    </div>
</div>
</nav>


<!-- ================= SLIDER ================= -->
<?php if($slides && $slides->num_rows > 0): ?>
<div id="homeSlider" class="carousel slide" data-bs-ride="carousel">
<div class="carousel-inner">

<?php $active="active"; ?>
<?php while($s=$slides->fetch_assoc()): ?>
<div class="carousel-item <?= $active ?>">
    <img src="uploads/slides/<?= htmlspecialchars($s['image']) ?>" class="w-100">
    <div class="slider-overlay"></div>
    <div class="carousel-caption">
        <h1 class="fw-bold"><?= htmlspecialchars($s['title']) ?></h1>
        <p class="fs-5">Track workouts • Control diet • Stay healthy</p>
        <a href="auth/register.php" class="btn btn-success btn-lg mt-2">Start Your Journey</a>
    </div>
</div>
<?php $active=""; endwhile; ?>

</div>

<button class="carousel-control-prev" data-bs-target="#homeSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
</button>
<button class="carousel-control-next" data-bs-target="#homeSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
</button>
</div>
<?php endif; ?>

<!-- ================= FEATURES ================= -->
<section id="features" class="py-5">
<div class="container">
<div class="text-center mb-5">
    <h2 class="fw-bold">Why Choose Us?</h2>
    <p class="text-muted">Designed for fitness-focused people</p>
</div>

<div class="row g-4">
<div class="col-md-4">
    <div class="card feature-card h-100 text-center p-4">
        <i class="bi bi-activity feature-icon mb-3"></i>
        <h5 class="fw-bold">Workout Tracking</h5>
        <p class="text-muted">Monitor exercises, duration and calories burned.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="card feature-card h-100 text-center p-4">
        <i class="bi bi-egg-fried feature-icon mb-3"></i>
        <h5 class="fw-bold">Diet Planner</h5>
        <p class="text-muted">Plan meals and maintain calorie balance.</p>
    </div>
</div>

<div class="col-md-4">
    <div class="card feature-card h-100 text-center p-4">
        <i class="bi bi-heart-pulse feature-icon mb-3"></i>
        <h5 class="fw-bold">Health Metrics</h5>
        <p class="text-muted">BMI calculation and health insights.</p>
    </div>
</div>
</div>
</div>
</section>

<!-- ================= ABOUT ================= -->
<section id="about" class="py-5">
<div class="container">
<div class="about-box">
<div class="row align-items-center">
<div class="col-md-7">
    <h2 class="fw-bold mb-3">About This Project</h2>
    <p>
        Online Fitness & Diet Tracker is a modern web application developed as a
        final year project. It helps users manage workouts, diet plans and health
        metrics using a secure PHP & MySQL backend.
    </p>
    <p class="mb-0">
        Built with real-world admin control, activity logs and scalable design.
    </p>
</div>
<div class="col-md-5 text-center">
    <i class="bi bi-bar-chart-line-fill display-1"></i>
</div>
</div>
</div>
</div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="py-3 text-center">
<div class="container">
<p class="mb-0">
© <?= date("Y") ?> Online Fitness & Diet Tracker | Final Year Project
</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleDarkMode(){
    document.body.classList.toggle("dark-mode");
    localStorage.setItem("darkMode",
        document.body.classList.contains("dark-mode"));
}
if(localStorage.getItem("darkMode")==="true"){
    document.body.classList.add("dark-mode");
}
</script>

</body>
</html>
