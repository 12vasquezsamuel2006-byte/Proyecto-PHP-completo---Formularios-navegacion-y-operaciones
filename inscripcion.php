<?php
require 'includes/header.php';
require 'app/funciones.php';
?>

<h1>Formulario de inscripción</h1>

<?php if (!empty($_SESSION['errores'])): ?>
    <div class="error">
        <?php foreach ($_SESSION['errores'] as $err): ?>
            <p><?php echo e($err); ?></p>
        <?php endforeach; ?>
        <?php unset($_SESSION['errores']); ?>
    </div>
<?php endif; ?>

<form action="guardar_inscripcion.php" method="post">

    <label>Escribe tu nombre completo </label>
    <input type="text" name="nombre" placeholder="Tu nombre">

    <label>Correo</label>
    <input type="email" name="correo" placeholder="TU correo@ejemplo.com">

    <label>Selecione el Programa</label>
    <select name="programa">
        <option value="">Cual es...?</option>
        <option value="Tegnologo en como preguntarle a chatGPT la hora">Tegnologo en como preguntarle a chatGPT la hora</option>
        <option value="Como pedir un favor SIN tener que hacer algo a cambio">Como pedir un favor si tener que hacer algo a cambio</option>
        <option value="Aprender a programar en cuaderno">Aprender a programar en cuaderno</option>
    </select>

    <label>horarios disponibles</label>
    <select name="jornada">
        <option value="">Seleccione...</option>
        <option value="mañana">por la Mañana de 6 a 12</option>
        <option value="tarde">por la Tarde  de 1 a 6</option>
        <option value="noche">por la Noche de 5 a 9</option>
    </select>

    <label>Nota 1</label>
    <input type="number" step="0.1" name="nota1" placeholder="0.0 - 5.0">

    <label>Nota 2</label>
    <input type="number" step="0.1" name="nota2" placeholder="0.0 - 5.0">

    <label>Nota 3</label>
    <input type="number" step="0.1" name="nota3" placeholder="0.0 - 5.0">

    <button type="submit">Guardar inscripción</button>
</form>

<?php require 'includes/footer.php'; ?>