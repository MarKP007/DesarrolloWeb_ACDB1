<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/config/db.php';

requiereLogin();

$mensaje = '';
$tipo = 'error';

$stmt = $pdo->prepare('SELECT id, cedula, nombre, correo, fecha_registro FROM usuarios WHERE id = ?');
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header('Location: logout.php');
    exit;
}

$nombre = $usuario['nombre'];
$correo = $usuario['correo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');

    if (camposVacios([$nombre, $correo])) {
        $mensaje = 'Nombre y correo son obligatorios.';
    } elseif (!validarCorreo($correo)) {
        $mensaje = 'El formato del correo no es válido.';
    } else {
        $check = $pdo->prepare('SELECT id FROM usuarios WHERE correo = ? AND id != ?');
        $check->execute([$correo, $_SESSION['usuario_id']]);

        if ($check->fetch()) {
            $mensaje = 'Ese correo ya está en uso por otro usuario.';
        } else {
            $update = $pdo->prepare('UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?');
            $update->execute([$nombre, $correo, $_SESSION['usuario_id']]);

            $_SESSION['nombre'] = $nombre;
            $_SESSION['correo'] = $correo;

            $usuario['nombre'] = $nombre;
            $usuario['correo'] = $correo;

            $mensaje = 'Datos actualizados correctamente.';
            $tipo = 'exito';
        }
    }
}

$titulo = 'Mi perfil';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Mi perfil</h2>
    <p class="welcome">Bienvenido, <strong><?= escapar($_SESSION['nombre']) ?></strong></p>

    <?= mostrarMensaje($mensaje, $tipo) ?>

    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Cédula</span>
            <span class="info-value"><?= escapar($usuario['cedula']) ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Fecha de registro</span>
            <span class="info-value"><?= escapar(date('d/m/Y H:i', strtotime($usuario['fecha_registro']))) ?></span>
        </div>
    </div>

    <h3>Actualizar datos</h3>
    <form method="post" action="perfil.php" class="form">
        <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="<?= escapar($correo) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>

    <div class="actions">
        <a href="cambiar_password.php" class="btn btn-secondary">Cambiar contraseña</a>
        <a href="logout.php" class="btn btn-outline">Cerrar sesión</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
