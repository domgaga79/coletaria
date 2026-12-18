<?php
require_once __DIR__ . '/includes/header.php';
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM pontos_coleta WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['acao'] ?? '') === 'toggle') {
        db()->prepare('UPDATE pontos_coleta SET ativo = 1 - ativo WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('success', 'Status do ponto atualizado.');
        redirect('/pontos_coleta.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $dados = [$_POST['tipo'] ?? 'PEV', trim($_POST['nome'] ?? ''), trim($_POST['endereco'] ?? ''), trim($_POST['bairro'] ?? ''), trim($_POST['cidade'] ?? ''), trim($_POST['responsavel'] ?? ''), trim($_POST['telefone'] ?? ''), trim($_POST['latitude'] ?? ''), trim($_POST['longitude'] ?? ''), trim($_POST['observacoes'] ?? '')];
    if ($dados[1] === '') { flash('danger', 'Informe o nome do ponto.'); redirect('/pontos_coleta.php'); }
    if ($id > 0) {
        db()->prepare('UPDATE pontos_coleta SET tipo=?, nome=?, endereco=?, bairro=?, cidade=?, responsavel=?, telefone=?, latitude=?, longitude=?, observacoes=? WHERE id=?')->execute([...$dados, $id]);
        flash('success', 'Ponto atualizado com sucesso.');
    } else {
        db()->prepare('INSERT INTO pontos_coleta (tipo, nome, endereco, bairro, cidade, responsavel, telefone, latitude, longitude, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute($dados);
        flash('success', 'Ponto cadastrado com sucesso.');
    }
    redirect('/pontos_coleta.php');
}
$pontos = db()->query('SELECT * FROM pontos_coleta ORDER BY ativo DESC, nome ASC')->fetchAll();
$tipos = ['PEV','CONDOMINIO','ESCOLA','EMPRESA','RUA','EVENTO','OUTRO'];
?>
<div class="page-title"><div><h1>Pontos de coleta</h1><p>Controle PEVs, condomínios, escolas, empresas e pontos eventuais.</p></div></div>
<div class="grid grid-2">
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><h2><?= $edit ? 'Editar ponto' : 'Novo ponto' ?></h2><div class="form-grid">
<label>Tipo<select name="tipo"><?php foreach ($tipos as $t): ?><option value="<?= h($t) ?>" <?= ($edit['tipo'] ?? '') === $t ? 'selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?></select></label>
<label>Nome<input name="nome" required value="<?= h($edit['nome'] ?? '') ?>"></label>
<label class="full">Endereço<input name="endereco" value="<?= h($edit['endereco'] ?? '') ?>"></label>
<label>Bairro<input name="bairro" value="<?= h($edit['bairro'] ?? '') ?>"></label><label>Cidade<input name="cidade" value="<?= h($edit['cidade'] ?? ($cfg['cidade'] ?? '')) ?>"></label>
<label>Responsável<input name="responsavel" value="<?= h($edit['responsavel'] ?? '') ?>"></label><label>Telefone<input name="telefone" value="<?= h($edit['telefone'] ?? '') ?>"></label>
<label>Latitude<input name="latitude" value="<?= h($edit['latitude'] ?? '') ?>"></label><label>Longitude<input name="longitude" value="<?= h($edit['longitude'] ?? '') ?>"></label>
<label class="full">Observações<textarea name="observacoes"><?= h($edit['observacoes'] ?? '') ?></textarea></label></div><br><button class="btn" type="submit">Salvar ponto</button> <?php if ($edit): ?><a class="btn btn-ghost" href="pontos_coleta.php">Cancelar</a><?php endif; ?></form>
<div class="card"><h2>Pontos cadastrados</h2><div class="table-wrap"><table><thead><tr><th>Ponto</th><th>Local</th><th>Responsável</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach ($pontos as $p): ?><tr><td><strong><?= h($p['nome']) ?></strong><br><small><?= h($p['tipo']) ?></small></td><td><?= h($p['bairro'] ?: '-') ?><br><small><?= h($p['endereco'] ?: '') ?></small></td><td><?= h($p['responsavel'] ?: '-') ?><br><small><?= h($p['telefone'] ?: '') ?></small></td><td><?= $p['ativo'] ? '<span class="badge badge-success">Ativo</span>' : '<span class="badge badge-danger">Inativo</span>' ?></td><td class="actions"><a class="btn btn-sm btn-secondary" href="pontos_coleta.php?edit=<?= (int)$p['id'] ?>">Editar</a><a class="btn btn-sm" href="agendamentos.php?ponto_coleta_id=<?= (int)$p['id'] ?>">Agendar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit"><?= $p['ativo'] ? 'Inativar' : 'Ativar' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
