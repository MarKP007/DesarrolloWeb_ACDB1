<?php

function validarCorreo(string $correo): bool
{
    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
}

function camposVacios(array $campos): bool
{
    foreach ($campos as $valor) {
        if (trim((string) $valor) === '') {
            return true;
        }
    }
    return false;
}

function escapar(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function mostrarMensaje(?string $mensaje, string $tipo = 'exito'): string
{
    if ($mensaje === null || $mensaje === '') {
        return '';
    }

    $clase = $tipo === 'error' ? 'alert-error' : 'alert-success';
    return '<div class="alert ' . $clase . '">' . escapar($mensaje) . '</div>';
}
