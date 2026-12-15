<?php
require_once "conexion.php";

// Evitar almacenamiento de datos antiguos
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Estadisticas generales
$totalUsuarios = $conexion->query(
    "SELECT COUNT(*) AS total FROM usuarios"
)->fetch_assoc()["total"];

$totalAccesos = $conexion->query(
    "SELECT COUNT(*) AS total FROM accesos"
)->fetch_assoc()["total"];

$permitidos = $conexion->query(
    "SELECT COUNT(*) AS total FROM accesos
     WHERE estado = 'PERMITIDO'"
)->fetch_assoc()["total"];

$denegados = $conexion->query(
    "SELECT COUNT(*) AS total FROM accesos
     WHERE estado = 'DENEGADO'"
)->fetch_assoc()["total"];

// Ultimos accesos
$accesos = $conexion->query(
    "SELECT a.uid, a.estado, a.fecha_hora,
     u.nombre, u.apellido
     FROM accesos a
     LEFT JOIN usuarios u ON a.usuario_id = u.id
     ORDER BY a.id DESC LIMIT 10"
);

function escapar($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Smart Peaje IoT</title>

    <link rel="stylesheet" href="estilos.css?v=2">

</head>

<body>

<header>

    <h1>SMART PEAJE IoT</h1>

    <p>Sistema inteligente de control vehicular RFID</p>

</header>

<nav>

    <a href="index.php" class="activo">Inicio</a>

    <a href="usuarios.php">Usuarios</a>

    <a href="historial.php">Historial</a>

</nav>

<main class="contenedor">

    <h2>Panel de control</h2>

    <p class="subtitulo">
        Monitoreo de accesos vehiculares
    </p>

    <div style="
        display: flex;
        align-items: center;
        gap: 8px;
        color: #4ade80;
        margin: 15px 0;
        font-size: 14px;
    ">

        <span style="
            width: 10px;
            height: 10px;
            background: #22c55e;
            border-radius: 50%;
            box-shadow: 0 0 8px #22c55e;
        "></span>

        Servidor web activo | Monitoreo automático

    </div>

    <section class="estadisticas">

        <div class="tarjeta azul">

            <h3>Usuarios registrados</h3>

            <span><?= escapar($totalUsuarios) ?></span>

        </div>

        <div class="tarjeta morado">

            <h3>Total de accesos</h3>

            <span><?= escapar($totalAccesos) ?></span>

        </div>

        <div class="tarjeta verde">

            <h3>Accesos permitidos</h3>

            <span><?= escapar($permitidos) ?></span>

        </div>

        <div class="tarjeta rojo">

            <h3>Accesos denegados</h3>

            <span><?= escapar($denegados) ?></span>

        </div>

    </section>

    <section class="panel">

        <h2>Últimos accesos</h2>

        <p style="
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 15px;
        ">
            Registro de los últimos 10 intentos de acceso.
        </p>

        <div class="tabla-responsive">

            <table>

                <thead>

                    <tr>

                        <th>Usuario</th>

                        <th>UID RFID</th>

                        <th>Estado</th>

                        <th>Fecha y hora</th>

                    </tr>

                </thead>

                <tbody>

                <?php if ($accesos->num_rows === 0): ?>

                    <tr>

                        <td colspan="4"
                            style="text-align: center;">

                            Todavía no existen accesos registrados.

                        </td>

                    </tr>

                <?php endif; ?>

                <?php while ($fila = $accesos->fetch_assoc()): ?>

                    <tr>

                        <td>

                            <?= escapar(
                                $fila["nombre"]
                                ? $fila["nombre"] . " " . $fila["apellido"]
                                : "Desconocido"
                            ) ?>

                        </td>

                        <td>

                            <?= escapar($fila["uid"]) ?>

                        </td>

                        <td>

                            <span class="estado <?= escapar(strtolower($fila["estado"])) ?>">

                                <?= escapar($fila["estado"]) ?>

                            </span>

                        </td>

                        <td>

                            <?= escapar($fila["fecha_hora"]) ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer>

    <p>
        Smart Peaje IoT | Proyecto de Telecomunicaciones e Informática
    </p>

    <p>
        Universidad Nacional de Educación - La Cantuta
    </p>

    <p>2026</p>

</footer>

<script src="script.js"></script>

</body>

</html>