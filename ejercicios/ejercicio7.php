<?php
require '../includes/header.php';
require '../app/funciones.php';
require '../app/conexion.php';

$errores = [];
$exito   = '';
$nombre = $correo = $mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if ($nombre === '')
        $errores[] = 'El nombre es obligatorio.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL))
        $errores[] = 'El correo no es válido.';
    if ($mensaje === '')
        $errores[] = 'El mensaje no puede estar vacío.';

    if (empty($errores)) {
        $stmt = $pdo->prepare(
            'INSERT INTO contactos (nombre, correo, mensaje)
             VALUES (:nombre, :correo, :mensaje)'
        );
        $stmt->execute([
            ':nombre'  => $nombre,
            ':correo'  => $correo,
            ':mensaje' => $mensaje,
        ]);
        $exito = '¡Estamos Revisando el mensaje que envio lo hizo de manera exitosa, Feliz Dia!';
        $nombre = $correo = $mensaje = '';
    }
}
?>

<h1>Ejercicio 7 Formulario de contacto</h1>

<?php if ($exito): ?>
    <p class="ok"><?php echo e($exito); ?></p>
<?php endif; ?>

<?php foreach ($errores as $err): ?>
    <p class="error"><?php echo e($err); ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Ingresar Nombre completo</label>
    <input type="text" name="nombre" 
    value="<?php echo e($nombre); ?>" placeholder="Name">

    <label>Gmail , Correo</label>
    <input type="email" name="correo" 
    value="<?php echo e($correo); ?>" placeholder= "Gmail oh lo que sea que uses de correo... ">

    <label>Mensaje</label>
    <textarea name="mensaje" rows="5" 
    placeholder="Escribe Algo que nos haga filosofar"><?php echo e($mensaje); ?></textarea>

    <button type="submit">Enviemos a ver</button>
</form>

<?php require '../includes/footer.php'; ?>