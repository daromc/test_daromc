<?php 
include 'header.php'; 
include 'conexion.php'; 

// SEGURIDAD: Solo administradores
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    echo "<div class='container mt-5 text-center'><h1 class='text-danger'>ACCESO DENEGADO: PROTOCOLO DE SEGURIDAD NIVEL 5</h1><a href='index.php' class='btn btn-cyber'>REGRESAR</a></div>";
    exit;
}

// 1. Lógica para Insertar Pregunta
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'crear') {
    $sql = "INSERT INTO preguntas (test_id, pregunta, opcion_a, opcion_b, opcion_c, opcion_d, respuesta_correcta) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['test_id'], $_POST['pregunta'], $_POST['op_a'], $_POST['op_b'], $_POST['op_c'], $_POST['op_d'], $_POST['correcta']
    ]);
    echo "<script>alert('Dato inyectado correctamente en el núcleo.');</script>";
}

// 2. Lógica para Borrar
if (isset($_GET['borrar'])) {
    $stmt = $pdo->prepare("DELETE FROM preguntas WHERE id = ?");
    $stmt->execute([$_GET['borrar']]);
    header("Location: admin_preguntas.php");
}

// Traer datos para la interfaz
$preguntas = $pdo->query("SELECT p.*, t.nombre as test_nombre FROM preguntas p JOIN tests t ON p.test_id = t.id ORDER BY p.id DESC")->fetchAll();
$tests = $pdo->query("SELECT * FROM tests")->fetchAll();
?>

<div class="container mt-4">
    <h2 class="text-warning mb-4" style="font-family: 'Orbitron';">ADMIN_COMMAND_CENTER</h2>

    <div class="card bg-black border-warning mb-5">
        <div class="card-header bg-warning text-black font-weight-bold">INSERTAR_NUEVA_DATA</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="accion" value="crear">
                <div class="col-md-4">
                    <label class="text-warning small">MODULO_TEST</label>
                    <select name="test_id" class="form-select bg-dark text-warning border-warning rounded-0">
                        <?php foreach($tests as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= $t['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="text-warning small">ENUNCIADO_DE_LA_PREGUNTA</label>
                    <input type="text" name="pregunta" class="form-control bg-dark text-white border-secondary rounded-0" required>
                </div>
                <div class="col-md-3">
                    <label class="text-info small">OPCIÓN_A</label>
                    <input type="text" name="op_a" class="form-control bg-dark text-white border-secondary rounded-0" required>
                </div>
                <div class="col-md-3">
                    <label class="text-info small">OPCIÓN_B</label>
                    <input type="text" name="op_b" class="form-control bg-dark text-white border-secondary rounded-0" required>
                </div>
                <div class="col-md-3">
                    <label class="text-info small">OPCIÓN_C</label>
                    <input type="text" name="op_c" class="form-control bg-dark text-white border-secondary rounded-0" required>
                </div>
                <div class="col-md-3">
                    <label class="text-info small">OPCIÓN_D</label>
                    <input type="text" name="op_d" class="form-control bg-dark text-white border-secondary rounded-0" required>
                </div>
                <div class="col-md-4">
                    <label class="text-success small">RESPUESTA_CORRECTA</label>
                    <select name="correcta" class="form-select bg-dark text-success border-success rounded-0">
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                <div class="col-md-8 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-warning w-100 rounded-0">EJECUTAR_INSERCIÓN</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-bordered border-secondary">
            <thead class="text-warning small">
                <tr>
                    <th>ID</th>
                    <th>TEST</th>
                    <th>PREGUNTA</th>
                    <th>CORRECTA</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($preguntas as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td class="text-info small"><?= $p['test_nombre'] ?></td>
                    <td class="small"><?= substr($p['pregunta'], 0, 60) ?>...</td>
                    <td class="text-center text-success"><?= strtoupper($p['respuesta_correcta']) ?></td>
                    <td>
                        <a href="admin_preguntas.php?borrar=<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm rounded-0" onclick="return confirm('¿Confirmar purga de datos?')">ELIMINAR</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
