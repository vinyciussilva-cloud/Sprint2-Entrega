<?php
require_once __DIR__ . '/valida_sessao.php';
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir') {
    if (!csrfValido()) {
        definirFlash('error', 'Sua sessão expirou. Atualize a página e tente novamente.');
        redirecionar('listagem_episodios.php');
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    if ($id > 0) {
        $stmt = $conn->prepare('SELECT imagem_capa FROM episodios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $imagem = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $stmt = $conn->prepare('DELETE FROM episodios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        if ($imagem) {
            apagarImagem($imagem['imagem_capa']);
            definirFlash('success', 'Episódio excluído com sucesso.');
        } else {
            definirFlash('error', 'Episódio não encontrado.');
        }
    }

    $queryVolta = trim($_POST['filtros'] ?? '');
    redirecionar('listagem_episodios.php' . ($queryVolta !== '' ? '?' . $queryVolta : ''));
}

$busca = trim($_GET['busca'] ?? '');
$podcastFiltro = filter_input(INPUT_GET, 'podcast', FILTER_VALIDATE_INT) ?: 0;
$categoriaFiltro = trim($_GET['categoria'] ?? '');

$stmt = $conn->prepare(
    "SELECT e.*, p.nome AS podcast_nome, p.podcaster AS podcast_podcaster, p.categoria AS podcast_categoria
     FROM episodios e
     INNER JOIN podcasts p ON p.id = e.podcast_id
     WHERE (? = 0 OR p.id = ?)
       AND (? = '' OR p.categoria LIKE ?)
       AND (? = '' OR (e.titulo LIKE ? OR COALESCE(e.descricao, '') LIKE ? OR p.nome LIKE ? OR p.podcaster LIKE ?))
     ORDER BY p.nome, e.temporada, e.numero, e.titulo"
);
$buscaLike = '%' . $busca . '%';
$categoriaLike = '%' . $categoriaFiltro . '%';
$stmt->bind_param(
    'iisssssss',
    $podcastFiltro,
    $podcastFiltro,
    $categoriaFiltro,
    $categoriaLike,
    $busca,
    $buscaLike,
    $buscaLike,
    $buscaLike,
    $buscaLike
);
$stmt->execute();
$episodios = $stmt->get_result();

$podcasts = $conn->query('SELECT id, nome, podcaster FROM podcasts ORDER BY nome');
$categorias = $conn->query("SELECT DISTINCT categoria FROM podcasts WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria");
$filtrosAtivos = http_build_query([
    'busca' => $busca,
    'podcast' => $podcastFiltro ?: '',
    'categoria' => $categoriaFiltro,
]);
$flash = obterFlash();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Episódios — PodCast Hub</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <div class="page-header-bar">
        <h2>📚 Catálogo de Episódios</h2>
        <div class="header-actions">
            <a href="index.php" class="btn-back">⬅ Voltar ao Menu</a>
            <a href="cadastro_episodio.php" class="btn-primary">➕ Novo Episódio</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="message <?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
    <?php endif; ?>

    <section class="filters">
        <form method="get" action="listagem_episodios.php" class="filter-form">
            <div class="filter-group">
                <div class="filter-item">
                    <label for="busca">Busca geral</label>
                    <input type="text" name="busca" id="busca" value="<?= e($busca) ?>" placeholder="Título, descrição, podcast ou podcaster…">
                </div>
                <div class="filter-item">
                    <label for="podcast">Podcast</label>
                    <select name="podcast" id="podcast">
                        <option value="">Todos os podcasts</option>
                        <?php while ($podcast = $podcasts->fetch_assoc()): ?>
                            <option value="<?= (int)$podcast['id'] ?>" <?= $podcastFiltro === (int)$podcast['id'] ? 'selected' : '' ?>>
                                <?= e($podcast['nome']) ?> (<?= e($podcast['podcaster']) ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="categoria">Categoria</label>
                    <select name="categoria" id="categoria">
                        <option value="">Todas as categorias</option>
                        <?php while ($cat = $categorias->fetch_assoc()): ?>
                            <option value="<?= e($cat['categoria']) ?>" <?= $categoriaFiltro === $cat['categoria'] ? 'selected' : '' ?>>
                                <?= e($cat['categoria']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-primary">🔍 Filtrar</button>
                <a href="listagem_episodios.php" class="btn-back">✖ Limpar</a>
            </div>
        </form>
    </section>

    <div class="table-container">
        <table>
            <thead>
                <tr><th class="col-capa">Capa</th><th>Título</th><th>Podcast</th><th>Podcaster</th><th>Nº / Temp</th><th>Data</th><th>Duração</th><th class="col-link">Link</th><th class="col-acoes">Ações</th></tr>
            </thead>
            <tbody>
            <?php if ($episodios->num_rows > 0): ?>
                <?php while ($episodio = $episodios->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if (!empty($episodio['imagem_capa'])): ?>
                                <img src="<?= e($episodio['imagem_capa']) ?>" alt="Capa de <?= e($episodio['titulo']) ?>" class="table-thumbnail" loading="lazy">
                            <?php else: ?><div class="no-image">Sem<br>capa</div><?php endif; ?>
                        </td>
                        <td><?= e($episodio['titulo']) ?></td>
                        <td><?= e($episodio['podcast_nome']) ?></td>
                        <td><?= e($episodio['podcast_podcaster']) ?></td>
                        <td>
                            <?php if ($episodio['numero']): ?>
                                Ep. <?= (int)$episodio['numero'] ?>
                                <?php if ($episodio['temporada']): ?>
                                    (Temp. <?= (int)$episodio['temporada'] ?>)
                                <?php endif; ?>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= $episodio['data_publicacao'] ? date('d/m/Y', strtotime($episodio['data_publicacao'])) : '—' ?></td>
                        <td><?= e($episodio['duracao']) ?: '—' ?></td>
                        <td>
                            <?php if (!empty($episodio['link_externo'])): ?>
                                <a href="<?= e($episodio['link_externo']) ?>" target="_blank" rel="noopener noreferrer" class="btn-youtube">▶ Acessar</a>
                            <?php else: ?><span class="text-muted">—</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="cadastro_episodio.php?edit_id=<?= (int)$episodio['id'] ?>" class="btn-edit">✏️ Editar</a>
                                <form method="post" action="listagem_episodios.php" class="inline-form" onsubmit="return confirm('Excluir <?= e($episodio['titulo']) ?>?');">
                                    <?= campoCSRF() ?>
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= (int)$episodio['id'] ?>">
                                    <input type="hidden" name="filtros" value="<?= e($filtrosAtivos) ?>">
                                    <button type="submit" class="btn-delete">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="empty-cell">
                        <?= $busca !== '' || $podcastFiltro > 0 || $categoriaFiltro !== ''
                            ? 'Nenhum episódio encontrado com esses filtros.'
                            : 'Nenhum episódio cadastrado ainda.' ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>