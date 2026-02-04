<?php include 'header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card bg-black border-info shadow-lg mt-5" style="border: 1px solid var(--neon-cyan);">
                <div class="card-header bg-black text-center border-info">
                    <h3 class="mt-2" style="color: var(--neon-cyan); text-shadow: 0 0 10px var(--neon-cyan);">ACCESO AL SISTEMA</h3>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($_GET['error'])): ?>
                        <div class="alert alert-danger bg-transparent text-danger border-danger small text-center">
                            ERROR: CREDENCIALES INVÁLIDAS
                        </div>
                    <?php endif; ?>

                    <form action="procesar_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-info small">USUARIO_ID</label>
                            <input type="text" name="username" class="form-control bg-dark text-info border-secondary rounded-0" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-info small">PASSWORD_KEY</label>
                            <input type="password" name="password" class="form-control bg-dark text-info border-secondary rounded-0" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-cyber">EJECUTAR_LOGIN</button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center mt-4 small text-secondary">SISTEMA MONITOREADO POR PROTOCOLO_DAROMC</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
