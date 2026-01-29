<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/auth.php';

render_header('Registrarse');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $telefono = trim($_POST['telefono'] ?? '');
    $genero = $_POST['genero'] ?? 'Otro';

    if ($nombre === '' || $apellido === '' || $correo === '' || $pass === '') {
        $errors[] = 'Completa todos los campos requeridos.';
    } else {
        try {
            $id = register_ciudadano(db(), $nombre, $apellido, $correo, $telefono, $pass, $genero);
            // iniciar sesión directo
            session_start();
            $_SESSION['user_id'] = $id;
            $_SESSION['user_email'] = $correo;
            header('Location: panel.php');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Error al registrar: ' . $e->getMessage();
        }
    }
}
?>

<section class="section container">
  <h1 class="page-title">Registro</h1>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <?php foreach($errors as $err) echo htmlspecialchars($err) . '<br>'; ?>
    </div>
  <?php endif; ?>

  <form method="post" class="card form" action="">
    <div class="form-group">
      <label for="nombre">Nombre(s)</label>
      <input id="nombre" type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required />
    </div>

    <div class="form-group">
      <label for="apellido">Apellido</label>
      <input id="apellido" type="text" name="apellido" value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>" required />
    </div>

    <div class="form-group">
      <label for="correo">Correo</label>
      <input id="correo" type="email" name="correo" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" required />
    </div>

    <div class="form-group">
      <label for="telefono">Teléfono</label>
      <input id="telefono" type="text" name="telefono" value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>" />
    </div>

    <div class="form-group">
      <label for="pass">Contraseña</label>
      <input id="pass" type="password" name="pass" required />
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Crear Cuenta</button>
    </div>
  </form>
</section>

<?php render_footer(); ?>