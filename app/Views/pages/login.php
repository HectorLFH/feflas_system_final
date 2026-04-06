<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
if (admin_logged_in()) redirect_to('/feflas_system_final/admin/index.php');

if (is_post()) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        flash('success', 'Bienvenido al panel FEFLAS.');
        redirect_to('/feflas_system_final/admin/index.php');
    }
    flash('error', 'Credenciales inválidas.');
}
$pageTitle = 'Iniciar sesión';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h1>Iniciar sesión</h1>
    <p>Ingresa tus credenciales para acceder al panel administrativo FEFLAS.</p>
    <?php if($m=flash('error')): ?><div class="alert error"><?= e($m) ?></div><?php endif; ?>
    <form method="post">
      <label>Correo electrónico
        <input class="input" type="email" name="email" value="admin@feflas.local" required>
      </label>
      <label>Contraseña
        <input class="input" type="password" name="password" value="Admin123*" required>
      </label>
      <button class="btn btn-yellow" type="submit">Entrar al dashboard</button>
    </form>
    <div class="note" style="margin-top:16px">Demo: <strong>admin@feflas.local</strong> / <strong>Admin123*</strong></div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
