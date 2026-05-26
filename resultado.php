<<?php
require 'includes/header.php';
require 'app/funciones.php';
?>

<h1>Resultado</h1>

<?php if (isset($_SESSION['mensaje'])): ?>
    <p class="ok"><?php echo e($_SESSION['mensaje']); ?></p>
    <?php unset($_SESSION['mensaje']); ?>
<?php else: ?>
    <p>No hay resultados para mostrar.</p>
<?php endif; ?>

<a href="inscripcion.php">Registrar otra inscripción</a>

<?php require 'includes/footer.php'; ?>