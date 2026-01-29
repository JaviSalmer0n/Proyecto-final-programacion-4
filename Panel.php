<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
require_once __DIR__ . '/includes/reports.php';
require_once __DIR__ . '/includes/db.php';

start_session_if_needed();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?need=login');
    exit;
}

$pdo = db();
$reportes = obtener_reportes_usuario($pdo, (int)$_SESSION['user_id']);

render_header('Panel');
?>
<section class="section container panel-section">
  <div class="panel-header">
    <h1 class="page-title">Mi Panel (Ciudadano)</h1>
    <a href="nuevo_reporte.php" class="btn btn-primary panel-new-btn">Nuevo Reporte</a>
  </div>

  <div class="card panel-table-card">
    <h2 class="panel-card-title">Informes</h2>
    <div class="table-responsive">
      <table class="panel-table">
        <thead>
          <tr>
            <th>Identificación</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Empresa</th>
            <th>Creado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($reportes)): ?>
            <tr><td colspan="7">No tienes reportes registrados.</td></tr>
          <?php else: ?>
            <?php foreach ($reportes as $r): ?>
              <tr>
                <!-- ID como entero -->
                <td><?= (int)($r['reporte_id'] ?? 0) ?></td>

                <!-- Campos que son strings: escaparlos con htmlspecialchars -->
                <td><?= htmlspecialchars((string)($r['tipo_servicio'] ?? 'N/A')) ?></td>
                <td><?= htmlspecialchars((string)($r['descripcion'] ?? '')) ?></td>

                <td>
                  <?php
                    $estado = strtolower((string)($r['estado_direccion'] ?? 'pendiente'));
                    if ($estado === 'pendiente') {
                      echo '<span class="badge badge-pendiente">PENDIENTE</span>';
                    } elseif (in_array($estado, ['asignado','en_proceso','proceso'])) {
                      echo '<span class="badge badge-proceso">EN PROCESO</span>';
                    } else {
                      echo '<span class="badge badge-resuelto">RESUELTO</span>';
                    }
                  ?>
                </td>

                <td><?= htmlspecialchars((string)($r['dependencia'] ?? '-')) ?></td>
                <td><?= htmlspecialchars((string)($r['fecha_reporte'] ?? '')) ?></td>

                <td class="panel-actions">
                  <a class="btn btn-outline small" href="ver_reporte.php?id=<?= (int)($r['reporte_id'] ?? 0) ?>">Ver</a>
                  <?php if (empty($r['asignacion_id'])): ?>
                    <a class="btn btn-primary small" href="seguimiento.php?id=<?= (int)($r['reporte_id'] ?? 0) ?>">Seguimiento</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php
render_footer();