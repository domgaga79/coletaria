<?php
require_once __DIR__ . '/includes/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT c.*, g.nome AS gerador, p.nome AS ponto, r.nome AS rota FROM coletas c LEFT JOIN geradores g ON g.id=c.gerador_id LEFT JOIN pontos_coleta p ON p.id=c.ponto_coleta_id LEFT JOIN rotas r ON r.id=c.rota_id WHERE c.id=?");
$stmt->execute([$id]);
$coleta = $stmt->fetch();
if (!$coleta) { flash('danger', 'Coleta não encontrada.'); redirect('/coletas.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $dados = [$id, $_POST['tipo_destino'] ?? 'COOPERATIVA', trim($_POST['empresa_destino'] ?? ''), trim($_POST['documento_destino'] ?? ''), $_POST['data_destino'] ?? date('Y-m-d'), trim($_POST['comprovante'] ?? ''), trim($_POST['observacoes'] ?? '')];
    if ($dados[2] === '') { flash('danger', 'Informe a empresa ou destino final.'); redirect('/coletas_ver.php?id=' . $id); }
    db()->prepare('INSERT INTO destinacoes (coleta_id, tipo_destino, empresa_destino, documento_destino, data_destino, comprovante, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?)')->execute($dados);
    db()->prepare("UPDATE coletas SET status='DESTINADA' WHERE id=? AND status <> 'CANCELADA'")->execute([$id]);
    flash('success', 'Destinação registrada com sucesso.');
    redirect('/coletas_ver.php?id=' . $id);
}

$stmt = db()->prepare('SELECT i.*, m.nome AS material FROM coleta_itens i JOIN materiais m ON m.id=i.material_id WHERE i.coleta_id=? ORDER BY m.nome');
$stmt->execute([$id]);
$itens = $stmt->fetchAll();
$stmt = db()->prepare('SELECT * FROM destinacoes WHERE coleta_id=? ORDER BY data_destino DESC, id DESC');
$stmt->execute([$id]);
$destinos = $stmt->fetchAll();
?>
<div class="page-title"><div><h1>Coleta #<?= (int)$coleta['id'] ?></h1><p>Detalhamento da coleta, pesagens e destinação final.</p></div><a class="btn btn-ghost" href="coletas.php">Voltar</a></div>
<div class="grid grid-3">
  <div class="card kpi"><div><span>Data</span><strong><?= data_br($coleta['data_coleta']) ?></strong></div><div class="kpi-icon">📅</div></div>
  <div class="card kpi"><div><span>Total coletado</span><strong><?= kg((float)$coleta['total_kg']) ?></strong></div><div class="kpi-icon">♻️</div></div>
  <div class="card kpi"><div><span>Valor estimado</span><strong><?= brl((float)$coleta['valor_estimado']) ?></strong></div><div class="kpi-icon">💰</div></div>
</div>
<div class="grid grid-2" style="margin-top:16px">
  <div class="card"><h2>Dados da coleta</h2><p><strong>Origem:</strong> <?= h($coleta['gerador'] ?: $coleta['ponto'] ?: '-') ?></p><p><strong>Rota:</strong> <?= h($coleta['rota'] ?: '-') ?></p><p><strong>Responsável:</strong> <?= h($coleta['responsavel'] ?: '-') ?></p><p><strong>Status:</strong> <?= status_badge($coleta['status']) ?></p><p><strong>Observações:</strong><br><?= nl2br(h($coleta['observacoes'] ?: '-')) ?></p></div>
  <div class="card"><h2>Itens pesados</h2><div class="table-wrap"><table><thead><tr><th>Material</th><th>Peso</th><th>Valor/kg</th><th>Total</th></tr></thead><tbody><?php foreach ($itens as $i): ?><tr><td><?= h($i['material']) ?><br><small><?= h($i['observacoes'] ?: '') ?></small></td><td><?= kg((float)$i['peso_kg']) ?></td><td><?= brl((float)$i['valor_kg']) ?></td><td><?= brl((float)$i['valor_total']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<div class="grid grid-2" style="margin-top:16px">
  <form class="card" method="post"><?= csrf_field() ?><h2>Registrar destinação</h2><div class="form-grid"><label>Tipo<select name="tipo_destino"><option value="COOPERATIVA">Cooperativa</option><option value="RECICLADORA">Recicladora</option><option value="ATERRO">Aterro</option><option value="DOACAO">Doação</option><option value="OUTRO">Outro</option></select></label><label>Data<input type="date" name="data_destino" value="<?= h(date('Y-m-d')) ?>" required></label><label class="full">Empresa/destino<input name="empresa_destino" required placeholder="Ex: Cooperativa Parceira"></label><label>Documento<input name="documento_destino" placeholder="CNPJ ou documento"></label><label>Comprovante<input name="comprovante" placeholder="Número, link ou arquivo"></label><label class="full">Observações<textarea name="observacoes"></textarea></label></div><br><button class="btn" type="submit">Salvar destinação</button></form>
  <div class="card"><h2>Destinações registradas</h2><?php if (!$destinos): ?><div class="empty">Nenhuma destinação registrada.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Data</th><th>Destino</th><th>Tipo</th><th>Comprovante</th></tr></thead><tbody><?php foreach ($destinos as $d): ?><tr><td><?= data_br($d['data_destino']) ?></td><td><?= h($d['empresa_destino']) ?><br><small><?= h($d['documento_destino'] ?: '') ?></small></td><td><?= h($d['tipo_destino']) ?></td><td><?= h($d['comprovante'] ?: '-') ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
