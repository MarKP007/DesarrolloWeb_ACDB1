<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($titulo ?? 'Sistema de Autenticación') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1>Sistema de Autenticación</h1>
            <nav>
                <?php if (usuarioLogueado()): ?>
                    <a href="perfil.php">Mi perfil</a>
                    <a href="cambiar_password.php">Cambiar contraseña</a>
                    <a href="logout.php">Cerrar sesión</a>
                <?php else: ?>
                    <a href="login.php">Iniciar sesión</a>
                    <a href="registro.php">Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
