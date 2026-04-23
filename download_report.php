<?php
session_start();
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/dompdf/autoload.inc.php";

use Dompdf\Dompdf;

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ======================
   FETCH USER DATA
====================== */
$stmt = $conn->prepare("SELECT name, height, weight FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* ======================
   FETCH TOTALS
====================== */
$stmt = $conn->prepare("SELECT SUM(calories_burned) FROM workouts WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$burned = $stmt->get_result()->fetch_row()[0] ?? 0;

$stmt = $conn->prepare("SELECT SUM(calories) FROM diet WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$intake = $stmt->get_result()->fetch_row()[0] ?? 0;

/* ======================
   BMI CALCULATION
====================== */
$bmi = 0;
$bmiCategory = "N/A";
$bmiColor = "#6c757d";

if ($user['height'] > 0) {
    $bmi = round($user['weight'] / ($user['height'] * $user['height']), 1);

    if ($bmi < 18.5) {
        $bmiCategory = "Underweight";
        $bmiColor = "#ffc107";
    } elseif ($bmi < 25) {
        $bmiCategory = "Normal";
        $bmiColor = "#28a745";
    } elseif ($bmi < 30) {
        $bmiCategory = "Overweight";
        $bmiColor = "#fd7e14";
    } else {
        $bmiCategory = "Obese";
        $bmiColor = "#dc3545";
    }
}

/* ======================
   PDF HTML (UI STYLE)
====================== */
$html = "
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 14px;
    color: #333;
}
.header {
    text-align: center;
    background: #0d6efd;
    color: white;
    padding: 15px;
    border-radius: 6px;
}
.section {
    margin-top: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.section h4 {
    margin-bottom: 10px;
    color: #0d6efd;
}
.table {
    width: 100%;
    border-collapse: collapse;
}
.table td {
    padding: 8px;
    border-bottom: 1px solid #eee;
}
.badge {
    padding: 6px 10px;
    color: white;
    border-radius: 4px;
    font-size: 12px;
}
.footer {
    text-align: center;
    margin-top: 30px;
    font-size: 11px;
    color: gray;
}
</style>

<div class='header'>
    <h2>Fitness & Diet Report</h2>
    <p>Personal Health Summary</p>
</div>

<div class='section'>
    <h4>User Details</h4>
    <table class='table'>
        <tr><td><b>Name</b></td><td>{$user['name']}</td></tr>
        <tr><td><b>Height</b></td><td>{$user['height']} m</td></tr>
        <tr><td><b>Weight</b></td><td>{$user['weight']} kg</td></tr>
    </table>
</div>

<div class='section'>
    <h4>BMI Information</h4>
    <p>
        <b>BMI Value:</b> $bmi <br><br>
        <b>Category:</b>
        <span class='badge' style='background:$bmiColor;'>$bmiCategory</span>
    </p>
</div>

<div class='section'>
    <h4>Calorie Summary</h4>
    <table class='table'>
        <tr>
            <td><b>Total Calories Burned</b></td>
            <td>$burned kcal</td>
        </tr>
        <tr>
            <td><b>Total Calories Intake</b></td>
            <td>$intake kcal</td>
        </tr>
    </table>
</div>

<div class='footer'>
    Generated on " . date("d M Y, h:i A") . "<br>
    Fitness Tracker System
</div>
";

/* ======================
   GENERATE PDF
====================== */
$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper("A4", "portrait");
$pdf->render();

/* ======================
   DOWNLOAD
====================== */
$pdf->stream("Fitness_Report.pdf", ["Attachment" => true]);
exit();
