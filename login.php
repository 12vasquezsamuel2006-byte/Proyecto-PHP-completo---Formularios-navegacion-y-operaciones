<?php
require 'includes/header.php';
require 'app/funciones.php';

$error = '';

// Hash fijo de la contraseña '112233'
define('PASS_HASH', '$2y$10$EjBZhvraYP50QsTLCRf7/0kayFCehhNb4YwU/gYicocqpSlCs9y2C');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');

    if ($usuario === 'patron' && password_verify($clave, PASS_HASH)) {
        $_SESSION['usuario_id'] = 1;
        $_SESSION['usuario_nombre'] = 'Administrador';
        redireccionar('panel.php');
    } else {
        $error = 'Usted no tiene usuario ni contraseña.';
    }
}
?>

<h1>Iniciar sesión</h1>

<?php if ($error): ?>
    <p class="error"><?php echo e($error); ?></p>
<?php endif; ?>

<form method="post">
    <label>Nombre del Usuario</label>
    <input type="text" name="usuario" placeholder="ingresar N.D.U">

    <label>Su Contraseña</label>
    <input type="password" name="clave" placeholder="••••">

    <button type="submit">Entrar</button>
</form>

<?php require 'includes/footer.php'; ?>