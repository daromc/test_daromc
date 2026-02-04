<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberTest - CCNA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto+Mono&display=swap" rel="stylesheet">
    <style>
        :root { --neon-cyan: #00ffcc; --neon-magenta: #ff003c; --dark-bg: #0a0a0a; --neon-yellow: #ffcc00; }
        body { background-color: var(--dark-bg); color: #fff; font-family: 'Roboto Mono', monospace; }
        h1, h2, .nav-link { font-family: 'Orbitron', sans-serif; text-transform: uppercase; }
        .navbar { border-bottom: 2px solid var(--neon-cyan); box-shadow: 0 0 15px var(--neon-cyan); }
        .nav-link { color: var(--neon-cyan) !important; margin: 0 5px; font-size: 0.9rem; }
        .nav-link:hover { color: var(--neon-magenta) !important; text-shadow: 0 0 10px var(--neon-magenta); }
        .nav-admin { color: var(--neon-yellow) !important; border: 1px solid transparent; }
        .nav-admin:hover { border: 1px solid var(--neon-yellow); box-shadow: 0 0 10px var(--neon-yellow); }
        .btn-logout { border: 1px solid var(--neon-magenta); color: var(--neon-magenta) !important; }

        /* Botón Cyberpunk Principal (Magenta) */
.btn-cyber {
    border: 1px solid var(--neon-magenta);
    color: var(--neon-magenta);
    background: transparent;
    border-radius: 0;
    text-transform: uppercase;
    font-family: 'Orbitron', sans-serif;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-cyber:hover {
    background: var(--neon-magenta);
    color: #fff !important;
    box-shadow: 0 0 20px var(--neon-magenta);
    text-shadow: 0 0 5px #fff;
}

/* Botón Siguiente/Información (Cian) */
.btn-cyber-info {
    border: 1px solid var(--neon-cyan);
    color: var(--neon-cyan);
    background: transparent;
    border-radius: 0;
    text-transform: uppercase;
    font-family: 'Orbitron', sans-serif;
    transition: all 0.3s ease;
}

.btn-cyber-info:hover {
    background: var(--neon-cyan);
    color: #000 !important;
    box-shadow: 0 0 20px var(--neon-cyan);
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-black mb-5">
  <div class="container">
    <a class="navbar-brand text-info" href="index.php">_CYBER_TEST</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        
        <?php if(isset($_SESSION['usuario_id'])): ?>
            
            <?php if($_SESSION['rol'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link nav-admin" href="resultados_admin.php">Resultados_Admin</a></li>
                <li class="nav-item"><a class="nav-link nav-admin" href="admin_tests.php">Añadir_Test</a></li>
                <li class="nav-item"><a class="nav-link nav-admin" href="admin_preguntas.php">Editar_Preguntas</a></li>
            
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="examenes.php">Exámenes</a></li>
                <li class="nav-item"><a class="nav-link" href="resultados.php">Mis_Resultados</a></li>
            
            <?php endif; ?>
            
            <li class="nav-item ms-lg-3">
                <a class="nav-link btn-logout px-3" href="logout.php">LOGOUT [<?php echo $_SESSION['username']; ?>]</a>
            </li>

        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Log_In</a></li>
        <?php endif; ?>
        
      </ul>
    </div>
  </div>
</nav>