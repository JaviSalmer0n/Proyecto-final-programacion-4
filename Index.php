<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/layout.php';
render_header('Inicio');


/*
$servidor = "localhost";
$username = "root@localhost";
$clave = "YES";
$db = "sirecos_db";


$conn = new mysqli($serrvidor, $usuario, $clave, $db);
if($conn->connect_error){
    die("error de conexion" . $conn->connect_error);
}*/

/*
  Datos para el showcase de características (estáticos por ahora).
*/
$features = [
  'registro' => [
    'titulo' => 'Registro de Reportes',
    'descripcion' => 'Captura incidencias con tipo, descripción y ubicación precisa para dar seguimiento rápido.',
    'detalle' => 'Permite registrar problemas como baches, alumbrado, basura o agua en solo segundos.',
    'imagen' => 'imagenes/registro.png'
  ],
  'seguimiento' => [
    'titulo' => 'Seguimiento',
    'descripcion' => 'Consulta el estado: pendiente, en proceso o resuelto, y recibe comentarios.',
    'detalle' => 'Mantén transparencia en cada paso del proceso y mejora la comunicación.',
    'imagen' => 'imagenes/seguimiento.png'
  ],
  'asignacion' => [
    'titulo' => 'Asignación de Empresas',
    'descripcion' => 'Los reportes se derivan a la empresa o área responsable de resolverlos.',
    'detalle' => 'Optimiza recursos y tiempos al direccionar la incidencia correctamente.',
    'imagen' => 'imagenes/asignacion.png'
  ],
  'estadisticas' => [
    'titulo' => 'Estadísticas',
    'descripcion' => 'Visualiza zonas críticas, tiempos de resolución y desempeño general.',
    'detalle' => 'Soporte para tomar decisiones basadas en datos agregados.',
    'imagen' => 'imagenes/estadistica.png'
  ],
];
?>
<section class="hero">
  <div class="container">
    <h1 class="hero-title">Sistema de Reportes Ciudadanos</h1>
    <p class="hero-subtitle">
      Registra incidencias en tu comunidad y permite a las autoridades darles seguimiento en tiempo real.
      Mejora la comunicación y la eficiencia del servicio público.
    </p>
    <div class="hero-cta">
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="panel.php" class="btn btn-light">Ir a mi Panel</a>
        <a href="nuevo_reporte.php" class="btn btn-primary">Reportar Incidencia</a>
      <?php else: ?>
        <!-- CTA visible solo para usuarios no autenticados -->
        <a href="registro.php" class="btn btn-primary">Crear cuenta para reportar</a>
        <a href="login.php" class="btn btn-light">Ingresar</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section container">
  <h2 class="section-title">Características Principales</h2>

  <div class="feature-showcase card" id="featureShowcase">
    <div class="feature-text">
      <h3 id="featureTitle" class="feature-title"><?= htmlspecialchars($features['registro']['titulo']) ?></h3>
      <p id="featureDesc" class="feature-desc"><?= htmlspecialchars($features['registro']['descripcion']) ?></p>
      <p id="featureDetail" class="feature-detail"><?= htmlspecialchars($features['registro']['detalle']) ?></p>
    </div>
    <div class="feature-media">
      <img id="featureImage" src="<?= htmlspecialchars($features['registro']['imagen']) ?>" alt="Registro" class="feature-img">
    </div>
  </div>

  <div class="feature-tabs">
    <?php foreach ($features as $key => $data): ?>
      <button
        class="feature-tab card"
        data-feature="<?= htmlspecialchars($key) ?>"
        aria-label="Ver <?= htmlspecialchars($data['titulo']) ?>"
      >
        <span class="feature-tab-title"><?= htmlspecialchars($data['titulo']) ?></span>
      </button>
    <?php endforeach; ?>
  </div>
</section>

<section class="section container">
  <h2 class="section-title">Resumen (Demo)</h2>
  <p class="section-subtitle">Datos de ejemplo. Se harán dinámicos con la base de datos.</p>
  <div class="grid grid-4 kpi-grid">
    <div class="card kpi"><div class="kpi-value">128</div><div class="kpi-label">REPORTES</div></div>
    <div class="card kpi"><div class="kpi-value">37</div><div class="kpi-label">PENDIENTES</div></div>
    <div class="card kpi"><div class="kpi-value">65</div><div class="kpi-label">EN PROCESO</div></div>
    <div class="card kpi"><div class="kpi-value">26</div><div class="kpi-label">RESUELTOS</div></div>
  </div>
</section>

<section class="section container">
  <div class="cta-banner">
    <h2>¿Listo para mejorar tu comunidad?</h2>
    <p>Empieza a reportar incidencias y contribuye a un entorno más seguro y eficiente.</p>
    <div class="cta-actions">
      <a href="registro.php" class="btn btn-light btn-large">Comenzar</a>
    </div>
  </div>
</section>
<?php
render_footer();
?>

<script>
(function(){
  const data = <?= json_encode($features, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
  const tabs = document.querySelectorAll('.feature-tab');
  const titleEl = document.getElementById('featureTitle');
  const descEl = document.getElementById('featureDesc');
  const detailEl = document.getElementById('featureDetail');
  const imgEl = document.getElementById('featureImage');
  const showcase = document.getElementById('featureShowcase');

  function activateTab(key){
    const f = data[key];
    if(!f) return;
    showcase.classList.add('fade-out');
    setTimeout(()=>{
      titleEl.textContent = f.titulo;
      descEl.textContent = f.descripcion;
      detailEl.textContent = f.detalle;
      imgEl.src = f.imagen;
      imgEl.alt = f.titulo;
      showcase.classList.remove('fade-out');
      showcase.classList.add('fade-in');
      setTimeout(()=> showcase.classList.remove('fade-in'), 300);
    }, 180);
  }

  tabs.forEach(btn=>{
    btn.addEventListener('click', ()=>{
      tabs.forEach(b=>b.classList.remove('active-tab'));
      btn.classList.add('active-tab');
      activateTab(btn.getAttribute('data-feature'));
    });
  });
  document.querySelector('.feature-tab[data-feature="registro"]')?.classList.add('active-tab');
})();
</script>