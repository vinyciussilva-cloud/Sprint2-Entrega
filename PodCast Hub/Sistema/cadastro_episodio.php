<?php
require_once __DIR__ . '/valida_sessao.php';
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        definirFlash('error', 'Sua sessão expirou. Atualize a página e tente novamente.');
        redirecionar('cadastro_episodio.php');
    }

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'excluir') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        if ($id < 1) {
            definirFlash('error', 'Episódio inválido.');
            redirecionar('cadastro_episodio.php');
        }

        $stmt = $conn->prepare('SELECT imagem_capa FROM episodios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $episodioExcluir = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$episodioExcluir) {
            definirFlash('error', 'Episódio não encontrado.');
            redirecionar('cadastro_episodio.php');
        }

        $stmt = $conn->prepare('DELETE FROM episodios WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        apagarImagem($episodioExcluir['imagem_capa']);

        definirFlash('success', 'Episódio excluído com sucesso.');
        $voltar = !empty($_POST['podcast_id']) ? 'cadastro_episodio.php?podcast_id=' . (int)$_POST['podcast_id'] : 'cadastro_episodio.php';
        redirecionar($voltar);
    }

    if ($acao === 'salvar') {
        $id           = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $podcastId    = filter_input(INPUT_POST, 'podcast_id', FILTER_VALIDATE_INT) ?: 0;
        $titulo       = trim($_POST['titulo'] ?? '');
        $numero       = filter_input(INPUT_POST, 'numero', FILTER_VALIDATE_INT);
        $temporada    = filter_input(INPUT_POST, 'temporada', FILTER_VALIDATE_INT);
        $descricao    = trim($_POST['descricao'] ?? '');
        $dataPublicacao = trim($_POST['data_publicacao'] ?? '');
        $duracao      = trim($_POST['duracao'] ?? '');
        $linkExterno  = trim($_POST['link_externo'] ?? '');
        $retornoPodcast = $podcastId > 0 ? '?podcast_id=' . $podcastId : '';

        $destinoErro = $id > 0
            ? 'cadastro_episodio.php?edit_id=' . $id
            : 'cadastro_episodio.php' . $retornoPodcast;

        if ($podcastId < 1 || $titulo === '' || tamanhoTexto($titulo) > 100) {
            definirFlash('error', 'Selecione um podcast e informe o título do episódio (máximo de 100 caracteres).');
            redirecionar($destinoErro);
        }
        if ($numero !== false && $numero !== null && $numero < 1) {
            definirFlash('error', 'O número do episódio deve ser maior que zero.');
            redirecionar($destinoErro);
        }
        if ($temporada !== false && $temporada !== null && $temporada < 1) {
            definirFlash('error', 'A temporada deve ser maior que zero.');
            redirecionar($destinoErro);
        }
        if (tamanhoTexto($descricao) > 2000) {
            definirFlash('error', 'A descrição deve ter no máximo 2000 caracteres.');
            redirecionar($destinoErro);
        }
        if ($dataPublicacao !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataPublicacao)) {
            definirFlash('error', 'Data de publicação inválida. Use o formato AAAA-MM-DD.');
            redirecionar($destinoErro);
        }
        if ($duracao !== '' && !preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $duracao)) {
            definirFlash('error', 'Duração inválida. Use o formato MM:SS ou HH:MM:SS.');
            redirecionar($destinoErro);
        }
        if ($linkExterno !== '' && !validarLinkEpisodio($linkExterno)) {
            definirFlash('error', 'Insira um link válido de uma plataforma de áudio/vídeo suportada (YouTube, Spotify, SoundCloud, etc.).');
            redirecionar($destinoErro);
        }

        $stmt = $conn->prepare('SELECT id FROM podcasts WHERE id = ?');
        $stmt->bind_param('i', $podcastId);
        $stmt->execute();
        $podcastExiste = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$podcastExiste) {
            definirFlash('error', 'O podcast selecionado não existe.');
            redirecionar($destinoErro);
        }

        $episodioAtual = null;
        if ($id > 0) {
            $stmt = $conn->prepare('SELECT imagem_capa FROM episodios WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $episodioAtual = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$episodioAtual) {
                definirFlash('error', 'Episódio não encontrado para edição.');
                redirecionar('cadastro_episodio.php');
            }
        }

        $upload = salvarImagem($_FILES['imagem_capa'] ?? []);
        if ($upload['erro']) {
            definirFlash('error', $upload['erro']);
            redirecionar($destinoErro);
        }

        $imagemNova = $upload['caminho'];
        $imagemFinal = $imagemNova ?: ($episodioAtual['imagem_capa'] ?? null);

        $numeroFinal = ($numero !== false && $numero !== null) ? $numero : null;
        $temporadaFinal = ($temporada !== false && $temporada !== null) ? $temporada : null;
        $dataFinal = ($dataPublicacao !== '') ? $dataPublicacao : null;
        $duracaoFinal = ($duracao !== '') ? $duracao : null;
        $linkFinal = ($linkExterno !== '') ? $linkExterno : null;

        try {
            if ($id > 0) {
                $stmt = $conn->prepare(
                    'UPDATE episodios
                     SET podcast_id = ?, titulo = ?, numero = ?, temporada = ?, descricao = ?, data_publicacao = ?, duracao = ?, link_externo = ?, imagem_capa = ?
                     WHERE id = ?'
                );
                $stmt->bind_param('issiissssi', $podcastId, $titulo, $numeroFinal, $temporadaFinal, $descricao, $dataFinal, $duracaoFinal, $linkFinal, $imagemFinal, $id);
                $mensagem = 'Episódio atualizado com sucesso.';
            } else {
                $stmt = $conn->prepare(
                    'INSERT INTO episodios (podcast_id, titulo, numero, temporada, descricao, data_publicacao, duracao, link_externo, imagem_capa)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->bind_param('issiissss', $podcastId, $titulo, $numeroFinal, $temporadaFinal, $descricao, $dataFinal, $duracaoFinal, $linkFinal, $imagemFinal);
                $mensagem = 'Episódio cadastrado com sucesso.';
            }
            $stmt->execute();
            $stmt->close();

            if ($imagemNova && !empty($episodioAtual['imagem_capa'])) {
                apagarImagem($episodioAtual['imagem_capa']);
            }
            definirFlash('success', $mensagem);
            redirecionar('cadastro_episodio.php?podcast_id=' . $podcastId);
        } catch (mysqli_sql_exception $e) {
            if ($imagemNova) {
                apagarImagem($imagemNova);
            }
            definirFlash('error', 'Não foi possível salvar o episódio. Confira os dados e tente novamente.');
            redirecionar($destinoErro);
        }
    }
}

