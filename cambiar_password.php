<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/config/db.php';

requiereLogin();

$mensaje = '';
$tipo = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = $_POST['password_actual'] ?? '';
    $nueva = $_POST['password_nueva'] ?? '';
    $confirmar = $_POST['password_confirmar'] ?? '';

    if (camposVacios([$actual, $nueva, $confirmar])) {
        $mensaje = 'Todos los campos son obligatorios.';
    } elseif (strlen($nueva) < 6) {
        $mensaje = 'La nueva contraseña debe tener al menos 6 caracteres.';
    } elseif ($nueva !== $confirmar) {
        $mensaje = 'La nueva contraseña y su confirmación no coinciden.';
    } else {
        $stmt = $pdo->prepare('SELECT password FROM usuarios WHERE id = ?');
        $stmt->execute([$_SESSION['usuario_id']]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($actual, $usuario['password'])) {
            $mensaje = 'La contraseña actual es incorrecta.';
        } else {
            $hash = password_hash($nueva, PASSWORD_DEFAULT);

            $update = $pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ?');
            $update->execute([$hash, $_SESSION['usuario_id']]);

            $mensaje = 'Contraseña actualizada correctamente.';
            $tipo = 'exito';
        }
    }
}

$titulo = 'Cambiar contraseña';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Cambiar contraseña</h2>
    <?= mostrarMensaje($mensaje, $tipo) ?>

    <form method="post" action="cambiar_password.php" class="form">
        <div class="form-group">
            <label for="password_actual">Contraseña actual</label>
            <input type="password" id="password_actual" name="password_actual" required>
        </div>

        <div class="form-group">
            <label for="password_nueva">Nueva contraseña</label>
            <input type="password" id="password_nueva" name="password_nueva" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="password_confirmar">Confirmar nueva contraseña</label>
            <input type="password" id="password_confirmar" name="password_confirmar" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
    </form>

    <p class="form-link"><a href="perfil.php">← Volver al perfil</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
