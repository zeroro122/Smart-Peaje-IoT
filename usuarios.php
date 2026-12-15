<?php
session_start();
require_once "conexion.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$mensaje = "";

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        http_response_code(403);
        exit("Solicitud no valida");
    }

    $accion = $_POST["accion"] ?? "";

    try {

        if ($accion === "registrar") {

            $nombre = trim($_POST["nombre"] ?? "");
            $apellido = trim($_POST["apellido"] ?? "");
            $uid = strtoupper(trim($_POST["uid"] ?? ""));
            $autorizado = isset($_POST["autorizado"]) ? 1 : 0;

            if (
                $nombre === "" ||
                $apellido === "" ||
                !preg_match('/^(?:[0-9A-F]{8}|[0-9A-F]{14}|[0-9A-F]{20})$/', $uid)
            ) {
                throw new Exception("Complete correctamente los datos.");
            }

            $consulta = $conexion->prepare(
                "SELECT id FROM usuarios WHERE uid = ?"
            );

            $consulta->bind_param("s", $uid);
            $consulta->execute();

            if ($consulta->get_result()->num_rows > 0) {
                throw new Exception("Esta tarjeta ya esta registrada.");
            }

            $stmt = $conexion->prepare(
                "INSERT INTO usuarios
                (nombre, apellido, uid, autorizado)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssi",
                $nombre,
                $apellido,
                $uid,
                $autorizado
            );

            $stmt->execute();

            $_SESSION["mensaje"] = "Usuario registrado correctamente.";
        }

        if ($accion === "cambiar") {

            $id = (int)($_POST["id"] ?? 0);

            $stmt = $conexion->prepare(
                "UPDATE usuarios
                SET autorizado = 1 - autorizado
                WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            $_SESSION["mensaje"] = "Permiso actualizado correctamente.";
        }

    } catch (Exception $error) {

        $_SESSION["mensaje"] =
            $error instanceof mysqli_sql_exception
            ? "No se pudo completar la operacion en la base de datos."
            : $error->getMessage();
    }

    header("Location: usuarios.php");
    exit;
}

$mensaje = $_SESSION["mensaje"] ?? "";
unset($_SESSION["mensaje"]);

$usuarios = $conexion->query(
    "SELECT id, nombre, apellido, uid, autorizado
     FROM usuarios ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Usuarios - Smart Peaje IoT</title>
    <link rel="stylesheet" href="estilos.css?v=2">
</head>

<body>

<header>
    <h1>SMART PEAJE IoT</h1>
    <p>Sistema inteligente de control vehicular RFID</p>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="usuarios.php" class="activo">Usuarios</a>
    <a href="historial.php">Historial</a>
</nav>

<main class="contenedor">

    <h2>Gestion de usuarios</h2>
    <p>Administracion de tarjetas RFID y permisos de acceso.</p>

    <?php if ($mensaje !== ""): ?>
        <div class="mensaje">
            <?= e($mensaje) ?>
        </div>
    <?php endif; ?>

    <section class="panel">

        <h2>Registrar nuevo usuario</h2>

        <form method="POST" class="formulario">

            <input type="hidden" name="accion" value="registrar">

            <input type="hidden" name="csrf"
                   value="<?= e($_SESSION["csrf"]) ?>">

            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Apellido</label>
            <input type="text" name="apellido" required>

            <label>UID de la tarjeta RFID</label>
            <input type="text" name="uid"
                   placeholder="Ejemplo: 2471F006"
                   maxlength="20" required>

            <label class="check">
                <input type="checkbox" name="autorizado" checked>
                Autorizar acceso
            </label>

            <button type="submit" class="btn btn-azul">
                Registrar usuario
            </button>

        </form>

    </section>

    <section class="panel">

        <h2>Usuarios registrados</h2>

        <div class="tabla-responsive">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>UID RFID</th>
                        <th>Estado</th>
                        <th>Accion</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($u = $usuarios->fetch_assoc()): ?>

                    <tr>

                        <td><?= e($u["id"]) ?></td>

                        <td>
                            <?= e($u["nombre"] . " " . $u["apellido"]) ?>
                        </td>

                        <td><?= e($u["uid"]) ?></td>

                        <td>

                            <?php if ($u["autorizado"] == 1): ?>

                                <span class="estado permitido">
                                    AUTORIZADO
                                </span>

                            <?php else: ?>

                                <span class="estado denegado">
                                    NO AUTORIZADO
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden" name="accion"
                                       value="cambiar">

                                <input type="hidden" name="id"
                                       value="<?= e($u["id"]) ?>">

                                <input type="hidden" name="csrf"
                                       value="<?= e($_SESSION["csrf"]) ?>">

                                <?php if ($u["autorizado"] == 1): ?>

                                    <button class="btn btn-rojo">
                                        Desautorizar
                                    </button>

                                <?php else: ?>

                                    <button class="btn btn-verde">
                                        Autorizar
                                    </button>

                                <?php endif; ?>

                            </form>

                        </td>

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

</body>
</html>