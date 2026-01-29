<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function start_session_if_needed(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function render_header(string $title = 'Inicio'): void {
    start_session_if_needed();
    echo '<!DOCTYPE html>';
    echo '<html lang="es">';
    echo '<head>';
    echo '  <meta charset="utf-8">';
    echo '  <meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '  <title>' . htmlspecialchars($title) . ' - ' . SITE_NAME . '</title>';
    echo '  <link rel="stylesheet" href="Estilos/main.css">';
    echo '</head>';
    echo '<body>';
    echo '  <header class="navbar">';
    echo '    <div class="container nav-content">';
    echo '      <a class="brand" href="index.php">';
    echo '        <img src="imagenes/sentry.png" alt="Sentry" class="brand-logo">';
    echo '        <span class="brand-text">' . SITE_NAME . '</span>';
    echo '      </a>';
    echo '      <nav class="nav">';
    echo '        <a class="nav-link" href="index.php">Inicio</a>';
    echo '        <a class="nav-link" href="estadisticas.php">Estadísticas</a>';

    // Mostrar "Panel" solo si el usuario está autenticado
    if (!empty($_SESSION['user_id'])) {
        echo '        <a class="nav-link" href="panel.php">Panel</a>';
    }

    // "Nuevo Reporte" permanece eliminado del navbar según lo solicitado

    if (empty($_SESSION['user_id'])) {
        echo '        <a class="nav-link nav-pill" href="login.php">Ingresar</a>';
        echo '        <a class="nav-link nav-pill nav-pill-strong" href="registro.php">Registrarse</a>';
    } else {
        echo '        <form method="post" action="logout.php" class="logout-inline-form">';
        echo '          <button class="nav-link nav-pill nav-pill-strong" type="submit" name="logout">Salir</button>';
        echo '        </form>';
    }

    echo '      </nav>';
    echo '    </div>';
    echo '  </header>';
    echo '  <main class="main">';
}

function render_footer(): void {
    echo '  </main>';
    echo '  <footer class="footer">';
    echo '    <div class="container footer-inner">';
    echo '      <p>© 2025 Sentry Todos los derechos reservados</p>';
    echo '    </div>';
    echo '  </footer>';
    echo '</body>';
    echo '</html>';
}