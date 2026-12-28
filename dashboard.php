<?php
require __DIR__ . '/includes/auth.php'; require_login();
require __DIR__ . '/config/database.php';
$patients = (int)$pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
$doctors = (int)$pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
$appointments = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()")->fetchColumn();
$upcoming = $pdo->query("SELECT a.appointment_date,a.appointment_time,a.status,p.full_name AS patient,d.full_name AS doctor FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id WHERE a.appointment_date >= CURDATE() ORDER BY a.appointment_date,a.appointment_time LIMIT 6")->fetchAll();
$pageTitle='Dashboard'; require __DIR__.'/includes/header.php';
?>
<h1>Dashboard</h1><p class="muted">Welcome, <?= htmlspecialchars(current_user()) ?>.</p>
<div class="grid">
 <div class="card">Registered patients<div class="stat"><?= $patients ?></div></div>
 <div class="card">Doctors<div class="stat"><?= $doctors ?></div></div>
 <div class="card">Appointments today<div class="stat"><?= $appointments ?></div></div>
</div>
<div class="card"><h2>Upcoming appointments</h2>
<?php if (!$upcoming): ?><p class="muted">No upcoming appointments recorded.</p><?php else: ?>
<div class="table-wrap"><table><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Status</th></tr>
<?php foreach($upcoming as $a): ?><tr><td><?= htmlspecialchars($a['appointment_date']) ?></td><td><?= htmlspecialchars(substr($a['appointment_time'],0,5)) ?></td><td><?= htmlspecialchars($a['patient']) ?></td><td><?= htmlspecialchars($a['doctor']) ?></td><td><span class="badge"><?= htmlspecialchars($a['status']) ?></span></td></tr><?php endforeach; ?>
</table></div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
