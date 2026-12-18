<?php
require_once __DIR__ . '/includes/header.php';
$inicio = $_GET['inicio'] ?? date('Y-m-01');
$fim = $_GET['fim'] ?? date('Y-m-t');
$status = $_GET['status'] ?? '';
$params = [$inicio, $fim];
$statusSql = '';
if ($status !== '') { $statusSql = ' AND c.status = ?'; $params[] = $status; }

$stmt = db()->prepare("SELECT COUNT(*) AS qtd, COALESCE(SUM(total_kg),0) AS kg, COALESCE(SUM(valor_estimado),0) AS valor FROM coletas c WHERE c.data_coleta BETWEEN ? AND ? $statusSql");
$stmt->execute($params);
$resumo = $stmt->fetch();

$stmt = db()->prepare("SELECT m.nome, COALESCE(SUM(i.peso_kg),0) AS kg, COALESCE(SUM(i.valor_total),0) AS valor FROM coleta_itens i JOIN materiais m ON m.id=i.material_id JOIN coletas c ON c.id=i.coleta_id WHERE c.data_coleta BETWEEN ? AND ? $statusSql GROUP BY m.id, m.nome ORDER BY kg DESC");
$stmt->execute($params);
$porMaterial = $stmt->fetchAll();

$stmt = db()->prepare("SELECT COALESCE(g.bairro, p.bairro, 'Sem bairro') AS bairro, COUNT(c.id) AS qtd, COALESCE(SUM(c.total_kg),0) AS kg FROM coletas c LEFT JOIN geradores g ON g.id=c.gerador_id LEFT JOIN pontos_coleta p ON p.id=c.ponto_coleta_id WHERE c.data_coleta BETWEEN ? AND ? $statusSql GROUP BY bairro ORDER BY kg DESC LIMIT 20");
$stmt->execute($params);
$porBairro = $stmt->fetchAll();

$stmt = db()->prepare("SELECT c.*, g.nome AS gerador, p.nome AS ponto FROM coletas c LEFT JOIN geradores g ON g.id=c.gerador_id LEFT JOIN pontos_coleta p ON p.id=c.ponto_coleta_id WHERE c.data_coleta BETWEEN ? AND ? $statusSql ORDER BY c.data_coleta DESC, c.id DESC LIMIT 300");
$stmt->execute($params);
$coletas = $stmt->fetchAll();
?>
<div class="page-title"><div><h1>Relatórios</h1><p>Resumo operacional por período, material, bairro e coleta.</p></div><button class="btn btn-secondary" onclick="window.print()">Imprimir</button></div>
<form class="card" method="get" style="margin-bottom:16px"><div class="form-grid"><label>Início<input type="date" name="inicio" value="<?= h($inicio) ?>"></label><label>Fim<input type="date" name="fim" value="<?= h($fim) ?>"></label><label>Status<select name="status"><option value="">Todos</option><?php foreach (['REGISTRADA','DESTINADA','CANCELADA'] as $s): ?><option value="<?= h($s) ?>" <?= $status===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select></label><div style="align-self:end"><button class="btn" type="submit">Filtrar relatório</button></div></div></form>
<div class="grid grid-3"><div class="card kpi"><div><span>Coletas</span><strong><?= number_format((float)$resumo['qtd'],0,',','.') ?></strong></div><div class="kpi-icon">🚚</div></div><div class="card kpi"><div><span>Total coletado</span><strong><?= kg((float)$resumo['kg']) ?></strong></div><div class="kpi-icon">♻️</div></div><div class="card kpi"><div><span>Valor estimado</span><strong><?= brl((float)$resumo['valor']) ?></strong></div><div class="kpi-icon">💰</div></div></div>
<div class="grid grid-2" style="margin-top:16px"><div class="card"><h2>Por material</h2><?php if (!$porMaterial): ?><div class="empty">Sem dados no período.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Material</th><th>Peso</th><th>Valor estimado</th></tr></thead><tbody><?php foreach ($porMaterial as $m): ?><tr><td><?= h($m['nome']) ?></td><td><?= kg((float)$m['kg']) ?></td><td><?= brl((float)$m['valor']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div><div class="card"><h2>Por bairro</h2><?php if (!$porBairro): ?><div class="empty">Sem dados no período.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Bairro</th><th>Coletas</th><th>Peso</th></tr></thead><tbody><?php foreach ($porBairro as $b): ?><tr><td><?= h($b['bairro']) ?></td><td><?= number_format((float)$b['qtd'],0,',','.') ?></td><td><?= kg((float)$b['kg']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div></div>
<div class="card" style="margin-top:16px"><h2>Coletas do período</h2><?php if (!$coletas): ?><div class="empty">Nenhuma coleta encontrada.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Data</th><th>Origem</th><th>Total</th><th>Valor</th><th>Status</th><th></th></tr></thead><tbody><?php foreach ($coletas as $c): ?><tr><td><?= data_br($c['data_coleta']) ?></td><td><?= h($c['gerador'] ?: $c['ponto'] ?: '-') ?></td><td><?= kg((float)$c['total_kg']) ?></td><td><?= brl((float)$c['valor_estimado']) ?></td><td><?= status_badge($c['status']) ?></td><td><a class="btn btn-sm btn-secondary" href="coletas_ver.php?id=<?= (int)$c['id'] ?>">Ver</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
