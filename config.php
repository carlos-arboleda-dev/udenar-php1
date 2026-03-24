<?php
// ── Configuración para Docker ──────────────────────────
// El host ya no es 'localhost' sino el nombre del
// contenedor MySQL definido en docker-compose.yml
$host     = 'db';        // nombre del servicio en docker-compose
$user     = 'nuevo';
$password = 'nuevo123';
$database = 'viajes';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die(json_encode(['error' => 'Error de conexión: ' . mysqli_connect_error()]));
}

mysqli_set_charset($conn, "utf8");
?>