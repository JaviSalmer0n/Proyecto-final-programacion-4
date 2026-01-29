<?php
declare(strict_types=1);

/*
  Configuración general del sitio y base de datos.
  Ajusta DB_USER / DB_PASS según tu entorno local.
  ENC_KEY se toma de la variable de entorno SIRECOS_ENC_KEY si existe,
  si no, usa el valor de ejemplo (cámbialo por una clave segura).
*/

const SITE_NAME = 'Sentry';

const DB_HOST = '127.0.0.1';
const DB_NAME = 'SIRECOS_DB';
const DB_USER = 'root';
const DB_PASS = ''; // pon tu contraseña si aplica

const DB_DSN = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

const PDO_OPTIONS = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

// ENC_KEY no puede definirse con const si usamos getenv(); usamos define().
define('ENC_KEY', getenv('SIRECOS_ENC_KEY') ?: 'CAMBIAR_POR_TU_LLAVE_SECRETA_32_CHARS');