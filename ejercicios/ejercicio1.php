<?php
require '../includes/header.php';
require '../app/funciones.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $edad   = trim($_POST['edad'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');

    if ($nombre && $edad && $ciudad) {
        $mensaje = "¡QUE mas pues $nombre! veo que tu edad es: $edad años chambeas y vivis en $ciudad.";
    } else {
        $mensaje = 'Por favor completa todos los campos.';
    }
}
?>

<h1>Ejercicio 1 — Datos personales</h1>

<?php if ($mensaje): ?>
    <p class="ok"><?php echo e($mensaje); ?></p>
<?php endif; ?>

<form method="post">
    <label>Nombre y apellidos</label>
    <input type="text" name="nombre" placeholder="Tu nombre">

    <label>Edad</label>
    <input type="number" name="edad" placeholder="Tu edad">

    <label>Ciudad donde vives y chambeas</label>
    <input type="text" name="ciudad" placeholder="city">

    <button type="submit">Revisemos</button>
</form>

<?php require '../includes/footer.php'; ?>