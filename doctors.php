<?php
require __DIR__ . '/includes/auth.php'; require_login(); require __DIR__ . '/config/database.php';
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['full_name']??'');$specialty=trim($_POST['specialty']??'');$phone=trim($_POST['phone']??'');$email=trim($_POST['email']??'');
 if($name===''||$specialty==='')$error='Doctor name and specialty are required.';
 else{$s=$pdo->prepare('INSERT INTO doctors(full_name,specialty,phone,email) VALUES(?,?,?,?)');$s->execute([$name,$specialty,$phone,$email]);$success='Doctor added successfully.';}
}
$rows=$pdo->query('SELECT * FROM doctors ORDER BY full_name')->fetchAll();
$pageTitle='Doctors';require __DIR__.'/includes/header.php';
?>
<h1>Doctor management</h1>
<?php if($error):?><div class="error"><?=htmlspecialchars($error)?></div><?php endif;?><?php if($success):?><div class="message"><?=htmlspecialchars($success)?></div><?php endif;?>
<div class="card"><h2>Add doctor</h2><form method="post" class="grid">
<div><label>Full name *</label><input name="full_name" required></div><div><label>Specialty *</label><input name="specialty" required placeholder="e.g. General Medicine"></div><div><label>Phone</label><input name="phone"></div><div><label>Email</label><input type="email" name="email"></div><div class="actions"><button>Add doctor</button></div>
</form></div>
<div class="card"><h2>Doctors</h2><div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>Specialty</th><th>Phone</th><th>Email</th></tr>
<?php foreach($rows as $r):?><tr><td><?=$r['id']?></td><td><?=htmlspecialchars($r['full_name'])?></td><td><?=htmlspecialchars($r['specialty'])?></td><td><?=htmlspecialchars($r['phone']??'')?></td><td><?=htmlspecialchars($r['email']??'')?></td></tr><?php endforeach;?>
</table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
