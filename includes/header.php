<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema PHP</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; }
        nav a { margin-right: 12px; text-decoration: none; color: #0066cc; }
        .error { color: #b00020; }
        .ok { background: #e7ffe7; padding: 10px; border: 1px solid #88cc88; }
        input, select { display: block; margin-bottom: 10px; padding: 6px; width: 100%; }
        button { padding: 8px 14px; background: #0066cc; color: white; border: none; cursor: pointer; }
    /* Responsive */
@media (max-width: 600px) {
    body { margin: 15px; }
    nav a { display: block; margin-bottom: 8px; }
    table { font-size: 13px; }
    input, select, textarea, button {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>
</head>
<body>
<nav>
    <a href="index.php">Inicio</a>
    <a href="inscripcion.php">Inscripción</a>
    <a href="calculadora.php">Calculadora</a>
    <a href="login.php">Login</a>
</nav>
<hr>