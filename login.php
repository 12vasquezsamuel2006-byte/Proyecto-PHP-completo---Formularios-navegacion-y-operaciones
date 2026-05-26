<?php
require 'includes/header.php';
require 'app/funciones.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');

    // Usuario fijo para practicar
    if ($usuario === 'patron' && $clave === '112233') {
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
    <label>Nombre de Usuario</label>
    <input type="text" name="usuario" placeholder="ingresar N.D.U">

    <label>Su Contraseña</label>
    <input type="password" name="clave" placeholder="••••">

    <button type="submit">Entrar</button>
</form>

<?php require 'includes/footer.php'; ?>