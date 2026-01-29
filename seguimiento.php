<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/db.php';

start_session_if_needed();

// Usuario debe estar autenticado
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?need=login');
    exit;
}

$reportId = (int)($_GET['id'] ?? 0);
if ($reportId <= 0) {
    http_response_code(404);
    echo 'Reporte no válido.';
    exit;
}

$pdo = db();

// Comprobar que el reporte pertenece al usuario
$check = $pdo->prepare("SELECT reporte_id FROM Reportes WHERE reporte_id = :id AND ciudadano_id = :cid LIMIT 1");
$check->execute([':id' => $reportId, ':cid' => (int)$_SESSION['user_id']]);
if (!$check->fetch()) {
    http_response_code(403);
    render_header('Acceso denegado');
    echo '<section class="section container"><div class="card"><h2>Acceso denegado</h2><p>No tienes permiso para seguir este reporte.</p></div></section>';
    render_footer();
    exit;
}

// Procesar envío de comentario (ciudadano)
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = trim($_POST['texto'] ?? '');
    if ($texto === '') {
        $errors[] = 'Escribe un comentario antes de enviar.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO Comentarios (reporte_id, texto, usuario_admin, comentario_ciudadano) VALUES (:rid, :texto, NULL, :ciud)");
        $stmt->execute([
            ':rid' => $reportId,
            ':texto' => $texto,
            ':ciud' => $_SESSION['user_email'] ?? null
        ]);
        // Redirigir a la vista del reporte
        header('Location: ver_reporte.php?id=' . $reportId);
        exit;
    }
}

// Obtener comentarios existentes (para mostrar contexto)
$comentarios = $pdo->prepare("SELECT comentario_id, fecha_comentario, texto, usuario_admin, comentario_ciudadano FROM vw_comentarios_reporte WHERE reporte_id = :id ORDER BY fecha_comentario ASC");
$comentarios->execute([':id' => $reportId]);
$comentariosList = $comentarios->fetchAll(PDO::FETCH_ASSOC);

render_header('Seguimiento');
?>

<section class="section container">
  <div class="card">
    <h2 class="panel-card-title">Seguimiento del Reporte #<?= (int)$reportId ?></h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?></div>
    <?php endif; ?>

    <form method="post" class="card form" style="margin-bottom:16px">
      <div class="form-group">
        <label for="texto">Agregar comentario</label>
        <textarea id="texto" name="texto" rows="5" required><?= htmlspecialchars($_POST['texto'] ?? '') ?></textarea>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Enviar comentario</button>
        <a class="btn btn-outline" href="ver_reporte.php?id=<?= (int)$reportId ?>">Cancelar</a>
      </div>
    </form>

    <h3>Comentarios anteriores</h3>
    <?php if (empty($comentariosList)): ?>
      <p>No hay comentarios todavía.</p>
    <?php else: ?>
      <?php foreach ($comentariosList as $c): ?>
        <div class="card" style="padding:10px;margin-bottom:10px">
          <div style="font-size:13px;color:var(--color-muted)"><?= htmlspecialchars((string)$c['fecha_comentario']) ?> <?= $c['usuario_admin'] ? ' — ' . htmlspecialchars((string)$c['usuario_admin']) : '' ?></div>
          <div style="margin-top:6px"><?= nl2br(htmlspecialchars((string)$c['texto'])) ?></div>
          <?php if (!empty($c['comentario_ciudadano'])): ?>
            <div style="margin-top:8px;font-size:12px;color:var(--color-muted)">Ciudadano: <?= htmlspecialchars((string)$c['comentario_ciudadano']) ?></div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php
render_footer();