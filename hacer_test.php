<?php 
include 'header.php'; 
include 'conexion.php'; 

// Verificamos que venga un ID de test
if(!isset($_GET['id'])) { header("Location: examenes.php"); exit; }

$test_id = $_GET['id'];

// Traemos las preguntas de este test
$stmt = $pdo->prepare("SELECT * FROM preguntas WHERE test_id = ?");
$stmt->execute([$test_id]);
$preguntas = $stmt->fetchAll();
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="calificar.php" method="POST" id="quiz-form">
                <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">
                
                <?php foreach($preguntas as $index => $p): ?>
                    <div class="card bg-black border-info mb-4 shadow-sm question-step" id="q-<?php echo $index; ?>" style="<?php echo $index > 0 ? 'display:none;' : ''; ?>">
                        <div class="card-header border-info d-flex justify-content-between">
                            <span class="text-info small">PREGUNTA_0<?php echo $index + 1; ?></span>
                            <span class="text-secondary small">TOTAL: <?php echo count($preguntas); ?></span>
                        </div>
                        <div class="card-body">
                            <h4 class="mb-4 text-white"><?php echo $p['pregunta']; ?></h4>
                            
                            <div class="d-grid gap-2">
                                <?php foreach(['a', 'b', 'c', 'd'] as $op): ?>
                                    <label class="btn btn-outline-info text-start rounded-0 p-3 option-label">
                                        <input type="radio" name="res[<?php echo $p['id']; ?>]" value="<?php echo $op; ?>" required> 
                                        <?php echo strtoupper($op) . ") " . $p['opcion_'.$op]; ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div class="card-footer border-info d-flex justify-content-between">
                            <?php if($index > 0): ?>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="prevQ(<?php echo $index; ?>)">_ANTERIOR</button>
                            <?php else: ?>
                                <div></div> <?php endif; ?>

                            <?php if($index < count($preguntas) - 1): ?>
                                <button type="button" class="btn btn-cyber btn-sm" onclick="nextQ(<?php echo $index; ?>)">SIGUIENTE_></button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-success btn-sm rounded-0" style="box-shadow: 0 0 10px #198754;">FINALIZAR_Y_CALIFICAR</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
</div>

<script>
function nextQ(current) {
    document.getElementById('q-' + current).style.display = 'none';
    document.getElementById('q-' + (current + 1)).style.display = 'block';
}

function prevQ(current) {
    document.getElementById('q-' + current).style.display = 'none';
    document.getElementById('q-' + (current - 1)).style.display = 'block';
}
</script>

<style>
/* Efecto visual para la opción seleccionada */
input[type="radio"] { display: none; }
.option-label:has(input:checked) {
    background-color: var(--neon-cyan) !important;
    color: #000 !important;
    box-shadow: 0 0 15px var(--neon-cyan);
}
</style>

<?php include 'footer.php'; ?>
