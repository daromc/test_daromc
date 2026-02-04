<?php
include 'header.php';
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['res'])) {
    $test_id = $_POST['test_id'];
    $respuestas_usuario = $_POST['res']; // Es un array [pregunta_id => respuesta]
    $usuario_id = $_SESSION['usuario_id'];

    $aciertos = 0;
    $total_preguntas = count($respuestas_usuario);

    // 1. Obtener las respuestas correctas de la DB para este test
    $stmt = $pdo->prepare("SELECT id, respuesta_correcta FROM preguntas WHERE test_id = ?");
    $stmt->execute([$test_id]);
    $preguntas_db = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Retorna [id => respuesta_correcta]

    // 2. Comparar
    foreach ($respuestas_usuario as $pregunta_id => $valor_usuario) {
        if (isset($preguntas_db[$pregunta_id]) && $preguntas_db[$pregunta_id] == $valor_usuario) {
            $aciertos++;
        }
    }

    // 3. Calcular puntaje (sobre 100)
    $puntaje = ($aciertos / count($preguntas_db)) * 100;
    $puntaje = round($puntaje);

    // 4. Guardar en la base de datos
    $sql = "INSERT INTO resultados (usuario_id, test_id, puntaje) VALUES (?, ?, ?)";
    $ins = $pdo->prepare($sql);
    $ins->execute([$usuario_id, $test_id, $puntaje]);

    // 5. Interfaz de Resultado Cyberpunk
    ?>
    <div class="container mt-5 text-center">
        <div class="card bg-black border-<?php echo ($puntaje >= 70) ? 'success' : 'danger'; ?> p-5 shadow-lg">
            <h1 class="display-4" style="color: var(--neon-cyan);">ANÁLISIS_FINALIZADO</h1>
            <hr class="bg-secondary">
            
            <div class="my-4">
                <span class="text-secondary">PUNTAJE_OBTENIDO:</span>
                <h2 class="display-1 <?php echo ($puntaje >= 70) ? 'text-success' : 'text-danger'; ?>" 
                    style="text-shadow: 0 0 20px currentColor;">
                    <?php echo $puntaje; ?>%
                </h2>
            </div>

            <p class="lead">
                Respuestas correctas: <span class="text-info"><?php echo $aciertos; ?></span> de <?php echo count($preguntas_db); ?>
            </p>

            <div class="mt-4">
                <a href="examenes.php" class="btn btn-cyber">VOLVER_A_MODULOS</a>
                <a href="resultados.php" class="btn btn-outline-info ms-2">VER_HISTORIAL</a>
            </div>
        </div>
    </div>
    <?php
} else {
    header("Location: examenes.php");
}

include 'footer.php';
?>
