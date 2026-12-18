<?php
require_once __DIR__ . '/includes/header.php';
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM rotas WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['acao'] ?? '') === 'toggle') {
        db()->prepare('UPDATE rotas SET ativo = 1 - ativo WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('success', 'Status da rota atualizado.');
        redirect('/rotas.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $dados = [trim($_POST['nome'] ?? ''), $_POST['dia_semana'] ?? 'EVENTUAL', trim($_POST['bairros'] ?? ''), trim($_POST['responsavel'] ?? ''), trim($_POST['observacoes'] ?? '')];
    if ($dados[0] === '') { flash('danger', 'Informe o nome da rota.'); redirect('/rotas.php'); }
    if ($id > 0) {
        db()->prepare('UPDATE rotas SET nome=?, dia_semana=?, bairros=?, responsavel=?, observacoes=? WHERE id=?')->execute([...$dados, $id]);
        flash('success', 'Rota atualizada com sucesso.');
    } else {
        db()->prepare('INSERT INTO rotas (nome, dia_semana, bairros, responsavel, observacoes) VALUES (?, ?, ?, ?, ?)')->execute($dados);
        flash('success', 'Rota cadastrada com sucesso.');
    }
    redirect('/rotas.php');
}
$rotas = db()->query('SELECT * FROM rotas ORDER BY ativo DESC, nome ASC')->fetchAll();
$dias = ['SEGUNDA','TERCA','QUARTA','QUINTA','SEXTA','SABADO','DOMINGO','EVENTUAL'];
?>
<div class="page-title"><div><h1>Rotas de coleta</h1><p>Organize os bairros atendidos, responsáveis e dias fixos de operação.</p></div></div>
<div class="grid grid-2">
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><h2><?= $edit ? 'Editar rota' : 'Nova rota' ?></h2><div class="form-grid">
<label>Nome<input name="nome" required value="<?= h($edit['nome'] ?? '') ?>" placeholder="Ex: Rota Centro"></label>
<label>Dia da semana<select name="dia_semana"><?php foreach ($dias as $d): ?><option value="<?= h($d) ?>" <?= ($edit['dia_semana'] ?? '') === $d ? 'selected' : '' ?>><?= h($d) ?></option><?php endforeach; ?></select></label>
<label>Responsável<input name="responsavel" value="<?= h($edit['responsavel'] ?? '') ?>"></label>
<label class="full">Bairros<textarea name="bairros" placeholder="Liste os bairros ou pontos atendidos"><?= h($edit['bairros'] ?? '') ?></textarea></label>
<label class="full">Observações<textarea name="observacoes"><?= h($edit['observacoes'] ?? '') ?></textarea></label></div><br><button class="btn" type="submit">Salvar rota</button> <?php if ($edit): ?><a class="btn btn-ghost" href="rotas.php">Cancelar</a><?php endif; ?></form>
<div class="card"><h2>Rotas cadastradas</h2><div class="table-wrap"><table><thead><tr><th>Rota</th><th>Dia</th><th>Responsável</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach ($rotas as $r): ?><tr><td><strong><?= h($r['nome']) ?></strong><br><small><?= h(mb_strimwidth((string)$r['bairros'],0,80,'...')) ?></small></td><td><?= h($r['dia_semana']) ?></td><td><?= h($r['responsavel'] ?: '-') ?></td><td><?= $r['ativo'] ? '<span class="badge badge-success">Ativa</span>' : '<span class="badge badge-danger">Inativa</span>' ?></td><td class="actions"><a class="btn btn-sm btn-secondary" href="rotas.php?edit=<?= (int)$r['id'] ?>">Editar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit"><?= $r['ativo'] ? 'Inativar' : 'Ativar' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
