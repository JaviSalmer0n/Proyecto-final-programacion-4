<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
render_header('Estadísticas');

$stats = [
  'totales' => 128,
  'pendientes' => 37,
  'proceso' => 65,
  'resueltos' => 26
];

$incidenciasZona = [
  ['zona' => 'Centro', 'total' => 46],
  ['zona' => 'Norte', 'total' => 28],
  ['zona' => 'Sur', 'total' => 32],
  ['zona' => 'Oriente', 'total' => 12],
  ['zona' => 'Poniente', 'total' => 10],
];

$incidenciasTipo = [
  ['tipo' => 'Bache', 'total' => 40],
  ['tipo' => 'Alumbrado', 'total' => 30],
  ['tipo' => 'Basura', 'total' => 22],
  ['tipo' => 'Seguridad', 'total' => 20],
  ['tipo' => 'Agua', 'total' => 16],
];
?>
<section class="section container stats-section">
  <h1 class="page-title">Estadísticas</h1>

  <div class="stats-kpi-row">
    <div class="card kpi">
      <div class="kpi-value"><?= $stats['totales'] ?></div>
      <div class="kpi-label">TOTALES</div>
    </div>
    <div class="card kpi">
      <div class="kpi-value"><?= $stats['pendientes'] ?></div>
      <div class="kpi-label">PENDIENTES</div>
    </div>
    <div class="card kpi">
      <div class="kpi-value"><?= $stats['proceso'] ?></div>
      <div class="kpi-label">EN PROCESO</div>
    </div>
    <div class="card kpi">
      <div class="kpi-value"><?= $stats['resueltos'] ?></div>
      <div class="kpi-label">RESUELTOS</div>
    </div>
  </div>

  <div class="stats-grid">
    <div class="card stats-block">
      <h2 class="stats-block-title">Incidencias por Zona</h2>
      <div class="mini-table-wrapper">
        <table class="mini-table">
          <thead><tr><th>Zona</th><th>Total</th></tr></thead>
          <tbody>
          <?php foreach ($incidenciasZona as $row): ?>
            <tr><td><?= htmlspecialchars($row['zona']) ?></td><td><?= $row['total'] ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card stats-block">
      <h2 class="stats-block-title">Incidencias por Tipo</h2>
      <div class="mini-table-wrapper">
        <table class="mini-table">
          <thead><tr><th>Tipo</th><th>Total</th></tr></thead>
          <tbody>
          <?php foreach ($incidenciasTipo as $row): ?>
            <tr><td><?= htmlspecialchars($row['tipo']) ?></td><td><?= $row['total'] ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card stats-block">
      <h2 class="stats-block-title">Notas</h2>
      <p class="stats-note">Datos de ejemplo. Se conectarán a la base de datos con consultas agregadas.</p>
    </div>
  </div>
</section>
<?php
render_footer();