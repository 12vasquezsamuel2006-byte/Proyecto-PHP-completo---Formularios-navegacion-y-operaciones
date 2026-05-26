<?php
require '../includes/header.php';
require '../app/funciones.php';
require '../app/conexion.php';

// Mensaje de éxito si viene de editar o eliminar
$msg = $_GET['msg'] ?? '';

// Eliminar registro
if (isset($_GET['eliminar']) && filter_var($_GET['eliminar'], FILTER_VALIDATE_INT)) {
    $stmt = $pdo->prepare('DELETE FROM inscripciones WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['eliminar']]);
    header('Location: ejercicio10.php?msg=eliminado');
    exit;
}

// Obtener todas las inscripciones
$inscripciones = $pdo->query('SELECT * FROM inscripciones ORDER BY id DESC')->fetchAll();
?>

<h1>Ejercicio 10 — Lista de inscripciones</h1>

<?php if ($msg === 'eliminado'): ?>
    <p class="error">Registro eliminado.</p>
<?php elseif ($msg === 'editado'): ?>
    <p class="ok">Registro actualizado correctamente.</p>
<?php endif; ?>

<?php if (empty($inscripciones)): ?>
    <p>No hay inscripciones registradas.</p>
<?php else: ?>
    <table border="1" cellpadding="8" style="width:100%; border-collapse:collapse;">
        <tr style="background:#0066cc; color:white;">
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Programa</th>
            <th>Jornada</th>
            <th>Promedio</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($inscripciones as $ins): ?>
        <tr>
            <td><?php echo e((string)$ins['id']); ?></td>
            <td><?php echo e($ins['nombre']); ?></td>
            <td><?php echo e($ins['correo']); ?></td>
            <td><?php echo e($ins['programa']); ?></td>
            <td><?php echo e($ins['jornada']); ?></td>
            <td><?php echo e((string)$ins['promedio']); ?></td>
            <td>
                <a href="ejercicio10_editar.php?id=<?php echo $ins['id']; ?>">✏️ Editar</a>
                &nbsp;|&nbsp;
                <a href="ejercicio10.php?eliminar=<?php echo $ins['id']; ?>"
                   onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                   🗑️ Eliminar
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="../inscripcion.php">➕ Agregar nueva inscripción</a>

<?php require '../includes/footer.php'; ?>