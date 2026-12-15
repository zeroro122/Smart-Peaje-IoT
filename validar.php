<?php

header("Content-Type: application/json; charset=utf-8");

require_once "conexion.php";

$uid = strtoupper(trim($_POST["uid"] ?? ""));

if (!preg_match('/^(?:[0-9A-F]{8}|[0-9A-F]{14}|[0-9A-F]{20})$/', $uid)) {
    http_response_code(400);
    echo json_encode([
        "estado" => "ERROR",
        "mensaje" => "UID ausente o invalido"
    ]);
    exit;
}

try {
    // Buscar la tarjeta RFID
    $consulta = $conexion->prepare(
        "SELECT id, nombre, apellido, autorizado
         FROM usuarios WHERE uid = ?"
    );

    $consulta->bind_param("s", $uid);
    $consulta->execute();

    $resultado = $consulta->get_result();
    $usuario = $resultado->fetch_assoc();

    $usuario_id = null;
    $nombre = "Desconocido";
    $estado = "DENEGADO";

    if ($usuario) {
        $usuario_id = $usuario["id"];
        $nombre = $usuario["nombre"] . " " . $usuario["apellido"];

        if ((int)$usuario["autorizado"] === 1) {
            $estado = "PERMITIDO";
        }
    }

    // Registrar el intento de acceso
    $registro = $conexion->prepare(
        "INSERT INTO accesos (usuario_id, uid, estado)
         VALUES (?, ?, ?)"
    );

    $registro->bind_param(
        "iss",
        $usuario_id,
        $uid,
        $estado
    );

    $registro->execute();

    // Enviar respuesta al ESP32
    echo json_encode([
        "uid" => $uid,
        "nombre" => $nombre,
        "estado" => $estado
    ]);

} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    echo json_encode([
        "estado" => "ERROR",
        "mensaje" => "Error interno del servidor"
    ]);
}