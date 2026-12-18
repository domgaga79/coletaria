<?php
require_once __DIR__ . '/includes/header.php';

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM materiais WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $acao = $_POST['acao'] ?? 'salvar';
    if ($acao === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        db()->prepare('UPDATE materiais SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        flash('success', 'Status do material atualizado.');
        redirect('/materiais.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $dados = [
        trim($_POST['nome'] ?? ''),
        trim($_POST['unidade'] ?? 'kg'),
        (float)str_replace(',', '.', $_POST['valor_referencia_kg'] ?? '0'),
        trim($_POST['cor'] ?? '#0f766e'),
        trim($_POST['observacoes'] ?? ''),
    ];

    if ($dados[0] === '') {
        flash('danger', 'Informe o nome do material.');
        redirect('/materiais.php');
    }

    if ($id > 0) {
        db()->prepare('UPDATE materiais SET nome=?, unidade=?, valor_referencia_kg=?, cor=?, observacoes=? WHERE id=?')->execute([...$dados, $id]);
        flash('success', 'Material atualizado com sucesso.');
    } else {
        db()->prepare('INSERT INTO materiais (nome, unidade, valor_referencia_kg, cor, observacoes) VALUES (?, ?, ?, ?, ?)')->execute($dados);
        flash('success', 'Material cadastrado com sucesso.');
    }
    redirect('/materiais.php');
}

$materiais = db()->query('SELECT * FROM materiais ORDER BY ativo DESC, nome ASC')->fetchAll();
?>
<div class="page-title">
  <div><h1>Materiais recicláveis</h1><p>Cadastre materiais, unidades e valor de referência por kg.</p></div>
</div>
<div class="grid grid-2">
  <form class="card" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <h2><?= $edit ? 'Editar material' : 'Novo material' ?></h2>
    <div class="form-grid">
      <label>Nome<input name="nome" required value="<?= h($edit['nome'] ?? '') ?>" placeholder="Ex: Papel e papelão"></label>
      <label>Unidade<input name="unidade" required value="<?= h($edit['unidade'] ?? 'kg') ?>"></label>
      <label>Valor referência/kg<input name="valor_referencia_kg" type="number" step="0.01" min="0" value="<?= h((string)($edit['valor_referencia_kg'] ?? '0.00')) ?>"></label>
      <label>Cor<input name="cor" type="color" value="<?= h($edit['cor'] ?? '#0f766e') ?>"></label>
      <label class="full">Observações<textarea name="observacoes"><?= h($edit['observacoes'] ?? '') ?></textarea></label>
    </div>
    <br><button class="btn" type="submit">Salvar material</button>
    <?php if ($edit): ?><a class="btn btn-ghost" href="materiais.php">Cancelar edição</a><?php endif; ?>
  </form>
  <div class="card">
    <h2>Materiais cadastrados</h2>
    <div class="table-wrap"><table><thead><tr><th>Material</th><th>Valor/kg</th><th>Status</th><th>Ações</th></tr></thead><tbody>
      <?php foreach ($materiais as $m): ?>
      <tr>
        <td><span style="display:inline-block;width:10px;height:10px;border-radius:99px;background:<?= h($m['cor']) ?>"></span> <?= h($m['nome']) ?></td>
        <td><?= brl((float)$m['valor_referencia_kg']) ?></td>
        <td><?= $m['ativo'] ? '<span class="badge badge-success">Ativo</span>' : '<span class="badge badge-danger">Inativo</span>' ?></td>
        <td class="actions"><a class="btn btn-sm btn-secondary" href="materiais.php?edit=<?= (int)$m['id'] ?>">Editar</a><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit"><?= $m['ativo'] ? 'Inativar' : 'Ativar' ?></button></form></td>
      </tr>
      <?php endforeach; ?>
    </tbody></table></div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
