<?php
require_once __DIR__ . '/includes/header.php';

$prefill = null;
if (isset($_GET['agendamento_id'])) {
    $stmt = db()->prepare('SELECT * FROM agendamentos WHERE id = ?');
    $stmt->execute([(int)$_GET['agendamento_id']]);
    $prefill = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $acao = $_POST['acao'] ?? 'salvar';
    if ($acao === 'cancelar') {
        $id = (int)($_POST['id'] ?? 0);
        db()->prepare("UPDATE coletas SET status='CANCELADA', observacoes=CONCAT(COALESCE(observacoes,''), '\nCancelada em ', NOW()) WHERE id=?")->execute([$id]);
        flash('success', 'Coleta cancelada.');
        redirect('/coletas.php');
    }

    $materialIds = $_POST['material_id'] ?? [];
    $pesos = $_POST['peso_kg'] ?? [];
    $valores = $_POST['valor_kg'] ?? [];
    $obsItens = $_POST['item_observacoes'] ?? [];

    $itens = [];
    $totalKg = 0.0;
    $valorTotal = 0.0;
    foreach ($materialIds as $idx => $materialId) {
        $materialId = (int)$materialId;
        $peso = (float)str_replace(',', '.', (string)($pesos[$idx] ?? 0));
        $valorKg = (float)str_replace(',', '.', (string)($valores[$idx] ?? 0));
        if ($materialId <= 0 || $peso <= 0) {
            continue;
        }
        $linhaValor = $peso * $valorKg;
        $itens[] = [$materialId, $peso, $valorKg, $linhaValor, trim($obsItens[$idx] ?? '')];
        $totalKg += $peso;
        $valorTotal += $linhaValor;
    }

    if (!$itens) {
        flash('danger', 'Informe pelo menos um material com peso maior que zero.');
        redirect('/coletas.php?nova=1');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $agendamentoId = (int)($_POST['agendamento_id'] ?? 0) ?: null;
        $geradorId = (int)($_POST['gerador_id'] ?? 0) ?: null;
        $pontoId = (int)($_POST['ponto_coleta_id'] ?? 0) ?: null;
        $rotaId = (int)($_POST['rota_id'] ?? 0) ?: null;
        $stmt = $pdo->prepare('INSERT INTO coletas (agendamento_id, gerador_id, ponto_coleta_id, rota_id, data_coleta, responsavel, observacoes, total_kg, valor_estimado, criado_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $agendamentoId,
            $geradorId,
            $pontoId,
            $rotaId,
            $_POST['data_coleta'] ?? date('Y-m-d'),
            trim($_POST['responsavel'] ?? ''),
            trim($_POST['observacoes'] ?? ''),
            $totalKg,
            $valorTotal,
            (int)$usuario['id'],
        ]);
        $coletaId = (int)$pdo->lastInsertId();
        $stmtItem = $pdo->prepare('INSERT INTO coleta_itens (coleta_id, material_id, peso_kg, valor_kg, valor_total, observacoes) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($itens as [$materialId, $peso, $valorKg, $linhaValor, $obs]) {
            $stmtItem->execute([$coletaId, $materialId, $peso, $valorKg, $linhaValor, $obs]);
        }
        if ($agendamentoId) {
            $pdo->prepare("UPDATE agendamentos SET status='COLETADO' WHERE id=?")->execute([$agendamentoId]);
        }
        if ($valorTotal > 0) {
            $pdo->prepare('INSERT INTO financeiro_movimentacoes (tipo, descricao, data_movimento, valor, coleta_id, status) VALUES (?, ?, ?, ?, ?, ?)')->execute(['ENTRADA', 'Valor estimado da coleta #' . $coletaId, $_POST['data_coleta'] ?? date('Y-m-d'), $valorTotal, $coletaId, 'PENDENTE']);
        }
        $pdo->commit();
        flash('success', 'Coleta registrada com sucesso. Total: ' . kg($totalKg) . '.');
        redirect('/coletas_ver.php?id=' . $coletaId);
    } catch (Throwable $e) {
        $pdo->rollBack();
        flash('danger', 'Erro ao registrar coleta: ' . $e->getMessage());
        redirect('/coletas.php?nova=1');
    }
}

