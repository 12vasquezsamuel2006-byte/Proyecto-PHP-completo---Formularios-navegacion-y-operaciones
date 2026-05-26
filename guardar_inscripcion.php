<?php
session_start();
require 'app/conexion.php';
require 'app/funciones.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redireccionar('inscripcion.php');
}

$nombre   = trim($_POST['nombre'] ?? '');
$correo   = trim($_POST['correo'] ?? '');
$programa = $_POST['programa'] ?? '';
$jornada  = $_POST['jornada'] ?? '';
$nota1    = $_POST['nota1'] ?? '';
$nota2    = $_POST['nota2'] ?? '';
$nota3    = $_POST['nota3'] ?? '';

$programasPermitidos = [
    'Tegnologo en como preguntarle a chatGPT la hora',
    'Como pedir un favor SIN tener que hacer algo a cambio',
    'Aprender a programar en cuaderno'
];
$jornadasPermitidas = ['mañana', 'tarde', 'noche'];

if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
if (!in_array($programa, $programasPermitidos, true)) $errores[] = 'Selecciona un programa válido.';
if (!in_array($jornada, $jornadasPermitidas, true)) $errores[] = 'Selecciona una jornada válida.';

foreach ([$nota1, $nota2, $nota3] as $nota) {
    if (!is_numeric($nota) || $nota < 0 || $nota > 5) {
        $errores[] = 'Las notas deben ser números entre 0 y 5.';
        break;
    }
}

if (!empty($errores)) {
    $_SESSION['errores'] = $errores;
    redireccionar('inscripcion.php');
}

$prom   = promedio([(float)$nota1, (float)$nota2, (float)$nota3]);
$estado = $prom >= 3.0 ? 'Aprobado' : 'No aprobado';

// Guardar en base de datos
$stmt = $pdo->prepare(
    'INSERT INTO inscripciones (nombre, correo, programa, jornada, promedio)
     VALUES (:nombre, :correo, :programa, :jornada, :promedio)'
);

$stmt->execute([
    ':nombre'   => $nombre,
    ':correo'   => $correo,
    ':programa' => $programa,
    ':jornada'  => $jornada,
    ':promedio' => round($prom, 2),
]);

$_SESSION['mensaje'] = "Inscripción guardada. Promedio: " . round($prom, 2) . " — $estado";
redireccionar('resultado.php');