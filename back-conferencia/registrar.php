<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$allowedOrigins = ['https://conferencia.devgala.com', 'http://conferencia.devgala.com'];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: {$origin}");
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, false, 'Metodo no permitido.');
}

$payload = json_decode(file_get_contents('php://input'), true);

if (!is_array($payload)) {
    jsonResponse(400, false, 'Los datos enviados no son validos.');
}

$nombre = trim((string) ($payload['nombre'] ?? ''));
$correo = trim((string) ($payload['correo'] ?? ''));
$mensaje = trim((string) ($payload['mensaje'] ?? ''));
$errors = [];

if ($nombre === '' || mb_strlen($nombre) < 3 || mb_strlen($nombre) > 100) {
    $errors['nombre'] = 'El nombre debe tener entre 3 y 100 caracteres.';
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 120) {
    $errors['correo'] = 'Ingresa un correo electronico valido.';
}

if ($mensaje === '' || mb_strlen($mensaje) < 10 || mb_strlen($mensaje) > 500) {
    $errors['mensaje'] = 'El mensaje debe tener entre 10 y 500 caracteres.';
}

if ($errors !== []) {
    jsonResponse(422, false, 'Revisa los campos del formulario.', ['errors' => $errors]);
}

try {
    $connection = getConnection();
    $statement = $connection->prepare(
        'INSERT INTO asistentes (nombre, correo, mensaje, fecha)
         VALUES (:nombre, :correo, :mensaje, NOW())'
    );

    $statement->execute([
        ':nombre' => $nombre,
        ':correo' => $correo,
        ':mensaje' => $mensaje,
    ]);

    jsonResponse(201, true, 'Registro guardado correctamente.', [
        'id' => (int) $connection->lastInsertId(),
    ]);
} catch (PDOException) {
    jsonResponse(500, false, 'No se pudo guardar el registro.');
}

function jsonResponse(int $status, bool $success, string $message, array $extra = []): void
{
    http_response_code($status);
    echo json_encode(
        ['success' => $success, 'message' => $message] + $extra,
        JSON_UNESCAPED_UNICODE
    );
    exit;
}
