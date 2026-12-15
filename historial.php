<?php

require_once "conexion.php";

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

$historial = $conexion->query(
    "SELECT
        a.uid,
        a.estado,
        a.fecha_hora,
        u.nombre,
        u.apellido
     FROM accesos a
     LEFT JOIN usuarios u
        ON a.usuario_id = u.id
     ORDER BY a.fecha_hora DESC"
);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Historial - Smart Peaje IoT</title>

    <link rel="stylesheet" href="estilos.css?v=2">

</head>

<body>

<header>
    <h1>SMART PEAJE IoT</h1>
    <p>Sistema inteligente de control vehicular RFID</p>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="usuarios.php">Usuarios</a>
    <a href="historial.php" class="activo">Historial</a>
</nav>

<main class="contenedor">

    <h2>Historial de accesos</h2>

    <p>Registro de los intentos de acceso vehicular.</p>

    <section class="panel">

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

                <?php while ($fila = $historial->fetch_assoc()): ?>

                    <tr>

                        <td>

                            <?php

                            echo e(
                                $fila["nombre"]
                                ? $fila["nombre"] . " " . $fila["apellido"]
                                : "Desconocido"
                            );

                            ?>

                        </td>

                        <td><?= e($fila["uid"]) ?></td>

                        <td>

                            <span class="estado <?= $fila["estado"] === "PERMITIDO" ? "permitido" : "denegado" ?>">

                                <?= e($fila["estado"]) ?>

                            </span>

                        </td>

                        <td><?= e($fila["fecha_hora"]) ?></td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer>
    Smart Peaje IoT | Proyecto de Telecomunicaciones e Informatica
</footer>

<script src="script.js"></script>

</body>
</html>