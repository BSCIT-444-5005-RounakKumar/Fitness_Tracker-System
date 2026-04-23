<?php
session_start();
require_once "../includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* FETCH USER DATA */
$stmt = $conn->prepare("SELECT height, weight FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$height = $user['height'];
$weight = $user['weight'];

$bmi = ($height > 0) ? round($weight / ($height * $height), 1) : 0;

/* TOTAL WORKOUTS */
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM workouts WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$totalWorkouts = $stmt->get_result()->fetch_assoc()['total'];

/* CALORIES BURNED */
$stmt = $conn->prepare("SELECT SUM(calories_burned) AS burned FROM workouts WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$calBurned = $stmt->get_result()->fetch_assoc()['burned'] ?? 0;

/* CALORIES INTAKE */
$stmt = $conn->prepare("SELECT SUM(calories) AS intake FROM diet WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$calIntake = $stmt->get_result()->fetch_assoc()['intake'] ?? 0;

/* DAILY DATA */
$burnedData = $intakeData = [];

$stmt = $conn->prepare("
    SELECT workout_date, SUM(calories_burned) AS burned
    FROM workouts WHERE user_id = ?
    GROUP BY workout_date ORDER BY workout_date
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) $burnedData[$r['workout_date']] = $r['burned'];

$stmt = $conn->prepare("
    SELECT diet_date, SUM(calories) AS intake
    FROM diet WHERE user_id = ?
    GROUP BY diet_date ORDER BY diet_date
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) $intakeData[$r['diet_date']] = $r['intake'];

$dates = array_unique(array_merge(array_keys($burnedData), array_keys($intakeData)));
sort($dates);

$burned = $intake = [];
foreach ($dates as $d) {
    $burned[] = $burnedData[$d] ?? 0;
    $intake[] = $intakeData[$d] ?? 0;
}

/* WORKOUT TYPE */
$workoutTypes = $caloriesByType = [];
$stmt = $conn->prepare("
    SELECT workout_type, SUM(calories_burned) AS total
    FROM workouts WHERE user_id = ?
    GROUP BY workout_type
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
while ($r = $res->fetch_assoc()) {
    $workoutTypes[] = $r['workout_type'];
    $caloriesByType[] = $r['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Fitness Tracker</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --green:#198754;
    --bg-light:#f4f6f9;
    --bg-dark:#0f172a;
    --card-light:#ffffff;
    --card-dark:#1e293b;
    --text-dark:#e5e7eb;
}

body{
    font-family:'Poppins',sans-serif;
    background:var(--bg-light);
    transition:.3s;
}

body.dark{
    background:var(--bg-dark);
    color:var(--text-dark);
}

.sidebar{
    min-height:100vh;
    background:linear-gradient(180deg,#198754,#0f5132);
    color:#fff;
    padding:25px;
}

.sidebar a{
    display:flex;
    gap:10px;
    align-items:center;
    color:#fff;
    padding:12px 14px;
    border-radius:10px;
    text-decoration:none;
    margin-bottom:6px;
    transition:.2s;
}

.sidebar a:hover{ background:rgba(232, 13, 188, 0.2); }
.sidebar .logout{ background:#dc3545; }

.card{
    border-radius:18px;
    transition:.2s;
}

.card:hover{ transform:translateY(-5px); }

body.dark .card,
body.dark .list-group-item{
    background:var(--card-dark);
    color:var(--text-dark);
}

.mode-btn{
    border:none;
    width:40px;
    height:40px;
    border-radius:50%;
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <h4 class="fw-bold mb-4">🏋️ FitnessTracker</h4>
    <a href="dashboard.php">📊 Dashboard</a>
    <a href="../add_workout.php">➕ Add Workout</a>
    <a href="../add_diet.php">🥗 Add Diet</a>
    <a href="../workout_history.php">📅 Workout History</a>
    <a href="../diet_history.php">📖 Diet History</a>
    <a href="../download_report.php">⬇️ Download Report</a>
    <a href="../profile.php">👤 Profile</a>
    <a href="../change_password.php">🔒 Change Password</a>
    <a href="logout.php" class="logout mt-4 justify-content-center">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="col-md-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">Dashboard</h3>
    <div class="d-flex gap-3 align-items-center">
        <span class="text-primary" style="font-size:20px;">
            Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
        </span>
        <button class="mode-btn" onclick="toggleMode()">🌙</button>
    </div>
</div>

<!-- STATS -->
<div class="row g-4 mb-4">
<?php
$stats = [
    ["BMI",$bmi],
    ["Calories Burned",$calBurned],
    ["Calories Intake",$calIntake],
    ["Total Workouts",$totalWorkouts]
];
foreach($stats as $s):
?>
<div class="col-md-3">
    <div class="card p-3 text-center shadow-sm">
        <h6 class="text-primary"><?= $s[0] ?></h6>
        <h3 class="fw-bold"><?= $s[1] ?></h3>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- CHARTS -->
<div class="row g-4">
<div class="col-md-8">
<div class="card p-4 shadow-sm">
<h5 class="fw-bold mb-3">Calorie Comparison</h5>
<canvas id="calorieChart"></canvas>
<hr>
<h5 class="fw-bold mb-3">Workout Types</h5>
<canvas id="workoutTypeChart"></canvas>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 shadow-sm">
<h5 class="fw-bold mb-3">Quick Tips</h5>
<ul class="list-group list-group-flush">
<li class="list-group-item">💧 Drink enough water</li>
<li class="list-group-item">🏃 30 min exercise daily</li>
<li class="list-group-item">🥗 Balanced diet</li>
</ul>
</div>
</div>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggleMode(){
    document.body.classList.toggle("dark");
    localStorage.setItem("darkMode", document.body.classList.contains("dark"));
}
if(localStorage.getItem("darkMode")==="true"){
    document.body.classList.add("dark");
}

new Chart(calorieChart,{
    type:'line',
    data:{
        labels:<?= json_encode($dates) ?>,
        datasets:[
            {label:'Burned',data:<?= json_encode($burned) ?>,borderWidth:2,tension:.4},
            {label:'Intake',data:<?= json_encode($intake) ?>,borderWidth:2,tension:.4}
        ]
    },
    options:{scales:{y:{beginAtZero:true}}}
});

new Chart(workoutTypeChart,{
    type:'bar',
    data:{
        labels:<?= json_encode($workoutTypes) ?>,
        datasets:[{label:'Calories',data:<?= json_encode($caloriesByType) ?>}]
    },
    options:{scales:{y:{beginAtZero:true}}}
});
</script>

</body>
</html>
