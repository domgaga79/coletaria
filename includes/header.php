<?php
require_once __DIR__ . '/ui.php';
$usuario = require_login();
$cfg = configuracao();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($cfg['nome_sistema'] ?? APP_NAME) ?></title>
  <meta name="description" content="Sistema de controle de coleta seletiva, reciclagem, pontos de coleta, rotas e pesagens.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <meta name="theme-color" content="#0f766e">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php" aria-label="Início">
      <span class="brand-mark">♻️</span>
      <span>
        <strong><?= h($cfg['nome_sistema'] ?? APP_NAME) ?></strong>
        <small><?= h($cfg['subtitulo'] ?? 'Coleta seletiva') ?></small>
      </span>
    </a>
    <nav class="side-nav">
      <?php foreach (menu_items() as [$href, $label, $icon]): ?>
        <a class="<?= active_class($href) ?>" href="<?= h(ltrim($href, '/')) ?>"><span><?= $icon ?></span><?= h($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="main">
    <header class="topbar">
      <button class="menu-toggle" type="button" data-menu-toggle>☰</button>
      <div>
        <strong><?= h($cfg['nome_sistema'] ?? APP_NAME) ?></strong>
        <small><?= h(trim(($cfg['cidade'] ?? '') . ' ' . ($cfg['estado'] ?? ''))) ?></small>
      </div>
      <div class="topbar-user">
        <span><?= h($usuario['nome']) ?></span>
        <small><?= h($usuario['papel']) ?></small>
        <a class="btn btn-ghost btn-sm" href="logout.php">Sair</a>
      </div>
    </header>
    <section class="content">
      <?php foreach (get_flashes() as $flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?>" data-toast><?= h($flash['message']) ?></div>
      <?php endforeach; ?>
