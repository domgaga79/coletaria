<?php
require_once __DIR__ . '/includes/header.php';
require_role(['ADMIN']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['acao'] ?? '') === 'toggle') {
        $id = (int)$_POST['id'];
        if ($id === (int)$usuario['id']) { flash('danger', 'Você não pode inativar o próprio usuário.'); redirect('/usuarios.php'); }
        db()->prepare('UPDATE usuarios SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        flash('success', 'Status do usuário atualizado.');
        redirect('/usuarios.php');
    }
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');
    $papel = $_POST['papel'] ?? 'OPERADOR';
    if ($nome === '' || $email === '' || strlen($senha) < 6) { flash('danger', 'Informe nome, e-mail e senha com pelo menos 6 caracteres.'); redirect('/usuarios.php'); }
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    try {
        db()->prepare('INSERT INTO usuarios (nome, email, senha_hash, papel, ativo) VALUES (?, ?, ?, ?, 1)')->execute([$nome, $email, $hash, $papel]);
        flash('success', 'Usuário criado com sucesso.');
    } catch (Throwable $e) {
        flash('danger', 'Não foi possível criar o usuário. Verifique se o e-mail já existe.');
    }
    redirect('/usuarios.php');
}
$usuarios = db()->query('SELECT id, nome, email, papel, ativo, criado_em FROM usuarios ORDER BY ativo DESC, nome ASC')->fetchAll();
?>
<div class="page-title"><div><h1>Usuários</h1><p>Controle os acessos administrativos, operação e equipe de coleta.</p></div></div>
<div class="grid grid-2"><form class="card" method="post"><?= csrf_field() ?><h2>Novo usuário</h2><div class="form-grid"><label>Nome<input name="nome" required></label><label>E-mail<input type="email" name="email" required></label><label>Senha<input type="password" name="senha" required minlength="6"></label><label>Papel<select name="papel"><option value="ADMIN">Admin</option><option value="OPERADOR" selected>Operador</option><option value="COLETOR">Coletor</option></select></label></div><br><button class="btn" type="submit">Criar usuário</button></form><div class="card"><h2>Usuários cadastrados</h2><div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Papel</th><th>Status</th><th>Ações</th></tr></thead><tbody><?php foreach ($usuarios as $u): ?><tr><td><?= h($u['nome']) ?></td><td><?= h($u['email']) ?></td><td><?= h($u['papel']) ?></td><td><?= $u['ativo'] ? '<span class="badge badge-success">Ativo</span>' : '<span class="badge badge-danger">Inativo</span>' ?></td><td><?php if ((int)$u['id'] !== (int)$usuario['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit"><?= $u['ativo'] ? 'Inativar' : 'Ativar' ?></button></form><?php else: ?><span class="help">Usuário atual</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
