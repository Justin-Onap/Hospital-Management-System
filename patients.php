<?php
require __DIR__.'/includes/auth.php'; require_login(); require __DIR__.'/config/database.php';
$error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $name=trim($_POST['full_name']??''); $dob=$_POST['date_of_birth']?:null; $gender=$_POST['gender']??'Other'; $phone=trim($_POST['phone']??''); $email=trim($_POST['email']??''); $address=trim($_POST['address']??'');
 if ($name==='') $error='Patient name is required.';
 else { $stmt=$pdo->prepare('INSERT INTO patients(full_name,date_of_birth,gender,phone,email,address) VALUES(?,?,?,?,?,?)'); $stmt->execute([$name,$dob,$gender,$phone,$email,$address]); $success='Patient added successfully.'; }
}
$rows=$pdo->query('SELECT * FROM patients ORDER BY id DESC')->fetchAll();
$pageTitle='Patients'; require __DIR__.'/includes/header.php';
?>
<h1>Patient management</h1>
<?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?><?php if($success): ?><div class="message"><?=htmlspecialchars($success)?></div><?php endif; ?>
<div class="card"><h2>Register patient</h2><form method="post" class="grid">
<div><label>Full name *</label><input name="full_name" required></div>
<div><label>Date of birth</label><input type="date" name="date_of_birth"></div>
<div><label>Gender</label><select name="gender"><option>Female</option><option>Male</option><option>Other</option></select></div>
<div><label>Phone</label><input name="phone"></div><div><label>Email</label><input type="email" name="email"></div>
<div><label>Address</label><input name="address"></div><div class="actions"><button>Add patient</button></div>
</form></div>
<div class="card"><h2>Patient records</h2><div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>DOB</th><th>Gender</th><th>Phone</th><th>Email</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?=htmlspecialchars($r['full_name'])?></td><td><?=htmlspecialchars($r['date_of_birth']??'')?></td><td><?=htmlspecialchars($r['gender'])?></td><td><?=htmlspecialchars($r['phone']??'')?></td><td><?=htmlspecialchars($r['email']??'')?></td></tr><?php endforeach; ?>
</table></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
