<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? 'Hospital Management System';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="dashboard.php">CarePoint <span>Hospital</span></a>
  <nav>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="dashboard.php">Dashboard</a>
      <a href="patients.php">Patients</a>
      <a href="doctors.php">Doctors</a>
      <a href="appointments.php">Appointments</a>
      <a href="logout.php">Logout</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
