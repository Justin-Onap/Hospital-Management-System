<?php
session_start();
require __DIR__ . '/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="card login">
<h1>CarePoint Hospital</h1>
<p class="muted">Sign in to manage hospital records.</p>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post">
<label>Email</label><input type="email" name="email" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<div class="actions"><button type="submit">Sign in</button></div>
</form>
<p class="muted">Demo login: admin@carepoint.test / password</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
