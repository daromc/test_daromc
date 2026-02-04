<?php 
include 'header.php'; 
include 'conexion.php'; 

// Verificamos sesión
if(!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$usuario_id = $_SESSION['usuario_id'];

// Consulta para traer los resultados uniendo con la tabla de tests
$query = "SELECT r.puntaje, r.fecha, t.nombre as test_nombre 
          FROM resultados r 
          JOIN tests t ON r.test_id = t.id 
          WHERE r.usuario_id = ? 
          ORDER BY r.fecha DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$usuario_id]);
$resultados = $stmt->fetchAll();
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4 text-info" style="font-family: 'Orbitron', sans-serif;">
                <span class="text-secondary">></span> LOG_DE_RENDIMIENTO
            </h2>

            <div class="table-responsive">
                <table class="table table-dark table-hover border-info" style="border: 1px solid var(--neon-cyan);">
                    <thead class="text-info" style="border-bottom: 2px solid var(--neon-cyan);">
                        <tr>
                            <th>FECHA_SISTEMA</th>
                            <th>MODULO_EVALUADO</th>
                            <th>ESTADO</th>
                            <th class="text-center">SCORE</th>
                        </tr>
                    </thead>
                    <tbody class="text-light">
                        <?php if(count($resultados) > 0): ?>
                            <?php foreach($resultados as $r): ?>
                                <tr style="border-bottom: 1px solid #222;">
                                    <td class="small py-3"><?php echo $r['fecha']; ?></td>
                                    <td><?php echo $r['test_nombre']; ?></td>
                                    <td>
                                        <?php if($r['puntaje'] >= 70): ?>
                                            <span class="badge bg-success text-black rounded-0" style="box-shadow: 0 0 5px #198754;">COMPLETADO</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger text-black rounded-0" style="box-shadow: 0 0 5px #dc3545;">FALLIDO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-weight-bold <?php echo ($r['puntaje'] >= 70) ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $r['puntaje']; ?>%
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-secondary italic">
                                    [ NO SE HAN ENCONTRADO REGISTROS DE EVALUACIÓN EN LA BASE DE DATOS ]
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="examenes.php" class="btn btn-cyber btn-sm">REGRESAR_A_TERMINAL</a>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #111 !important;
        transition: 0.3s;
    }
    .badge {
        font-family: 'Roboto Mono', monospace;
        letter-spacing: 1px;
    }
</style>

<?php include 'footer.php'; ?>
