<?php
require 'includes/header.php';
require 'app/funciones.php';

if (!isset($_SESSION['usuario_id'])) {
    redireccionar('login.php');
}
?>

<h1>gestiones de solo administradores</h1>

<p>Welcome, <?php echo e($_SESSION['usuario_nombre']); ?> 🐺</p>

<p>Solo los usuarios autenticados pueden ver esta página.</p>

<a href="logout.php">Cerrar sesión</a>

<?php require 'includes/footer.php'; ?>