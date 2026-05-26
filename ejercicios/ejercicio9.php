<?php
require '../includes/header.php';
require '../app/funciones.php';

$errores = [];
$exito   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] === UPLOAD_ERR_NO_FILE) {
        $errores[] = 'Debes seleccionar una imagen.';
    } else {
        $archivo = $_FILES['imagen'];

        // Verificar errores de subida
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $errores[] = 'Error al subir el archivo.';
        }

        // Verificar tamaño máximo 2MB
        if ($archivo['size'] > 2 * 1024 * 1024) {
            $errores[] = 'La imagen no puede superar 2 MB.';
        }

        // Verificar tipo real del archivo
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $tipoReal = $finfo->file($archivo['tmp_name']);
        $permitidos = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
        ];

        if (!array_key_exists($tipoReal, $permitidos)) {
            $errores[] = 'Solo se permiten imágenes JPG, PNG o GIF.';
        }

        // Si no hay errores, mover el archivo
        if (empty($errores)) {
            $extension   = $permitidos[$tipoReal];
            $nombreSeguro = bin2hex(random_bytes(8)) . '.' . $extension;
            $destino     = __DIR__ . '/../uploads/' . $nombreSeguro;

            if (move_uploaded_file($archivo['tmp_name'], $destino)) {
                $exito = $nombreSeguro;
            } else {
                $errores[] = 'No se pudo guardar la imagen.';
            }
        }
    }
}
?>

<h1>Ejercicio 9 — Subida de imagen</h1>

<?php if ($exito): ?>
    <p class="ok">¡Imagen subida correctamente!</p>
    <img src="../uploads/<?php echo e($exito); ?>" 
         style="max-width:400px; margin-top:10px; border:2px solid #ccc;">
<?php endif; ?>

<?php foreach ($errores as $err): ?>
    <p class="error"><?php echo e($err); ?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <label>Selecciona una imagen (JPG, PNG o GIF — máx. 2MB)</label>
    <input type="file" name="imagen" accept="image/*">

    <button type="submit">Subir imagen</button>
</form>

<?php require '../includes/footer.php'; ?>