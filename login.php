<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/config/db.php';

redirigirSiLogueado();

$mensaje = '';
$tipo = 'error';
$correo = '';

if (isset($_GET['registro']) && $_GET['registro'] === 'ok') {
    $mensaje = 'Registro exitoso. Ahora puedes iniciar sesión.';
    $tipo = 'exito';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (camposVacios([$correo, $password])) {
        $mensaje = 'Correo y contraseña son obligatorios.';
    } elseif (!validarCorreo($correo)) {
        $mensaje = 'El formato del correo no es válido.';
    } else {
        $stmt = $pdo->prepare('SELECT id, nombre, correo, password FROM usuarios WHERE correo = ?');
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['correo'] = $usuario['correo'];

            header('Location: perfil.php');
            exit;
        }

        $mensaje = 'Correo o contraseña incorrectos.';
    }
}

$titulo = 'Iniciar sesión';
require_once __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Iniciar sesión</h2>
    <?= mostrarMensaje($mensaje, $tipo) ?>

    <form method="post" action="login.php" class="form">
        <div class="form-group">
            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="<?= escapar($correo) ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>

    <p class="form-link">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
