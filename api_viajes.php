<?php
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    header("Content-Type: application/json");
    echo json_encode(['error' => "PHP Error: $errstr en línea $errline"]);
    exit;
});

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'config.php';

$tablaCheck = mysqli_query($conn, "SHOW TABLES LIKE 'viajes'");
if (!$tablaCheck || mysqli_num_rows($tablaCheck) === 0) {
    echo json_encode(['error' => 'La tabla "viajes" no existe. Ejecuta viajes.sql en phpMyAdmin.']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

switch ($method) {

    case 'GET':
        if (isset($_GET['id'])) {
            $id     = mysqli_real_escape_string($conn, $_GET['id']);
            $result = mysqli_query($conn, "SELECT * FROM viajes WHERE id = $id");
            if (!$result) { echo json_encode(['error' => mysqli_error($conn)]); break; }
            $data = mysqli_fetch_assoc($result);
            echo json_encode($data ?: (object)[]);
        } else {
            $query  = "SELECT v.*, c.name AS cliente_nombre
                       FROM viajes v
                       LEFT JOIN clientes c ON v.client_id = c.id
                       ORDER BY v.id";
            $result = mysqli_query($conn, $query);
            if (!$result) { echo json_encode(['error' => mysqli_error($conn)]); break; }
            $data = [];
            while ($row = mysqli_fetch_assoc($result)) { $data[] = $row; }
            echo json_encode($data);
        }
        break;

    case 'POST':
        $id         = mysqli_real_escape_string($conn, $input['id']         ?? '');
        $client_id  = mysqli_real_escape_string($conn, $input['cliente_id'] ?? '');
        $destination= mysqli_real_escape_string($conn, $input['destino']    ?? '');
        $date       = mysqli_real_escape_string($conn, $input['fecha']      ?? '');
        $price      = mysqli_real_escape_string($conn, $input['precio']     ?? 0);
        $state      = mysqli_real_escape_string($conn, $input['estado']     ?? 'Pendiente');

        if (!$id || !$client_id || !$destination || !$date) {
            echo json_encode(['error' => 'Faltan campos obligatorios']); break;
        }
        $check = mysqli_query($conn, "SELECT id FROM viajes WHERE id = $id");
        if ($check && mysqli_num_rows($check) > 0) {
            echo json_encode(['error' => 'El ID de viaje ya existe']); break;
        }
        $query = "INSERT INTO viajes (id, client_id, destination, date, price, state)
                  VALUES ($id, $client_id, '$destination', '$date', $price, '$state')";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => 'Viaje agregado correctamente']);
        } else {
            echo json_encode(['error' => 'Error al agregar: ' . mysqli_error($conn)]);
        }
        break;

    case 'PUT':
        parse_str(file_get_contents("php://input"), $put_vars);
        $id          = mysqli_real_escape_string($conn, $_GET['id'] ?? $put_vars['id'] ?? '');
        $client_id   = mysqli_real_escape_string($conn, $put_vars['cliente_id']  ?? '');
        $destination = mysqli_real_escape_string($conn, $put_vars['destino']     ?? '');
        $date        = mysqli_real_escape_string($conn, $put_vars['fecha']       ?? '');
        $price       = mysqli_real_escape_string($conn, $put_vars['precio']      ?? 0);
        $state       = mysqli_real_escape_string($conn, $put_vars['estado']      ?? 'Pendiente');

        $query = "UPDATE viajes SET
                    client_id   = $client_id,
                    destination = '$destination',
                    date        = '$date',
                    price       = $price,
                    state       = '$state'
                  WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => 'Viaje actualizado correctamente']);
        } else {
            echo json_encode(['error' => 'Error al actualizar: ' . mysqli_error($conn)]);
        }
        break;

    case 'DELETE':
        $id = mysqli_real_escape_string($conn, $_GET['id'] ?? '');
        if (mysqli_query($conn, "DELETE FROM viajes WHERE id = $id")) {
            echo json_encode(['success' => 'Viaje eliminado correctamente']);
        } else {
            echo json_encode(['error' => 'Error al eliminar: ' . mysqli_error($conn)]);
        }
        break;

    default:
        echo json_encode(['error' => 'Método no permitido']);
        break;
}

mysqli_close($conn);
?>