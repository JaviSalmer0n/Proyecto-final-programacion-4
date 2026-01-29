<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/reports.php';
require_once __DIR__ . '/includes/db.php';

start_session_if_needed(); // función en layout.php; si no existe, usa session_start()

// Forzar autenticación
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?need=login');
    exit;
}

$pdo = db();

// Cargar tipos de servicio para el select
$tipos = $pdo->query("SELECT tipo_servicio_id, nombre FROM Tipos_Servicio ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = (int) ($_POST['tipo'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $direccion = [
        'calle' => trim($_POST['calle'] ?? ''),
        'numero' => trim($_POST['numero'] ?? ''),
        'colonia' => trim($_POST['colonia'] ?? ''),
        'municipio' => trim($_POST['municipio'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'codigo_postal' => trim($_POST['codigo_postal'] ?? ''),
    ];

    if ($tipo <= 0 || $descripcion === '') {
        $errors[] = 'Completa el tipo de servicio y la descripción.';
    } else {
        try {
            $newId = crear_reporte(db(), (int)$_SESSION['user_id'], $tipo, $descripcion, $direccion);
            $success = 'Reporte creado correctamente (ID: ' . $newId . ').';
            // Redirigir al panel para ver su reporte
            header('Location: panel.php?created=' . $newId);
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Error al crear el reporte: ' . $e->getMessage();
        }
    }
}

render_header('Nuevo Reporte');
?>

<section class="section container">
  <h1 class="page-title">Registrar Nueva Incidencia</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><?php foreach($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="post" class="card form">
    <div class="form-group">
      <label for="tipo">Tipo de problema</label>
      <select id="tipo" name="tipo" required>
        <option value="">Selecciona...</option>
        <?php foreach($tipos as $t): ?>
          <option value="<?= (int)$t['tipo_servicio_id'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label for="descripcion">Descripción</label>
      <textarea id="descripcion" name="descripcion" rows="5" required><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
    </div>

    <h3>Ubicación</h3>
    <div class="form-group">
      <label for="calle">Calle</label>
      <input id="calle" name="calle" type="text" value="<?= htmlspecialchars($_POST['calle'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="numero">Número</label>
      <input id="numero" name="numero" type="text" value="<?= htmlspecialchars($_POST['numero'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="colonia">Colonia</label>
      <input id="colonia" name="colonia" type="text" value="<?= htmlspecialchars($_POST['colonia'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="municipio">Municipio</label>
      <input id="municipio" name="municipio" type="text" value="<?= htmlspecialchars($_POST['municipio'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="estado">Estado</label>
      <input id="estado" name="estado" type="text" value="<?= htmlspecialchars($_POST['estado'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="codigo_postal">Código Postal</label>
      <input id="codigo_postal" name="codigo_postal" type="text" value="<?= htmlspecialchars($_POST['codigo_postal'] ?? '') ?>">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Enviar Reporte</button>
    </div>
  </form>
</section>

<?php render_footer(); ?>