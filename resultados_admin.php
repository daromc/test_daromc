<?php 
include 'header.php'; 
include 'conexion.php'; 

// SEGURIDAD: Solo administradores
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Lógica de Filtro
$test_filtro = isset($_GET['test_id']) ? $_GET['test_id'] : '';

// Construcción de la Query Dinámica
$sql = "SELECT r.puntaje, r.fecha, t.nombre as test_nombre, u.username 
        FROM resultados r 
        JOIN tests t ON r.test_id = t.id 
        JOIN usuarios u ON r.usuario_id = u.id";

if ($test_filtro != '') {
    $sql .= " WHERE r.test_id = :test_id";
}

$sql .= " ORDER BY r.fecha DESC";

$stmt = $pdo->prepare($sql);
if ($test_filtro != '') {
    $stmt->execute(['test_id' => $test_filtro]);
} else {
    $stmt->execute();
}
$resultados = $stmt->fetchAll();

// Traer lista de tests para el select del filtro
$tests = $pdo->query("SELECT * FROM tests")->fetchAll();
?>

<div class="container mt-4">
    <h2 class="text-warning mb-4" style="font-family: 'Orbitron';">MONITOR_DE_RENDIMIENTO_GLOBAL</h2>

    <div class="card bg-black border-secondary mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="text-info small">FILTRAR_POR_MODULO</label>
                    <select name="test_id" class="form-select bg-dark text-info border-info rounded-0">
                        <option value="">-- TODOS LOS EXÁMENES --</option>
                        <?php foreach($tests as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= $test_filtro == $t['id'] ? 'selected' : '' ?>>
                                <?= strtoupper($t['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-info w-100 rounded-0">APLICAR_FILTRO</button>
                </div>
                <div class="col-md-3">
                    <a href="resultados_admin.php" class="btn btn-outline-secondary w-100 rounded-0">RESETEAR</a>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-striped border-secondary">
            <thead class="text-warning">
                <tr>
                    <th>USUARIO</th>
                    <th>EXAMEN</th>
                    <th class="text-center">SCORE</th>
                    <th>FECHA_COMPLETADO</th>
                    <th>ESTADO</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($resultados) > 0): ?>
                    <?php foreach($resultados as $r): ?>
                    <tr class="align-middle">
                        <td class="text-info font-weight-bold">@<?= $r['username'] ?></td>
                        <td class="small"><?= $r['test_nombre'] ?></td>
                        <td class="text-center">
                            <span class="h5 <?= $r['puntaje'] >= 70 ? 'text-success' : 'text-danger' ?>">
                                <?= $r['puntaje'] ?>%
                            </span>
                        </td>
                        <td class="text-secondary small"><?= $r['fecha'] ?></td>
                        <td>
                            <?php if($r['puntaje'] >= 70): ?>
                                <span class="text-success small">● PASSED</span>
                            <?php else: ?>
                                <span class="text-danger small">○ FAILED</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            [ NO HAY REGISTROS QUE COINCIDAN CON LA BÚSQUEDA ]
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
