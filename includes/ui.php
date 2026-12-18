<?php
require_once __DIR__ . '/auth.php';

function menu_items(): array
{
    return [
        ['/dashboard.php', 'Dashboard', '📊'],
        ['/agendamentos.php', 'Agendamentos', '📅'],
        ['/coletas.php', 'Coletas', '♻️'],
        ['/geradores.php', 'Geradores', '🏢'],
        ['/pontos_coleta.php', 'Pontos', '📍'],
        ['/materiais.php', 'Materiais', '🧩'],
        ['/rotas.php', 'Rotas', '🚚'],
        ['/relatorios.php', 'Relatórios', '📈'],
        ['/usuarios.php', 'Usuários', '👥'],
        ['/configuracoes.php', 'Configurações', '⚙️'],
    ];
}

function active_class(string $href): string
{
    $current = basename($_SERVER['SCRIPT_NAME']);
    return basename($href) === $current ? 'active' : '';
}
