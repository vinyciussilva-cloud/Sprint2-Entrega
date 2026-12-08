<?php
require_once __DIR__ . '/valida_sessao.php';
require_once __DIR__ . '/conexao.php';

$totalPodcasts = (int)$conn->query('SELECT COUNT(*) AS total FROM podcasts')->fetch_assoc()['total'];
$totalEpisodios  = (int)$conn->query('SELECT COUNT(*) AS total FROM episodios')->fetch_assoc()['total'];
$flash = obterFlash();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal — PodCast Hub</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <div class="topbar">
        <form method="post" action="logout.php" class="logout-form">
            <?= campoCSRF() ?>
            <button type="submit" class="btn-back">🚪 Sair</button>
        </form>
    </div>

    <header class="page-header">
        <div class="logo-title">

            <h1>PodCast Hub</h1>
        </div>
        <p>Olá, <strong><?= e($_SESSION['usuario']) ?></strong>! O que deseja fazer?</p>
    </header>

    <?php if ($flash): ?>
        <div class="message <?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
    <?php endif; ?>

    <section class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?= $totalPodcasts ?></span>
            <span>Podcasts cadastrados</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $totalEpisodios ?></span>
            <span>Episódios cadastrados</span>
        </div>
    </section>

    <nav class="menu-grid">
        <div class="menu-card">
            <a href="cadastro_podcast.php">
                <div class="menu-card-icon">🎙️</div>
                <div class="menu-card-title">Gerenciar Podcasts</div>
                <div class="menu-card-desc">Cadastre, edite e consulte podcasts e seus podcasters</div>
            </a>
        </div>
        <div class="menu-card">
            <a href="cadastro_episodio.php">
                <div class="menu-card-icon">🎧</div>
                <div class="menu-card-title">Gerenciar Episódios</div>
                <div class="menu-card-desc">Adicione episódios e vincule aos seus podcasts</div>
            </a>
        </div>
        <div class="menu-card">
            <a href="listagem_episodios.php">
                <div class="menu-card-icon">📚</div>
                <div class="menu-card-title">Catálogo de Episódios</div>
                <div class="menu-card-desc">Pesquise e filtre todos os episódios cadastrados</div>
            </a>
        </div>
    </nav>
</div>
</body>
</html>