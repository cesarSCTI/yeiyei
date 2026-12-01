<?php
// ========= ZONA HORARIA =========
// Todo el sistema trabaja en hora de México (fechas de pago, "hoy", reportes).
// DB.php alinea la sesión de MariaDB con esta misma zona.
date_default_timezone_set('America/Mexico_City');

// ========= SESIÓN PERSISTENTE =========
$sessionLifetime = 24 * 60 * 60;
$sessionCookie = [
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
];
ini_set('session.gc_maxlifetime', (string) $sessionLifetime);
ini_set('session.use_strict_mode', '1');
session_set_cookie_params($sessionCookie + ['lifetime' => $sessionLifetime]);

session_start();

require_once "config/config.php";
require_once "app/core/Router.php";

$route = $_GET['route'] ?? '';

if (!isset($_SESSION['user'])) {
    // ✅ Permitir cualquier ruta que empiece con "auth/"
    if (substr($route, 0, 5) !== 'auth/') {
        header("Location: " . BASE_URL . "index.php?route=auth/login");
        exit;
    }
}

// ========= RENDIMIENTO: LIBERAR LA SESIÓN =========
// PHP bloquea el archivo de sesión hasta que termina cada petición, así que las
// llamadas en paralelo del mismo usuario (resumen, listas, gráficas) se
// atendían una tras otra. El bloqueo se libera antes de despachar y
// $_SESSION sigue disponible para lectura.
if (substr($route, 0, 5) !== 'auth/') {
    // Renueva la cookie con actividad y evita emitir Set-Cookie en cada consulta.
    $now = time();
    if ($now - ($_SESSION['cookie_renewed_at'] ?? 0) >= 3600) {
        setcookie(session_name(), session_id(), $sessionCookie + ['expires' => $now + $sessionLifetime]);
        $_SESSION['cookie_renewed_at'] = $now;
    }

    session_write_close();
}

$router = new Router();
$router->dispatch();