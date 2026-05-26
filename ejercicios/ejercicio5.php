<?php
require '../includes/header.php';
require '../app/funciones.php';
require '../app/conexion.php';

$id = $_GET['id'] ?? null;
$inscripcion = null;
$error = '';

if ($id === null) {
    $error = '⚠️ No se proporcionó ningún ID. <a href="../inscripcion.php">¿Deseas registrarte aquí?</a>';
} elseif (filter_var($id, FILTER_VALIDATE_INT) === false || (int)$id <= 0) {
    $error = 'El ID debe ser un número entero positivo.';
} else {
    $stmt = $pdo->prepare('SELECT * FROM inscripciones WHERE id = :id');
    $stmt->execute([':id' => (int)$id]);
    $inscripcion = $stmt->fetch();

    if (!$inscripcion) {
        $error = 'No se encontró ningún registro con el ID: ' . (int)$id . 
                 '. <a href="../inscripcion.php">¿Deseas registrarte?</a>';
    }
}
?>

<h1>Ejercicio 5 — Buscar registro por ID</h1>

<?php if ($error): ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<?php if ($inscripcion): ?>
    <div class="ok">
        <p>👤 <strong>Estudiante encontrado!</strong></p>
        <p>📋 Número de registro: <?php echo e((string)$inscripcion['id']); ?></p>
        <p>🙍 Nombre completo: <?php echo e($inscripcion['nombre']); ?></p>
        <p>📧 Correo: <?php echo e($inscripcion['correo']); ?></p>
        <p>📚 Programa inscrito: <?php echo e($inscripcion['programa']); ?></p>
        <p>🕐 Jornada: <?php echo e($inscripcion['jornada']); ?></p>
        <p>📊 Promedio final: <?php echo e((string)$inscripcion['promedio']); ?> 
            <?php echo (float)$inscripcion['promedio'] >= 3.0 ? '✅ Aprobado' : '❌ No aprobado'; ?>
        </p>
    </div>
<?php endif; ?>

<p>Prueba los enlaces:</p>
<ul>
    <li><a href="ejercicio5.php?id=1">Ver registro 1</a></li>
    <li><a href="ejercicio5.php?id=2">Ver registro 2</a></li>
    <li><a href="ejercicio5.php?id=99">ID que no existe (99)</a></li>
    <li><a href="ejercicio5.php?id=abc">ID inválido (abc)</a></li>
    <li><a href="ejercicio5.php">Sin ID</a></li>
</ul>

<?php require '../includes/footer.php'; ?>