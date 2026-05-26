<?php
require '../includes/header.php';
require '../app/funciones.php';
require '../app/conexion.php';

$id = $_GET['id'] ?? null;

if (!$id || filter_var($id, FILTER_VALIDATE_INT) === false) {
    header('Location: ejercicio10.php');
    exit;
}

// Obtener el registro
$stmt = $pdo->prepare('SELECT * FROM inscripciones WHERE id = :id');
$stmt->execute([':id' => (int)$id]);
$ins = $stmt->fetch();

if (!$ins) {
    header('Location: ejercicio10.php');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $jornada = $_POST['jornada'] ?? '';

    $jornadasOk = ['mañana', 'tarde', 'noche'];

    if ($nombre === '') $errores[] = 'El nombre es obligatorio.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'Correo inválido.';
    if (!in_array($jornada, $jornadasOk, true)) $errores[] = 'Jornada inválida.';

    if (empty($errores)) {
        $stmt = $pdo->prepare(
            'UPDATE inscripciones SET nombre=:nombre, correo=:correo, jornada=:jornada WHERE id=:id'
        );
        $stmt->execute([
            ':nombre'  => $nombre,
            ':correo'  => $correo,
            ':jornada' => $jornada,
            ':id'      => (int)$id,
        ]);
        header('Location: ejercicio10.php?msg=editado');
        exit;
    }

    $ins['nombre'] = $nombre;
    $ins['correo'] = $correo;
    $ins['jornada'] = $jornada;
}
?>

<h1>Ejercicio 10 — Editar inscripción #<?php echo (int)$id; ?></h1>

<?php foreach ($errores as $err): ?>
    <p class="error"><?php echo e($err); ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo e($ins['nombre']); ?>">

    <label>Correo</label>
    <input type="email" name="correo" value="<?php echo e($ins['correo']); ?>">

    <label>Jornada</label>
    <select name="jornada">
        <option value="mañana" <?php echo $ins['jornada']==='mañana'?'selected':''; ?>>Mañana</option>
        <option value="tarde" <?php echo $ins['jornada']==='tarde'?'selected':''; ?>>Tarde</option>
        <option value="noche" <?php echo $ins['jornada']==='noche'?'selected':''; ?>>Noche</option>
    </select>

    <button type="submit">Guardar cambios</button>
    <a href="ejercicio10.php" style="margin-left:10px;">Cancelar</a>
</form>

<?php require '../includes/footer.php'; ?>