$geradores = db()->query('SELECT id, nome FROM geradores WHERE ativo=1 ORDER BY nome')->fetchAll();
$pontos = db()->query('SELECT id, nome FROM pontos_coleta WHERE ativo=1 ORDER BY nome')->fetchAll();
$rotas = db()->query('SELECT id, nome FROM rotas WHERE ativo=1 ORDER BY nome')->fetchAll();
$materiais = db()->query('SELECT id, nome, valor_referencia_kg FROM materiais WHERE ativo=1 ORDER BY nome')->fetchAll();
$stmt = db()->query("SELECT c.*, g.nome AS gerador, p.nome AS ponto, r.nome AS rota FROM coletas c LEFT JOIN geradores g ON g.id=c.gerador_id LEFT JOIN pontos_coleta p ON p.id=c.ponto_coleta_id LEFT JOIN rotas r ON r.id=c.rota_id ORDER BY c.data_coleta DESC, c.id DESC LIMIT 200");
$coletas = $stmt->fetchAll();
$mostrarForm = isset($_GET['nova']) || isset($_GET['agendamento_id']);
?>
<div class="page-title"><div><h1>Coletas e pesagens</h1><p>Registre materiais coletados, peso por item, valor estimado e origem da coleta.</p></div><a class="btn" href="coletas.php?nova=1">+ Nova coleta</a></div>
<?php if ($mostrarForm): ?>
<form class="card" method="post" style="margin-bottom:16px">
  <?= csrf_field() ?>
  <input type="hidden" name="agendamento_id" value="<?= (int)($prefill['id'] ?? 0) ?>">
  <h2>Registrar coleta</h2>
  <div class="form-grid">
    <label>Gerador<select name="gerador_id"><option value="">Sem gerador</option><?php foreach ($geradores as $g): ?><option value="<?= (int)$g['id'] ?>" <?= (int)($prefill['gerador_id'] ?? 0)===(int)$g['id']?'selected':'' ?>><?= h($g['nome']) ?></option><?php endforeach; ?></select></label>
    <label>Ponto de coleta<select name="ponto_coleta_id"><option value="">Sem ponto</option><?php foreach ($pontos as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (int)($prefill['ponto_coleta_id'] ?? 0)===(int)$p['id']?'selected':'' ?>><?= h($p['nome']) ?></option><?php endforeach; ?></select></label>
    <label>Rota<select name="rota_id"><option value="">Sem rota</option><?php foreach ($rotas as $r): ?><option value="<?= (int)$r['id'] ?>" <?= (int)($prefill['rota_id'] ?? 0)===(int)$r['id']?'selected':'' ?>><?= h($r['nome']) ?></option><?php endforeach; ?></select></label>
    <label>Data da coleta<input type="date" name="data_coleta" required value="<?= h(date('Y-m-d')) ?>"></label>
    <label>Responsável<input name="responsavel" value="<?= h($usuario['nome']) ?>"></label>
    <label class="full">Observações<textarea name="observacoes" placeholder="Condição dos resíduos, intercorrências ou observações operacionais"></textarea></label>
  </div>
  <h3>Materiais coletados</h3>
  <div data-item-list>
    <div class="item-row">
      <label>Material<select name="material_id[]" required><option value="">Selecione</option><?php foreach ($materiais as $m): ?><option value="<?= (int)$m['id'] ?>" data-valor="<?= h((string)$m['valor_referencia_kg']) ?>"><?= h($m['nome']) ?> - <?= brl((float)$m['valor_referencia_kg']) ?>/kg</option><?php endforeach; ?></select></label>
      <label>Peso kg<input name="peso_kg[]" type="number" step="0.001" min="0" required></label>
      <label>Valor/kg<input name="valor_kg[]" type="number" step="0.01" min="0" value="0.00"></label>
      <label>Obs.<input name="item_observacoes[]" placeholder="Opcional"></label>
      <button class="btn btn-danger btn-sm" type="button" data-remove-item>Remover</button>
    </div>
  </div>
  <template data-item-template>
    <div class="item-row">
      <label>Material<select name="material_id[]" required><option value="">Selecione</option><?php foreach ($materiais as $m): ?><option value="<?= (int)$m['id'] ?>" data-valor="<?= h((string)$m['valor_referencia_kg']) ?>"><?= h($m['nome']) ?> - <?= brl((float)$m['valor_referencia_kg']) ?>/kg</option><?php endforeach; ?></select></label>
      <label>Peso kg<input name="peso_kg[]" type="number" step="0.001" min="0" required></label>
      <label>Valor/kg<input name="valor_kg[]" type="number" step="0.01" min="0" value="0.00"></label>
      <label>Obs.<input name="item_observacoes[]" placeholder="Opcional"></label>
      <button class="btn btn-danger btn-sm" type="button" data-remove-item>Remover</button>
    </div>
  </template>
  <div class="actions"><button class="btn btn-secondary" type="button" data-add-item>+ Adicionar material</button><button class="btn" type="submit">Salvar coleta</button><a class="btn btn-ghost" href="coletas.php">Cancelar</a></div>
</form>
<?php endif; ?>
<div class="card"><h2>Coletas registradas</h2><?php if (!$coletas): ?><div class="empty">Nenhuma coleta registrada.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Data</th><th>Origem</th><th>Rota</th><th>Total</th><th>Valor</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach ($coletas as $c): ?><tr><td><?= data_br($c['data_coleta']) ?><br><small>#<?= (int)$c['id'] ?></small></td><td><strong><?= h($c['gerador'] ?: $c['ponto'] ?: '-') ?></strong></td><td><?= h($c['rota'] ?: '-') ?></td><td><?= kg((float)$c['total_kg']) ?></td><td><?= brl((float)$c['valor_estimado']) ?></td><td><?= status_badge($c['status']) ?></td><td class="actions"><a class="btn btn-sm btn-secondary" href="coletas_ver.php?id=<?= (int)$c['id'] ?>">Ver</a><?php if ($c['status'] !== 'CANCELADA'): ?><form method="post" onsubmit="return confirm('Cancelar esta coleta?')"><?= csrf_field() ?><input type="hidden" name="acao" value="cancelar"><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Cancelar</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
