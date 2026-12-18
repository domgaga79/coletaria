<?php
require_once __DIR__ . '/includes/header.php';

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM geradores WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['acao'] ?? '') === 'toggle') {
        db()->prepare('UPDATE geradores SET ativo = 1 - ativo WHERE id = ?')->execute([(int)$_POST['id']]);
        flash('success', 'Status do gerador atualizado.');
        redirect('/geradores.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    $dados = [
        $_POST['tipo'] ?? 'RESIDENCIAL',
        trim($_POST['nome'] ?? ''),
        trim($_POST['documento'] ?? ''),
        trim($_POST['telefone'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['endereco'] ?? ''),
        trim($_POST['bairro'] ?? ''),
        trim($_POST['cidade'] ?? ''),
        trim($_POST['observacoes'] ?? ''),
    ];
    if ($dados[1] === '') {
        flash('danger', 'Informe o nome do gerador.');
        redirect('/geradores.php');
    }
    if ($id > 0) {
        db()->prepare('UPDATE geradores SET tipo=?, nome=?, documento=?, telefone=?, email=?, endereco=?, bairro=?, cidade=?, observacoes=? WHERE id=?')->execute([...$dados, $id]);
        flash('success', 'Gerador atualizado com sucesso.');
    } else {
        db()->prepare('INSERT INTO geradores (tipo, nome, documento, telefone, email, endereco, bairro, cidade, observacoes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')->execute($dados);
        flash('success', 'Gerador cadastrado com sucesso.');
    }
    redirect('/geradores.php');
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM geradores WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (nome LIKE ? OR bairro LIKE ? OR telefone LIKE ?)';
    $params = ["%$q%", "%$q%", "%$q%"];
}
$sql .= ' ORDER BY ativo DESC, nome ASC LIMIT 200';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$geradores = $stmt->fetchAll();
$tipos = ['RESIDENCIAL','COMERCIAL','CONDOMINIO','ESCOLA','EMPRESA','ORGAO_PUBLICO','OUTRO'];
?>
<div class="page-title"><div><h1>Geradores</h1><p>Clientes, condomínios, empresas e moradores que geram resíduos recicláveis.</p></div></div>
<div class="grid grid-2">
  <form class="card" method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <h2><?= $edit ? 'Editar gerador' : 'Novo gerador' ?></h2>
    <div class="form-grid">
      <label>Tipo<select name="tipo"><?php foreach ($tipos as $t): ?><option value="<?= h($t) ?>" <?= ($edit['tipo'] ?? '') === $t ? 'selected' : '' ?>><?= h(str_replace('_',' ', $t)) ?></option><?php endforeach; ?></select></label>
      <label>Nome<input name="nome" required value="<?= h($edit['nome'] ?? '') ?>"></label>
      <label>Documento<input name="documento" value="<?= h($edit['documento'] ?? '') ?>" placeholder="CPF/CNPJ"></label>
      <label>Telefone<input name="telefone" value="<?= h($edit['telefone'] ?? '') ?>"></label>
      <label>E-mail<input name="email" type="email" value="<?= h($edit['email'] ?? '') ?>"></label>
      <label>Bairro<input name="bairro" value="<?= h($edit['bairro'] ?? '') ?>"></label>
      <label class="full">Endereço<input name="endereco" value="<?= h($edit['endereco'] ?? '') ?>"></label>
      <label>Cidade<input name="cidade" value="<?= h($edit['cidade'] ?? ($cfg['cidade'] ?? '')) ?>"></label>
      <label class="full">Observações<textarea name="observacoes"><?= h($edit['observacoes'] ?? '') ?></textarea></label>
    </div><br>
    <button class="btn" type="submit">Salvar gerador</button> <?php if ($edit): ?><a class="btn btn-ghost" href="geradores.php">Cancelar</a><?php endif; ?>
  </form>
  <div class="card">
    <form method="get" class="actions" style="margin-bottom:12px"><input name="q" placeholder="Buscar por nome, bairro ou telefone" value="<?= h($q) ?>"><button class="btn btn-secondary" type="submit">Buscar</button></form>
    <div class="table-wrap"><table><thead><tr><th>Nome</th><th>Contato</th><th>Bairro</th><th>Status</th><th>Ações</th></tr></thead><tbody>
    <?php foreach ($geradores as $g): ?><tr>
      <td><strong><?= h($g['nome']) ?></strong><br><small><?= h(str_replace('_',' ', $g['tipo'])) ?></small></td>
      <td><?= h($g['telefone'] ?: '-') ?><br><small><?= h($g['email'] ?: '') ?></small></td>
      <td><?= h($g['bairro'] ?: '-') ?></td>
      <td><?= $g['ativo'] ? '<span class="badge badge-success">Ativo</span>' : '<span class="badge badge-danger">Inativo</span>' ?></td>
      <td class="actions"><a class="btn btn-sm btn-secondary" href="geradores.php?edit=<?= (int)$g['id'] ?>">Editar</a><a class="btn btn-sm" href="agendamentos.php?gerador_id=<?= (int)$g['id'] ?>">Agendar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit"><?= $g['ativo'] ? 'Inativar' : 'Ativar' ?></button></form></td>
    </tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