$episodioEdicao = null;
if (isset($_GET['edit_id'])) {
    $idEdicao = filter_input(INPUT_GET, 'edit_id', FILTER_VALIDATE_INT) ?: 0;
    if ($idEdicao > 0) {
        $stmt = $conn->prepare('SELECT * FROM episodios WHERE id = ?');
        $stmt->bind_param('i', $idEdicao);
        $stmt->execute();
        $episodioEdicao = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
    if (!$episodioEdicao) {
        definirFlash('error', 'Episódio não encontrado.');
        redirecionar('cadastro_episodio.php');
    }
}

$podcasts = $conn->query('SELECT id, nome, podcaster FROM podcasts ORDER BY nome');
$podcastSelecionado = (int)($_GET['podcast_id'] ?? ($episodioEdicao['podcast_id'] ?? 0));
if ($episodioEdicao) {
    $podcastSelecionado = (int)$episodioEdicao['podcast_id'];
}

if ($podcastSelecionado > 0) {
    $stmt = $conn->prepare(
        'SELECT e.*, p.nome AS podcast_nome, p.podcaster AS podcast_podcaster
         FROM episodios e INNER JOIN podcasts p ON p.id = e.podcast_id
         WHERE e.podcast_id = ? ORDER BY e.temporada, e.numero, e.titulo'
    );
    $stmt->bind_param('i', $podcastSelecionado);
    $stmt->execute();
    $episodios = $stmt->get_result();
    $stmt->close();
} else {
    $episodios = $conn->query(
        'SELECT e.*, p.nome AS podcast_nome, p.podcaster AS podcast_podcaster
         FROM episodios e INNER JOIN podcasts p ON p.id = e.podcast_id
         ORDER BY p.nome, e.temporada, e.numero, e.titulo'
    );
}
$flash = obterFlash();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $episodioEdicao ? 'Editar Episódio' : 'Novo Episódio' ?> — PodCast Hub</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <div class="page-header-bar">
        <h2><?= $episodioEdicao ? '✏️ Editar Episódio' : '🎧 Cadastrar Episódios' ?></h2>
        <div class="header-actions">
            <a href="cadastro_podcast.php" class="btn-back">⬅ Voltar para Podcasts</a>
            <a href="index.php" class="btn-back">Menu</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="message <?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
    <?php endif; ?>

    <?php if ($podcasts->num_rows === 0): ?>
        <div class="message error">Cadastre pelo menos um podcast antes de adicionar episódios.</div>
        <a href="cadastro_podcast.php" class="btn-primary">Cadastrar primeiro podcast</a>
    <?php else: ?>
    <form method="post" action="cadastro_episodio.php" enctype="multipart/form-data">
        <?= campoCSRF() ?>
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= e($episodioEdicao['id'] ?? '') ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="podcast_id">Podcast <span class="required">*</span></label>
                <select name="podcast_id" id="podcast_id" required>
                    <option value="">Selecione um podcast</option>
                    <?php
                    $podcasts->data_seek(0);
                    while ($podcast = $podcasts->fetch_assoc()):
                    ?>
                        <option value="<?= (int)$podcast['id'] ?>" <?= $podcastSelecionado === (int)$podcast['id'] ? 'selected' : '' ?>>
                            <?= e($podcast['nome']) ?> (<?= e($podcast['podcaster']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="titulo">Título do Episódio <span class="required">*</span></label>
                <input type="text" id="titulo" name="titulo" maxlength="100" required
                       value="<?= e($episodioEdicao['titulo'] ?? '') ?>" placeholder="Ex: Episódio 1 - Introdução…">
            </div>
            <div class="form-group">
                <label for="numero">Número do Episódio</label>
                <input type="number" id="numero" name="numero" min="1" step="1"
                       value="<?= e($episodioEdicao['numero'] ?? '') ?>" placeholder="Ex: 1, 2, 3…">
            </div>
            <div class="form-group">
                <label for="temporada">Temporada</label>
                <input type="number" id="temporada" name="temporada" min="1" step="1"
                       value="<?= e($episodioEdicao['temporada'] ?? '') ?>" placeholder="Ex: 1, 2, 3…">
            </div>
            <div class="form-group full">
                <label for="descricao">Descrição / Sinopse</label>
                <textarea id="descricao" name="descricao" maxlength="2000" rows="4"
                          placeholder="Descreva o conteúdo do episódio (opcional)…"><?= e($episodioEdicao['descricao'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="data_publicacao">Data de Publicação</label>
                <input type="date" id="data_publicacao" name="data_publicacao"
                       value="<?= e($episodioEdicao['data_publicacao'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="duracao">Duração</label>
                <input type="text" id="duracao" name="duracao" maxlength="20"
                       value="<?= e($episodioEdicao['duracao'] ?? '') ?>" placeholder="Ex: 45:30 ou 1:20:15">
                <small>Formato MM:SS ou HH:MM:SS</small>
            </div>
            <div class="form-group">
                <label for="link_externo">Link Externo do Episódio</label>
                <input type="url" id="link_externo" name="link_externo"
                       value="<?= e($episodioEdicao['link_externo'] ?? '') ?>"
                       placeholder="https://www.youtube.com/watch?v=… ou https://open.spotify.com/episode/…">
                <small>YouTube, Spotify, SoundCloud, Apple Podcasts, etc.</small>
            </div>
            <div class="form-group">
                <label for="imagem_capa">Capa do Episódio</label>
                <input type="file" id="imagem_capa" name="imagem_capa" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                <small>JPG ou PNG · Máximo 5 MB · Redimensionamento automático para até 300 × 300 px.</small>
                <?php if (!empty($episodioEdicao['imagem_capa'])): ?>
                    <div class="current-image">
                        <img src="<?= e($episodioEdicao['imagem_capa']) ?>" alt="Capa atual">
                        <small>Capa atual. Deixe o campo vazio para mantê-la.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= $episodioEdicao ? '💾 Salvar Alterações' : '➕ Cadastrar Episódio' ?></button>
            <?php if ($episodioEdicao): ?>
                <a href="cadastro_episodio.php<?= $podcastSelecionado ? '?podcast_id=' . $podcastSelecionado : '' ?>" class="btn-back">Cancelar edição</a>
            <?php endif; ?>
        </div>
    </form>
    <?php endif; ?>

    <div class="filter-toolbar">
        <form method="get" action="cadastro_episodio.php" class="artist-filter-form">
            <label for="filtro_podcast">Exibir episódios de</label>
            <select name="podcast_id" id="filtro_podcast" onchange="this.form.submit()">
                <option value="">Todos os podcasts</option>
                <?php
                $podcasts->data_seek(0);
                while ($podcast = $podcasts->fetch_assoc()):
                ?>
                    <option value="<?= (int)$podcast['id'] ?>" <?= $podcastSelecionado === (int)$podcast['id'] ? 'selected' : '' ?>>
                        <?= e($podcast['nome']) ?> (<?= e($podcast['podcaster']) ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </form>
    </div>

    <h3>🎧 Episódios Cadastrados</h3>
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
                                <form method="post" action="cadastro_episodio.php" class="inline-form" onsubmit="return confirm('Excluir <?= e($episodio['titulo']) ?>?');">
                                    <?= campoCSRF() ?>
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= (int)$episodio['id'] ?>">
                                    <input type="hidden" name="podcast_id" value="<?= (int)$episodio['podcast_id'] ?>">
                                    <button type="submit" class="btn-delete">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="9" class="empty-cell">Nenhum episódio encontrado para este filtro.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>