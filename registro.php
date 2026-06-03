<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/config/db.php';

redirigirSiLogueado();

$mensaje = '';
$tipo = 'error';
$cedula = '';
$nombre = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = trim($_POST['cedula'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if (camposVacios([$cedula, $nombre, $correo, $password, $confirmar])) {
        $mensaje = 'Todos los campos son obligatorios.';
    } elseif (!validarCorreo($correo)) {
        $mensaje = 'El formato del correo no es válido.';
    } elseif (strlen($password) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $confirmar) {
        $mensaje = 'Las contraseñas no coinciden.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE correo = ? OR cedula = ?');
        $stmt->execute([$correo, $cedula]);
        $existente = $stmt->fetch();

        if ($existente) {
            $mensaje = 'El correo o la cédula ya están registrados.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare(
                'INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)'
            );
            $insert->execute([$cedula, $nombre, $correo, $hash]);

            header('Location: login.php?registro=ok');
            exit;
        }
    }
}

$titulo = 'Registro de usuario';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Crear cuenta</h2>
    <?= mostrarMensaje($mensaje, $tipo) ?>

    <form method="post" action="registro.php" class="form">
        <div class="form-group">
            <label for="cedula">Cédula</label>
            <input type="text" id="cedula" name="cedula" value="<?= escapar($cedula) ?>" required>
        </div>

        <div class="form-group">
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= escapar($nombre) ?>" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="<?= escapar($correo) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" minlength="6" required>
        </div>

        <div class="form-group">
            <label for="confirmar">Confirmar contraseña</label>
            <input type="password" id="confirmar" name="confirmar" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary">Registrarse</button>
    </form>

    <p class="form-link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
