<?php
require __DIR__ . '/includes/auth.php'; require_login(); require __DIR__ . '/config/database.php';
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pid=(int)($_POST['patient_id']??0);$did=(int)($_POST['doctor_id']??0);$date=$_POST['appointment_date']??'';$time=$_POST['appointment_time']??'';$reason=trim($_POST['reason']??'');
 if(!$pid||!$did||!$date||!$time)$error='Patient, doctor, date and time are required.';
 else{
  $check=$pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id=? AND appointment_date=? AND appointment_time=? AND status <> 'Cancelled'");
  $check->execute([$did,$date,$time]);
  if($check->fetchColumn())$error='This doctor already has an appointment at that date and time.';
  else{$s=$pdo->prepare('INSERT INTO appointments(patient_id,doctor_id,appointment_date,appointment_time,reason) VALUES(?,?,?,?,?)');$s->execute([$pid,$did,$date,$time,$reason]);$success='Appointment booked successfully.';}
 }
}
if(isset($_GET['cancel'])){$s=$pdo->prepare("UPDATE appointments SET status='Cancelled' WHERE id=?");$s->execute([(int)$_GET['cancel']]);header('Location: appointments.php');exit;}
$patients=$pdo->query('SELECT id,full_name FROM patients ORDER BY full_name')->fetchAll();$doctors=$pdo->query('SELECT id,full_name,specialty FROM doctors ORDER BY full_name')->fetchAll();
$rows=$pdo->query('SELECT a.*,p.full_name patient,d.full_name doctor FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id ORDER BY appointment_date DESC,appointment_time DESC')->fetchAll();
$pageTitle='Appointments';require __DIR__.'/includes/header.php';
?>
<h1>Appointment management</h1>
<?php if($error):?><div class="error"><?=htmlspecialchars($error)?></div><?php endif;?><?php if($success):?><div class="message"><?=htmlspecialchars($success)?></div><?php endif;?>
<div class="card"><h2>Book appointment</h2>
<?php if(!$patients||!$doctors):?><p class="muted">Add at least one patient and one doctor before booking.</p><?php else:?>
<form method="post" class="grid">
<div><label>Patient *</label><select name="patient_id" required><option value="">Select patient</option><?php foreach($patients as $p):?><option value="<?=$p['id']?>"><?=htmlspecialchars($p['full_name'])?></option><?php endforeach;?></select></div>
<div><label>Doctor *</label><select name="doctor_id" required><option value="">Select doctor</option><?php foreach($doctors as $d):?><option value="<?=$d['id']?>"><?=htmlspecialchars($d['full_name'].' — '.$d['specialty'])?></option><?php endforeach;?></select></div>
<div><label>Date *</label><input type="date" name="appointment_date" min="<?=date('Y-m-d')?>" required></div><div><label>Time *</label><input type="time" name="appointment_time" required></div>
<div><label>Reason</label><input name="reason"></div><div class="actions"><button>Book appointment</button></div>
</form><?php endif;?></div>
<div class="card"><h2>Appointment records</h2><div class="table-wrap"><table><tr><th>Date</th><th>Time</th><th>Patient</th><th>Doctor</th><th>Reason</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $r):?><tr><td><?=htmlspecialchars($r['appointment_date'])?></td><td><?=htmlspecialchars(substr($r['appointment_time'],0,5))?></td><td><?=htmlspecialchars($r['patient'])?></td><td><?=htmlspecialchars($r['doctor'])?></td><td><?=htmlspecialchars($r['reason']??'')?></td><td><?=htmlspecialchars($r['status'])?></td><td><?php if($r['status']!=='Cancelled'):?><a class="btn danger" href="?cancel=<?=$r['id']?>" onclick="return confirm('Cancel this appointment?')">Cancel</a><?php endif;?></td></tr><?php endforeach;?>
</table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
