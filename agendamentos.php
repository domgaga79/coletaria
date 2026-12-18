<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $acao = $_POST['acao'] ?? 'salvar';
    if ($acao === 'status') {
        $status = $_POST['status'] ?? 'AGENDADO';
        $id = (int)($_POST['id'] ?? 0);
        db()->prepare('UPDATE agendamentos SET status=? WHERE id=?')->execute([$status, $id]);
        flash('success', 'Status do agendamento atualizado.');
        redirect('/agendamentos.php');
    }
    $geradorId = (int)($_POST['gerador_id'] ?? 0) ?: null;
    $pontoId = (int)($_POST['ponto_coleta_id'] ?? 0) ?: null;
    if (!$geradorId && !$pontoId) {
        flash('danger', 'Selecione um gerador ou um ponto de coleta.');
        redirect('/agendamentos.php');
    }
    $dados = [
        $geradorId,
        $pontoId,
        (int)($_POST['rota_id'] ?? 0) ?: null,
        $_POST['data_agendada'] ?? date('Y-m-d'),
        $_POST['periodo'] ?? 'MANHA',
        trim($_POST['observacoes'] ?? ''),
        (int)$usuario['id'],
    ];
    db()->prepare('INSERT INTO agendamentos (gerador_id, ponto_coleta_id, rota_id, data_agendada, periodo, observacoes, criado_por) VALUES (?, ?, ?, ?, ?, ?, ?)')->execute($dados);
    flash('success', 'Agendamento criado com sucesso.');
    redirect('/agendamentos.php');
}

$geradores = db()->query('SELECT id, nome FROM geradores WHERE ativo=1 ORDER BY nome')->fetchAll();
$pontos = db()->query('SELECT id, nome FROM pontos_coleta WHERE ativo=1 ORDER BY nome')->fetchAll();
$rotas = db()->query('SELECT id, nome FROM rotas WHERE ativo=1 ORDER BY nome')->fetchAll();
$status = $_GET['status'] ?? '';
$sql = "SELECT a.*, g.nome AS gerador, p.nome AS ponto, r.nome AS rota FROM agendamentos a LEFT JOIN geradores g ON g.id=a.gerador_id LEFT JOIN pontos_coleta p ON p.id=a.ponto_coleta_id LEFT JOIN rotas r ON r.id=a.rota_id WHERE 1=1";
$params = [];
if ($status !== '') { $sql .= ' AND a.status = ?'; $params[] = $status; }
$sql .= ' ORDER BY a.data_agendada DESC, a.id DESC LIMIT 200';
$stmt = db()->prepare($sql); $stmt->execute($params); $agendamentos = $stmt->fetchAll();
$preGerador = (int)($_GET['gerador_id'] ?? 0);
$prePonto = (int)($_GET['ponto_coleta_id'] ?? 0);
?>
<div class="page-title"><div><h1>Agendamentos</h1><p>Programe coletas por gerador, ponto de coleta, rota e período.</p></div><a class="btn btn-secondary" href="coletas.php?nova=1">Registrar coleta avulsa</a></div>
<div class="grid grid-2">
<form class="card" method="post"><?= csrf_field() ?><h2>Novo agendamento</h2><div class="form-grid">
<label>Gerador<select name="gerador_id"><option value="">Sem gerador</option><?php foreach ($geradores as $g): ?><option value="<?= (int)$g['id'] ?>" <?= $preGerador === (int)$g['id'] ? 'selected' : '' ?>><?= h($g['nome']) ?></option><?php endforeach; ?></select></label>
<label>Ponto de coleta<select name="ponto_coleta_id"><option value="">Sem ponto</option><?php foreach ($pontos as $p): ?><option value="<?= (int)$p['id'] ?>" <?= $prePonto === (int)$p['id'] ? 'selected' : '' ?>><?= h($p['nome']) ?></option><?php endforeach; ?></select></label>
<label>Rota<select name="rota_id"><option value="">Sem rota</option><?php foreach ($rotas as $r): ?><option value="<?= (int)$r['id'] ?>"><?= h($r['nome']) ?></option><?php endforeach; ?></select></label>
<label>Data<input type="date" name="data_agendada" required value="<?= h(date('Y-m-d')) ?>"></label>
<label>Período<select name="periodo"><option value="MANHA">Manhã</option><option value="TARDE">Tarde</option><option value="NOITE">Noite</option><option value="INTEGRAL">Integral</option></select></label>
<label class="full">Observações<textarea name="observacoes" placeholder="Orientações para a equipe de coleta"></textarea></label></div><br><button class="btn" type="submit">Salvar agendamento</button></form>
<div class="card"><form method="get" class="actions" style="margin-bottom:12px"><select name="status"><option value="">Todos os status</option><?php foreach (['AGENDADO','EM_ROTA','COLETADO','CANCELADO'] as $s): ?><option value="<?= h($s) ?>" <?= $status===$s?'selected':'' ?>><?= h($s) ?></option><?php endforeach; ?></select><button class="btn btn-secondary" type="submit">Filtrar</button><a class="btn btn-ghost" href="agendamentos.php">Limpar</a></form>
<div class="table-wrap"><table><thead><tr><th>Data</th><th>Origem</th><th>Rota</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach ($agendamentos as $a): ?><tr><td><?= data_br($a['data_agendada']) ?><br><small><?= periodo_label($a['periodo']) ?></small></td><td><strong><?= h($a['gerador'] ?: $a['ponto'] ?: '-') ?></strong></td><td><?= h($a['rota'] ?: '-') ?></td><td><?= status_badge($a['status']) ?></td><td class="actions"><a class="btn btn-sm" href="coletas.php?agendamento_id=<?= (int)$a['id'] ?>">Registrar</a><form method="post" class="actions"><?= csrf_field() ?><input type="hidden" name="acao" value="status"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><select name="status"><option value="AGENDADO">Agendado</option><option value="EM_ROTA">Em rota</option><option value="COLETADO">Coletado</option><option value="CANCELADO">Cancelado</option></select><button class="btn btn-sm btn-ghost" type="submit">OK</button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
