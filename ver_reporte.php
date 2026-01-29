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

// Verificar que el reporte pertenezca al usuario
$sql = "
  SELECT
    r.*,
    ts.nombre AS tipo_servicio,
    a.asignacion_id,
    d.nombre AS dependencia,
    a.encargado
  FROM Reportes r
  LEFT JOIN Tipos_Servicio ts ON r.tipo_servicio_id = ts.tipo_servicio_id
  LEFT JOIN Asignaciones a ON a.reporte_id = r.reporte_id
  LEFT JOIN Dependencias d ON a.dependencia_id = d.dependencia_id
  WHERE r.reporte_id = :id AND r.ciudadano_id = :cid
  LIMIT 1
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $reportId, ':cid' => (int)$_SESSION['user_id']]);
$reporte = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reporte) {
    // No existe o no pertenece al usuario
    http_response_code(404);
    render_header('Reporte no encontrado');
    echo '<section class="section container"><div class="card"><h2>Reporte no encontrado</h2><p>El reporte no existe o no tienes permiso para verlo.</p></div></section>';
    render_footer();
    exit;
}

// Obtener comentarios
$comentarios = $pdo->prepare("SELECT comentario_id, fecha_comentario, texto, usuario_admin, comentario_ciudadano FROM vw_comentarios_reporte WHERE reporte_id = :id ORDER BY fecha_comentario ASC");
$comentarios->execute([':id' => $reportId]);
$comentariosList = $comentarios->fetchAll(PDO::FETCH_ASSOC);

// Obtener historial
$historial = $pdo->prepare("SELECT historial_id, estado_anterior, estado_nuevo, fecha_cambio, usuario_admin FROM vw_historial_detallado WHERE reporte_id = :id ORDER BY fecha_cambio ASC");
$historial->execute([':id' => $reportId]);
$historialList = $historial->fetchAll(PDO::FETCH_ASSOC);

render_header('Ver Reporte');
?>

<section class="section container">
  <div class="card">
    <h2 class="panel-card-title">Detalle del Reporte #<?= (int)$reporte['reporte_id'] ?></h2>

    <div style="display:flex;gap:28px;flex-wrap:wrap;margin-top:12px">
      <div style="flex:1;min-width:280px">
        <h3>Información</h3>
        <p><strong>Tipo:</strong> <?= htmlspecialchars((string)($reporte['tipo_servicio'] ?? '')) ?></p>
        <p><strong>Descripción:</strong><br><?= nl2br(htmlspecialchars((string)($reporte['descripcion'] ?? ''))) ?></p>
        <p><strong>Estado:</strong>
          <?php
            $estado = strtolower((string)($reporte['estado_direccion'] ?? 'pendiente'));
            if ($estado === 'pendiente') echo '<span class="badge badge-pendiente">PENDIENTE</span>';
            elseif (in_array($estado, ['asignado','en_proceso','proceso'])) echo '<span class="badge badge-proceso">EN PROCESO</span>';
            else echo '<span class="badge badge-resuelto">RESUELTO</span>';
          ?>
        </p>
        <p><strong>Empresa / Encargado:</strong> <?= htmlspecialchars((string)($reporte['dependencia'] ?? '-')) ?> <?= $reporte['encargado'] ? ' / ' . htmlspecialchars((string)$reporte['encargado']) : '' ?></p>
        <p><strong>Creado:</strong> <?= htmlspecialchars((string)($reporte['fecha_reporte'] ?? '')) ?></p>
      </div>

      <div style="flex:1;min-width:260px">
        <h3>Ubicación</h3>
        <p><?= htmlspecialchars((string)($reporte['calle'] ?? '')) ?> <?= htmlspecialchars((string)($reporte['numero'] ?? '')) ?></p>
        <p><?= htmlspecialchars((string)($reporte['colonia'] ?? '')) ?>, <?= htmlspecialchars((string)($reporte['municipio'] ?? '')) ?></p>
        <p><?= htmlspecialchars((string)($reporte['estado'] ?? '')) ?> - <?= htmlspecialchars((string)($reporte['codigo_postal'] ?? '')) ?></p>
      </div>
    </div>

    <hr style="margin:18px 0">

    <div style="display:flex;gap:24px;flex-wrap:wrap">
      <div style="flex:1;min-width:300px">
        <h3>Historial</h3>
        <?php if (empty($historialList)): ?>
          <p>No hay historial registrado.</p>
        <?php else: ?>
          <ul>
            <?php foreach ($historialList as $h): ?>
              <li>
                <strong><?= htmlspecialchars((string)$h['fecha_cambio']) ?></strong> —
                <?= htmlspecialchars((string)($h['estado_anterior'] ?? '-')) ?> →
                <?= htmlspecialchars((string)($h['estado_nuevo'] ?? '-')) ?>
                <?= $h['usuario_admin'] ? ' (' . htmlspecialchars((string)$h['usuario_admin']) . ')' : '' ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <div style="flex:1;min-width:300px">
        <h3>Comentarios</h3>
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
    </div>

    <div style="margin-top:18px">
      <a class="btn btn-outline" href="panel.php">Volver al Panel</a>
      <a class="btn btn-primary" href="seguimiento.php?id=<?= (int)$reporte['reporte_id'] ?>">Agregar comentario</a>
    </div>
  </div>
</section>

<?php
render_footer();