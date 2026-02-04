<?php include 'header.php'; ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8 text-center">
            <h1 class="display-3 mb-4" style="color: var(--neon-cyan); text-shadow: 2px 2px #ff003c;">BIENVENIDO AL SISTEMA</h1>
            <p class="lead mb-5">Acceso a protocolos de evaluación CCNA y entrenamiento técnico avanzado.</p>
            
            <?php if(!isset($_SESSION['usuario_id'])): ?>
                <div class="p-4 border border-info">
                    <p>Estado: <span class="text-danger">DESCONECTADO</span></p>
                    <a href="login.php" class="btn btn-cyber btn-lg">INICIAR SESIÓN</a>
                </div>
            <?php else: ?>
                <div class="p-4 border border-success">
                    <p>Estado: <span class="text-success">EN LÍNEA</span></p>
                    <h3 class="mt-3">Hola, <?php echo $_SESSION['username']; ?>.</h3>
                    <p>¿Listo para el siguiente nivel de certificación?</p>
                    <a href="examenes.php" class="btn btn-outline-info rounded-0">VER EXÁMENES DISPONIBLES</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
