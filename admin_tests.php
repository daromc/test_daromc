<?php 
include 'header.php'; 
include 'conexion.php'; 

// SEGURIDAD: Solo administradores
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// 1. Lógica para Crear Nuevo Test
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'crear_test') {
    $nombre = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    
    $stmt = $pdo->prepare("INSERT INTO tests (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([$nombre, $desc]);
    echo "<script>alert('NUEVA_CATEGORIA_INSTALADA');</script>";
}

// 2. Lógica para Eliminar Test
// NOTA: Al eliminar un test, se deberían borrar sus preguntas (ON DELETE CASCADE en la DB)
if (isset($_GET['borrar_test'])) {
    $id = $_GET['borrar_test'];
    $stmt = $pdo->prepare("DELETE FROM tests WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_tests.php");
}

// Traer la lista de tests
$todos_los_tests = $pdo->query("SELECT * FROM tests ORDER BY id DESC")->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning" style="font-family: 'Orbitron';">GESTOR_DE_MODULOS</h2>
        <a href="admin_preguntas.php" class="btn btn-outline-info btn-sm rounded-0">IR_A_PREGUNTAS</a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card bg-black border-warning mb-4">
                <div class="card-header bg-warning text-black font-weight-bold small">REGISTRAR_NUEVO_TEST</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="crear_test">
                        <div class="mb-3">
                            <label class="text-warning small">NOMBRE_DEL_MODULO</label>
                            <input type="text" name="nombre" class="form-control bg-dark text-white border-secondary rounded-0" placeholder="Ej: Python Avanzado" required>
                        </div>
                        <div class="mb-3">
                            <label class="text-warning small">DESCRIPCION_TECNICA</label>
                            <textarea name="descripcion" class="form-control bg-dark text-white border-secondary rounded-0" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-warning w-100 rounded-0">INICIALIZAR_MODULO</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="table-responsive">
                <table class="table table-dark table-hover border-secondary">
                    <thead class="text-info small">
                        <tr>
                            <th>ID</th>
                            <th>NOMBRE</th>
                            <th>DESCRIPCIÓN</th>
                            <th class="text-center">ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($todos_los_tests as $t): ?>
                        <tr class="align-middle">
                            <td class="text-secondary"><?= $t['id'] ?></td>
                            <td class="text-warning"><?= $t['nombre'] ?></td>
                            <td class="small text-secondary"><?= $t['descripcion'] ?></td>
                            <td class="text-center">
                                <a href="admin_tests.php?borrar_test=<?= $t['id'] ?>" 
                                   class="btn btn-outline-danger btn-sm rounded-0"
                                   onclick="return confirm('ATENCIÓN: Se eliminarán todas las preguntas asociadas. ¿Proceder?')">
                                   ELIMINAR
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
