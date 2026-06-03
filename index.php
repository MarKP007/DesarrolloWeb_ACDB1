<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

if (usuarioLogueado()) {
    header('Location: perfil.php');
} else {
    header('Location: login.php');
}
exit;
