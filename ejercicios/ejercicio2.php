<?php
require '../includes/header.php';
require '../app/funciones.php';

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
        elseif ($op === 'potencia')       $resultado = pow($a, $b);
        elseif ($op === 'division' && $b != 0) $resultado = $a / $b;
        else $error = 'Operación inválida o división entre cero.';
    }
}
?>

<h1>Ejercicio 2 La Calculadora mano </h1>

<?php if ($error): ?>
    <p class="error"><?php echo e($error); ?></p>
<?php endif; ?>

<?php if ($resultado !== null): ?>
    <p class="ok">Resultado: <?php echo e((string)$resultado); ?></p>
<?php endif; ?>

<form method="post">
    <label>Primer valor</label>
    <input type="number" step="any" name="a" placeholder="Primer valor">

    <label>Segundo valor</label>
    <input type="number" step="any" name="b" placeholder="Segundo valor">

    <label> Que Operación haras</label>
    <select name="op">
        <option value="suma">Suma</option>
        <option value="resta">Resta</option>
        <option value="multiplicacion">Multiplicación</option>
        <option value="division">División</option>
        <option value="potencia">Potencia (A ^ B)</option>
    </select>

    <button type="submit">Calculemos</button>
</form>

<?php require '../includes/footer.php'; ?>