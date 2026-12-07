<?php
require_once __DIR__ . '/valida_sessao.php';
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        definirFlash('error', 'Sua sessão expirou. Atualize a página e tente novamente.');
        redirecionar('cadastro_podcast.php');
    }

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'excluir') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        if ($id < 1) {
            definirFlash('error', 'Podcast inválido.');
            redirecionar('cadastro_podcast.php');
        }

        $stmt = $conn->prepare('SELECT imagem FROM podcasts WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $podcastExcluir = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$podcastExcluir) {
            definirFlash('error', 'Podcast não encontrado.');
            redirecionar('cadastro_podcast.php');
        }

        $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM episodios WHERE podcast_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $totalVinculados = (int)$stmt->get_result()->fetch_assoc()['total'];
        $stmt->close();

        if ($totalVinculados > 0) {
            definirFlash('error', 'Este podcast possui episódios cadastrados. Exclua ou transfira os episódios antes de remover o podcast.');
            redirecionar('cadastro_podcast.php');
        }

        $stmt = $conn->prepare('DELETE FROM podcasts WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        apagarImagem($podcastExcluir['imagem']);
        definirFlash('success', 'Podcast excluído com sucesso.');
        redirecionar('cadastro_podcast.php');
    }

    if ($acao === 'salvar') {
        $id       = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
        $nome     = trim($_POST['nome'] ?? '');
        $podcaster = trim($_POST['podcaster'] ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $plataforma = trim($_POST['plataforma'] ?? '');

        if ($nome === '' || tamanhoTexto($nome) > 100) {
            definirFlash('error', 'Informe o nome do podcast (máximo de 100 caracteres).');
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }
        if ($podcaster === '' || tamanhoTexto($podcaster) > 100) {
            definirFlash('error', 'Informe o nome do podcaster (máximo de 100 caracteres).');
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }
        if (tamanhoTexto($descricao) > 1000) {
            definirFlash('error', 'A descrição deve ter no máximo 1000 caracteres.');
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }
        if (tamanhoTexto($categoria) > 50 || tamanhoTexto($plataforma) > 50) {
            definirFlash('error', 'Categoria e plataforma devem ter no máximo 50 caracteres.');
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }

        $podcastAtual = null;
        if ($id > 0) {
            $stmt = $conn->prepare('SELECT imagem FROM podcasts WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $podcastAtual = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$podcastAtual) {
                definirFlash('error', 'Podcast não encontrado para edição.');
                redirecionar('cadastro_podcast.php');
            }
        }

        $upload = salvarImagem($_FILES['imagem'] ?? []);
        if ($upload['erro']) {
            definirFlash('error', $upload['erro']);
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }

        $imagemNova = $upload['caminho'];
        $imagemFinal = $imagemNova ?: ($podcastAtual['imagem'] ?? null);

        try {
            if ($id > 0) {
                $stmt = $conn->prepare('UPDATE podcasts SET nome = ?, podcaster = ?, descricao = ?, categoria = ?, plataforma = ?, imagem = ? WHERE id = ?');
                $stmt->bind_param('ssssssi', $nome, $podcaster, $descricao, $categoria, $plataforma, $imagemFinal, $id);
                $mensagem = 'Podcast atualizado com sucesso.';
            } else {
                $stmt = $conn->prepare('INSERT INTO podcasts (nome, podcaster, descricao, categoria, plataforma, imagem) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('ssssss', $nome, $podcaster, $descricao, $categoria, $plataforma, $imagemFinal);
                $mensagem = 'Podcast cadastrado com sucesso.';
            }
            $stmt->execute();
            $stmt->close();

            if ($imagemNova && !empty($podcastAtual['imagem'])) {
                apagarImagem($podcastAtual['imagem']);
            }
            definirFlash('success', $mensagem);
            redirecionar('cadastro_podcast.php');
        } catch (mysqli_sql_exception $e) {
            if ($imagemNova) {
                apagarImagem($imagemNova);
            }
            definirFlash('error', 'Não foi possível salvar o podcast. Confira os dados e tente novamente.');
            redirecionar($id ? 'cadastro_podcast.php?edit_id=' . $id : 'cadastro_podcast.php');
        }
    }
}

$podcastEdicao = null;
if (isset($_GET['edit_id'])) {
    $idEdicao = filter_input(INPUT_GET, 'edit_id', FILTER_VALIDATE_INT) ?: 0;
    if ($idEdicao > 0) {
        $stmt = $conn->prepare('SELECT * FROM podcasts WHERE id = ?');
        $stmt->bind_param('i', $idEdicao);
        $stmt->execute();
        $podcastEdicao = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
    if (!$podcastEdicao) {
        definirFlash('error', 'Podcast não encontrado.');
        redirecionar('cadastro_podcast.php');
    }
}

$podcasts = $conn->query(
    'SELECT p.*, (SELECT COUNT(*) FROM episodios e WHERE e.podcast_id = p.id) AS total_episodios
     FROM podcasts p ORDER BY p.nome'
);
$flash = obterFlash();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $podcastEdicao ? 'Editar Podcast' : 'Novo Podcast' ?> — PodCast Hub</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <div class="page-header-bar">
        <h2><?= $podcastEdicao ? '✏️ Editar Podcast' : '🎙️ Gerenciar Podcasts' ?></h2>
        <div class="header-actions">
            <a href="index.php" class="btn-back">⬅ Voltar ao Menu</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="message <?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
    <?php endif; ?>

    <form method="post" action="cadastro_podcast.php" enctype="multipart/form-data">
        <?= campoCSRF() ?>
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= e($podcastEdicao['id'] ?? '') ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="nome">Nome do Podcast <span class="required">*</span></label>
                <input type="text" id="nome" name="nome" maxlength="100" required
                       value="<?= e($podcastEdicao['nome'] ?? '') ?>" placeholder="Ex: Flow, Nerdcast, Podpah…">
            </div>
            <div class="form-group">
                <label for="podcaster">Podcaster / Apresentador <span class="required">*</span></label>
                <input type="text" id="podcaster" name="podcaster" maxlength="100" required
                       value="<?= e($podcastEdicao['podcaster'] ?? '') ?>" placeholder="Ex: Igor 3K, Azaghal, Mítico…">
            </div>
            <div class="form-group full">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" maxlength="1000" rows="4"
                          placeholder="Descreva sobre o que é o podcast (opcional)…"><?= e($podcastEdicao['descricao'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <input type="text" id="categoria" name="categoria" maxlength="50"
                       value="<?= e($podcastEdicao['categoria'] ?? '') ?>" placeholder="Ex: Tecnologia, Entretenimento, Educação…">
            </div>
            <div class="form-group">
                <label for="plataforma">Plataforma Principal</label>
                <input type="text" id="plataforma" name="plataforma" maxlength="50"
                       value="<?= e($podcastEdicao['plataforma'] ?? '') ?>" placeholder="Ex: Spotify, YouTube, Apple Podcasts…">
            </div>
            <div class="form-group">
                <label for="imagem">Capa do Podcast</label>
                <input type="file" id="imagem" name="imagem" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                <small>JPG ou PNG · Máximo 5 MB · A imagem será redimensionada para até 300 × 300 px.</small>
                <?php if (!empty($podcastEdicao['imagem'])): ?>
                    <div class="current-image">
                        <img src="<?= e($podcastEdicao['imagem']) ?>" alt="Capa atual de <?= e($podcastEdicao['nome']) ?>">
                        <small>Capa atual. Deixe o campo vazio para mantê-la.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary"><?= $podcastEdicao ? '💾 Salvar Alterações' : '➕ Cadastrar Podcast' ?></button>
            <?php if ($podcastEdicao): ?>
                <a href="cadastro_podcast.php" class="btn-back">Cancelar edição</a>
            <?php endif; ?>
        </div>
    </form>

    <h3>📋 Podcasts Cadastrados</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr><th class="col-foto">Capa</th><th>Nome</th><th>Podcaster</th><th>Categoria</th><th>Plataforma</th><th>Episódios</th><th class="col-acoes">Ações</th></tr>
            </thead>
            <tbody>
            <?php if ($podcasts->num_rows > 0): ?>
                <?php while ($podcast = $podcasts->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if (!empty($podcast['imagem'])): ?>
                                <img src="<?= e($podcast['imagem']) ?>" alt="Capa de <?= e($podcast['nome']) ?>" class="table-thumbnail" loading="lazy">
                            <?php else: ?>
                                <div class="no-image">Sem<br>capa</div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($podcast['nome']) ?></td>
                        <td><?= e($podcast['podcaster']) ?></td>
                        <td><?= e($podcast['categoria']) ?: '—' ?></td>
                        <td><?= e($podcast['plataforma']) ?: '—' ?></td>
                        <td><?= (int)$podcast['total_episodios'] ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="cadastro_podcast.php?edit_id=<?= (int)$podcast['id'] ?>" class="btn-edit">✏️ Editar</a>
                                <a href="cadastro_episodio.php?podcast_id=<?= (int)$podcast['id'] ?>" class="btn-music">🎧 Episódios</a>
                                <form method="post" action="cadastro_podcast.php" class="inline-form" onsubmit="return confirm('Excluir <?= e($podcast['nome']) ?>?');">
                                    <?= campoCSRF() ?>
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= (int)$podcast['id'] ?>">
                                    <button type="submit" class="btn-delete" <?= (int)$podcast['total_episodios'] > 0 ? 'disabled title="Exclua primeiro os episódios vinculados."' : '' ?>>🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="empty-cell">Nenhum podcast cadastrado ainda.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>