<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "smart_peaje";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli(
        $servidor,
        $usuario,
        $contrasena,
        $base_datos
    );

    $conexion->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Error de conexion con la base de datos.");
}