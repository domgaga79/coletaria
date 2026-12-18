<?php
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect('/dashboard.php');
}

$erro = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');

    $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = ? AND ativo = 1 LIMIT 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = (int)$usuario['id'];
        redirect('/dashboard.php');
    }
    $erro = 'E-mail ou senha inválidos.';
}
$cfg = configuracao();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar - <?= h($cfg['nome_sistema'] ?? APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <meta name="theme-color" content="#0f766e">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
  <form class="login-card" method="post" autocomplete="on">
    <?= csrf_field() ?>
    <div class="login-logo">♻️</div>
    <h1><?= h($cfg['nome_sistema'] ?? APP_NAME) ?></h1>
    <p><?= h($cfg['subtitulo'] ?? 'Controle inteligente de coleta seletiva') ?></p>
    <?php if ($erro): ?><div class="alert alert-danger"><?= h($erro) ?></div><?php endif; ?>
    <label>E-mail
      <input type="email" name="email" required value="<?= h($_POST['email'] ?? 'admin@coletaria.local') ?>">
    </label>
    <br>
    <label>Senha
      <input type="password" name="senha" required value="">
    </label>
    <br>
    <button class="btn" type="submit" style="width:100%">Entrar</button>
    <div class="footer-note">Acesso inicial: admin@coletaria.local / admin123</div>
  </form>
</body>
</html>
