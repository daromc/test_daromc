<?php include 'header.php'; ?>
<?php include 'conexion.php'; ?>

<div class="container mt-5">
    <h2 class="text-center mb-5" style="color: var(--neon-cyan); text-shadow: 0 0 10px var(--neon-cyan);">
        MODULOS_DE_EVALUACION_DISPONIBLES
    </h2>

    <div class="row">
        <?php
        $stmt = $pdo->query("SELECT * FROM tests");
        while ($test = $stmt->fetch()) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="card bg-black border-info h-100 shadow-sm" style="border: 1px solid var(--neon-cyan);">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-info font-weight-bold"><?php echo $test['nombre']; ?></h5>
                    <p class="card-text text-secondary small"><?php echo $test['descripcion']; ?></p>
                    <div class="mt-auto">
                        <a href="hacer_test.php?id=<?php echo $test['id']; ?>" class="btn btn-cyber w-100">
                            INICIAR_TEST
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>
