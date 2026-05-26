<?php
require '../includes/header.php';
require '../app/funciones.php';

$errores = [];
$exito   = '';
$documento = $correo = $programa = $jornada = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $documento = trim($_POST['documento'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $programa  = $_POST['programa'] ?? '';
    $jornada   = $_POST['jornada'] ?? '';

    $programasOk = ['Sistemas', 'Diseño', 'Administración'];
    $jornadasOk  = ['mañana', 'tarde', 'noche'];

    if ($documento === '' || !is_numeric($documento))
        $errores[] = 'El documento debe ser un número válido.';

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL))
        $errores[] = 'El correo no es válido.';

    if (!in_array($programa, $programasOk, true))
        $errores[] = 'Selecciona un programa válido.';

    if (!in_array($jornada, $jornadasOk, true))
        $errores[] = 'Selecciona una jornada válida.';

    if (empty($errores))
        $exito = "¡Matrícula registrada para $programa en jornada $jornada!";
}
?>

<h1>Ejercicio 3 Formulario de matrícula </h1>

<?php if ($exito): ?>
    <p class="ok"><?php echo e($exito); ?></p>
<?php endif; ?>

<?php foreach ($errores as $err): ?>
    <p class="error"><?php echo e($err); ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Número de documento</label>
    <input type="text" name="documento" value="<?php echo e($documento); ?>" placeholder="Ej: 1234567890">

    <label>Correo electrónico</label>
    <input type="email" name="correo" value="<?php echo e($correo); ?>" placeholder="correo@ejemplo.com">

    <label>Programa</label>
    <select name="programa">
        <option value="">Seleccione...</option>
        <option value="Sistemas" <?php echo $programa==='Tegnologo en como preguntarle a chatGPT la hora'?'selected':''; ?>>Tegnologo en como preguntarle a chatGPT la hora</option>
        <option value="Diseño" <?php echo $programa==='Como pedir un favor SIN tener que hacer algo a cambio'?'selected':''; ?>>Como pedir un favor SIN tener que hacer algo a cambio</option>
        <option value="Administración" <?php echo $programa==='Aprender a programar en cuaderno'?'selected':''; ?>>Aprender a programar en el cuaderno</option>
    </select>

    <label>Jornada</label>
    <select name="jornada">
        <option value="">Seleccione...</option>
        <option value="mañana" <?php echo $jornada==='mañana'?'selected':''; ?>>Mañana</option>
        <option value="tarde" <?php echo $jornada==='tarde'?'selected':''; ?>>Tarde</option>
        <option value="noche" <?php echo $jornada==='noche'?'selected':''; ?>>Noche</option>
    </select>

    <button type="submit">Matricularme</button>
</form>

<?php require '../includes/footer.php'; ?>