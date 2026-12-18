<?php
require_once __DIR__ . '/includes/header.php';

$inicioMes = date('Y-m-01');
$fimMes = date('Y-m-t');

function scalar_query(string $sql, array $params = []): float {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (float)($stmt->fetchColumn() ?: 0);
}

$agendados = scalar_query("SELECT COUNT(*) FROM agendamentos WHERE status IN ('AGENDADO','EM_ROTA')");
$coletasMes = scalar_query('SELECT COUNT(*) FROM coletas WHERE data_coleta BETWEEN ? AND ? AND status <> ? ', [$inicioMes, $fimMes, 'CANCELADA']);
$totalKgMes = scalar_query('SELECT COALESCE(SUM(total_kg),0) FROM coletas WHERE data_coleta BETWEEN ? AND ? AND status <> ?', [$inicioMes, $fimMes, 'CANCELADA']);
$valorMes = scalar_query('SELECT COALESCE(SUM(valor_estimado),0) FROM coletas WHERE data_coleta BETWEEN ? AND ? AND status <> ?', [$inicioMes, $fimMes, 'CANCELADA']);
$geradoresAtivos = scalar_query('SELECT COUNT(*) FROM geradores WHERE ativo = 1');
$meta = max((float)($cfg['meta_mensal_kg'] ?? 1000), 1);
$progresso = min(100, ($totalKgMes / $meta) * 100);

$stmt = db()->prepare("SELECT m.nome, SUM(i.peso_kg) AS total FROM coleta_itens i JOIN materiais m ON m.id = i.material_id JOIN coletas c ON c.id = i.coleta_id WHERE c.data_coleta BETWEEN ? AND ? AND c.status <> 'CANCELADA' GROUP BY m.id, m.nome ORDER BY total DESC LIMIT 6");
$stmt->execute([$inicioMes, $fimMes]);
$materiais = $stmt->fetchAll();

$stmt = db()->prepare("SELECT a.*, g.nome AS gerador, p.nome AS ponto, r.nome AS rota FROM agendamentos a LEFT JOIN geradores g ON g.id=a.gerador_id LEFT JOIN pontos_coleta p ON p.id=a.ponto_coleta_id LEFT JOIN rotas r ON r.id=a.rota_id WHERE a.status IN ('AGENDADO','EM_ROTA') ORDER BY a.data_agendada ASC LIMIT 8");
$stmt->execute();
$proximos = $stmt->fetchAll();
?>
<div class="page-title">
  <div>
    <h1>Dashboard operacional</h1>
    <p>Acompanhe metas, agendamentos e volume coletado no mês atual.</p>
  </div>
  <a class="btn" href="coletas.php?nova=1">+ Registrar coleta</a>
</div>

<div class="grid grid-4">
  <div class="card kpi"><div><span>Agendamentos ativos</span><strong><?= number_format($agendados, 0, ',', '.') ?></strong></div><div class="kpi-icon">📅</div></div>
  <div class="card kpi"><div><span>Coletas no mês</span><strong><?= number_format($coletasMes, 0, ',', '.') ?></strong></div><div class="kpi-icon">🚚</div></div>
  <div class="card kpi"><div><span>Volume coletado</span><strong><?= kg($totalKgMes) ?></strong></div><div class="kpi-icon">♻️</div></div>
  <div class="card kpi"><div><span>Valor estimado</span><strong><?= brl($valorMes) ?></strong></div><div class="kpi-icon">💰</div></div>
</div>

<div class="grid grid-2" style="margin-top:16px">
  <div class="card">
    <h2>Meta mensal</h2>
    <p class="help">Meta configurada: <?= kg($meta) ?>. Geradores ativos: <?= number_format($geradoresAtivos, 0, ',', '.') ?>.</p>
    <div class="progress"><span style="width:<?= h((string)$progresso) ?>%"></span></div>
    <p><strong><?= number_format($progresso, 1, ',', '.') ?>%</strong> da meta mensal alcançada.</p>
  </div>
  <div class="card">
    <h2>Materiais mais coletados no mês</h2>
    <?php if (!$materiais): ?>
      <div class="empty">Nenhuma pesagem registrada neste mês.</div>
    <?php else: ?>
      <div class="table-wrap"><table><thead><tr><th>Material</th><th>Total</th></tr></thead><tbody>
      <?php foreach ($materiais as $m): ?><tr><td><?= h($m['nome']) ?></td><td><?= kg((float)$m['total']) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-top:16px">
  <h2>Próximas coletas</h2>
  <?php if (!$proximos): ?>
    <div class="empty">Nenhum agendamento ativo. Crie um agendamento para organizar a rota.</div>
  <?php else: ?>
    <div class="table-wrap"><table><thead><tr><th>Data</th><th>Período</th><th>Origem</th><th>Rota</th><th>Status</th><th>Ação</th></tr></thead><tbody>
    <?php foreach ($proximos as $a): ?>
      <tr>
        <td><?= data_br($a['data_agendada']) ?></td>
        <td><?= periodo_label($a['periodo']) ?></td>
        <td><?= h($a['gerador'] ?: $a['ponto'] ?: 'Não informado') ?></td>
        <td><?= h($a['rota'] ?: '-') ?></td>
        <td><?= status_badge($a['status']) ?></td>
        <td><a class="btn btn-sm btn-secondary" href="coletas.php?agendamento_id=<?= (int)$a['id'] ?>">Registrar</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
