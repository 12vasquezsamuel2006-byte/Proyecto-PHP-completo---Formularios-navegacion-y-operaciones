<?php
require '../includes/header.php';
require '../app/funciones.php';

$resultado = null;
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota1 = $_POST['nota1'] ?? '';
    $nota2 = $_POST['nota2'] ?? '';
    $nota3 = $_POST['nota3'] ?? '';
    $nota4 = $_POST['nota4'] ?? '';

    foreach ([$nota1, $nota2, $nota3, $nota4] as $nota) {
        if (!is_numeric($nota) || $nota < 0 || $nota > 5) {
            $errores[] = 'Todas las notas deben ser números entre 0 y 5.';
            break;
        }
    }

    if (empty($errores)) {
        $notas    = [(float)$nota1, (float)$nota2, (float)$nota3, (float)$nota4];
        $prom     = array_sum($notas) / count($notas);
        $minima   = min($notas);
        $maxima   = max($notas);
        $estado   = $prom >= 3.0 ? 'Aprobado' : 'No aprobado';

        $resultado = compact('prom', 'minima', 'maxima', 'estado');
    }
}
?>

<h1>Ejercicio 4 Cálcular notas</h1>

<?php foreach ($errores as $err): ?>
    <p class="error"><?php echo e($err); ?></p>
<?php endforeach; ?>

<?php if ($resultado): ?>
    <div class="ok">
        <p>Mi promedio fue: <?php echo round($resultado['prom'], 2); ?></p>
        <p>Mi nota mas baja: <?php echo $resultado['minima']; ?></p>
        <p>Mi nota mas alta: <?php echo $resultado['maxima']; ?></p>
        <p>Estado: <?php echo e($resultado['estado']); ?></p>
    </div>
<?php endif; ?>

<form method="post">
    <label>Nota 1</label>
    <input type="number" step="0.1" name="nota1" placeholder="0.0 - 5.0">

    <label>Nota 2</label>
    <input type="number" step="0.1" name="nota2" placeholder="0.0 - 5.0">

    <label>Nota 3</label>
    <input type="number" step="0.1" name="nota3" placeholder="0.0 - 5.0">

    <label>Nota 4</label>
    <input type="number" step="0.1" name="nota4" placeholder="0.0 - 5.0">

    <button type="submit">Calcular</button>
</form>

<?php require '../includes/footer.php'; ?>