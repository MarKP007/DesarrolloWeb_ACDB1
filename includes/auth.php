<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requiereLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

function usuarioLogueado(): bool
{
    return !empty($_SESSION['usuario_id']);
}

function redirigirSiLogueado(string $destino = 'perfil.php'): void
{
    if (usuarioLogueado()) {
        header("Location: $destino");
        exit;
    }
}
