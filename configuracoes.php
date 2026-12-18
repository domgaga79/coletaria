<?php
require_once __DIR__ . '/includes/header.php';
require_role(['ADMIN']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $dados = [trim($_POST['nome_sistema'] ?? 'Coletaria Express'), trim($_POST['subtitulo'] ?? ''), trim($_POST['whatsapp'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['cidade'] ?? ''), strtoupper(trim($_POST['estado'] ?? '')), trim($_POST['logo'] ?? ''), (float)str_replace(',', '.', $_POST['meta_mensal_kg'] ?? '1000')];
    $id = (int)($cfg['id'] ?? 0);
    if ($id > 0) {
        db()->prepare('UPDATE configuracoes SET nome_sistema=?, subtitulo=?, whatsapp=?, email=?, cidade=?, estado=?, logo=?, meta_mensal_kg=? WHERE id=?')->execute([...$dados, $id]);
    } else {
        db()->prepare('INSERT INTO configuracoes (nome_sistema, subtitulo, whatsapp, email, cidade, estado, logo, meta_mensal_kg) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')->execute($dados);
    }
    flash('success', 'Configurações atualizadas com sucesso.');
    redirect('/configuracoes.php');
}
?>
<div class="page-title"><div><h1>Configurações</h1><p>Personalize dados gerais, contato e meta mensal do Coletaria Express.</p></div></div>
<form class="card" method="post"><?= csrf_field() ?><div class="form-grid"><label>Nome do sistema<input name="nome_sistema" required value="<?= h($cfg['nome_sistema'] ?? 'Coletaria Express') ?>"></label><label>Subtítulo<input name="subtitulo" value="<?= h($cfg['subtitulo'] ?? '') ?>"></label><label>WhatsApp<input name="whatsapp" value="<?= h($cfg['whatsapp'] ?? '') ?>"></label><label>E-mail<input type="email" name="email" value="<?= h($cfg['email'] ?? '') ?>"></label><label>Cidade<input name="cidade" value="<?= h($cfg['cidade'] ?? '') ?>"></label><label>Estado<input name="estado" maxlength="2" value="<?= h($cfg['estado'] ?? '') ?>"></label><label class="full">Logo/URL da marca<input name="logo" value="<?= h($cfg['logo'] ?? '') ?>" placeholder="Opcional"></label><label>Meta mensal em kg<input type="number" step="0.001" min="0" name="meta_mensal_kg" value="<?= h((string)($cfg['meta_mensal_kg'] ?? 1000)) ?>"></label></div><br><button class="btn" type="submit">Salvar configurações</button></form>
<div class="card" style="margin-top:16px"><h2>Próximas evoluções recomendadas</h2><p class="help">QR Code por ponto de coleta, comprovante ambiental em PDF, integração com WhatsApp, geolocalização da rota, painel público de impacto ambiental e app do coletor.</p></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
