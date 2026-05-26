<?php

function e(string $valor): string {
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function redireccionar(string $ruta): void {
    header('Location: ' . $ruta);
    exit;
}

function promedio(array $notas): float {
    if (count($notas) === 0) return 0;
    return array_sum($notas) / count($notas);
}

function validar_numero($valor): bool {
    return is_numeric($valor);
}