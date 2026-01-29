<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/auth.php';

render_header('Ingresar');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $errors[] = 'Completa correo y contraseña.';
    } else {
        $user = login_ciudadano(db(), $email, $pass);
        if ($user === false) {
            $errors[] = 'Email o contraseña incorrectos.';
        } else {
            session_start();
            $_SESSION['user_id'] = $user['ciudadano_id'];
            $_SESSION['user_email'] = $user['email'];
            header('Location: panel.php');
            exit;
        }
    }
}
?>

<section class="section container">
  <h1 class="page-title">Iniciar sesión</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach($errors as $err) echo htmlspecialchars($err) . '<br>'; ?>
    </div>
  <?php endif; ?>

  <form method="post" class="card form" action="">
    <div class="form-group">
      <label for="email">Correo electrónico</label>
      <input id="email" type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="username" required />
    </div>

    <div class="form-group">
      <label for="password">Contraseña</label>
      <input id="password" type="password" name="password" autocomplete="current-password" required />
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Ingresar</button>
    </div>
  </form>
</section>

<?php render_footer(); ?>