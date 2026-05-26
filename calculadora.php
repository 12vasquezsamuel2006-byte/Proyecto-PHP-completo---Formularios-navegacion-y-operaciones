<?php
require 'includes/header.php';
require 'app/funciones.php';

$resultado = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a  = $_POST['a'] ?? '';
    $b  = $_POST['b'] ?? '';
    $op = $_POST['op'] ?? '';

    if (!is_numeric($a) || !is_numeric($b)) {
        $error = 'Ingresa dos números válidos.';
    } else {
        $a = (float) $a;
        $b = (float) $b;

        if ($op === 'suma')               $resultado = $a + $b;
        elseif ($op === 'resta')          $resultado = $a - $b;
        elseif ($op === 'multiplicacion') $resultado = $a * $b;
        elseif ($op === 'division' && $b != 0) $resultado = $a / $b;
        else $error = 'Operación inválida o división entre cero.';
    }
}
?>

<h1>Calculadora</h1>

<form method="post">
    <label>Ingrese Primer numero</label>
    <input type="number" step="any" name="a" placeholder="primer numero">

    <label>Ingrese Segundo Numero</label>
    <input type="number" step="any" name="b" placeholder="segundo numero">

    <label>¿Que Operacion vas a hacer ?</label>
    <select name="op">
        <option value="suma">Suma</option>
        <option value="resta">Resta</option>
        <option value="multiplicacion">Multiplicación</option>
        <option value="division">División</option>
    </select>

    <button type="submit">Calculemos</button>
</form>

<?php if ($error): ?>
    <p class="error"><?php echo e($error); ?></p>
<?php endif; ?>

<?php if ($resultado !== null): ?>
    <p class="ok">Resultado: <?php echo e((string)$resultado); ?></p>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>