<?php
require_once __DIR__ . '/db.php';

function h(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function current_user(): ?array
{
    if (empty($_SESSION['usuario_id'])) {
        return null;
    }

    static $usuario = null;
    if ($usuario !== null) {
        return $usuario;
    }

    $stmt = db()->prepare('SELECT id, nome, email, papel, ativo FROM usuarios WHERE id = ? AND ativo = 1 LIMIT 1');
    $stmt->execute([(int)$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch() ?: null;

    if (!$usuario) {
        unset($_SESSION['usuario_id']);
    }

    return $usuario;
}

function require_login(): array
{
    $usuario = current_user();
    if (!$usuario) {
        redirect('/login.php');
    }
    return $usuario;
}

function require_role(array $roles): array
{
    $usuario = require_login();
    if (!in_array($usuario['papel'], $roles, true)) {
        http_response_code(403);
        echo 'Acesso negado.';
        exit;
    }
    return $usuario;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        echo 'Sessão expirada. Atualize a página e tente novamente.';
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function brl(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function kg(float $valor): string
{
    return number_format($valor, 3, ',', '.') . ' kg';
}

function data_br(?string $data): string
{
    if (!$data) {
        return '-';
    }
    return date('d/m/Y', strtotime($data));
}

function periodo_label(string $periodo): string
{
    $labels = [
        'MANHA' => 'Manhã',
        'TARDE' => 'Tarde',
        'NOITE' => 'Noite',
        'INTEGRAL' => 'Integral',
    ];

    return $labels[$periodo] ?? $periodo;
}

function status_badge(string $status): string
{
    $classe = 'badge';

    if (in_array($status, ['AGENDADO', 'REGISTRADA', 'PENDENTE'], true)) {
        $classe = 'badge badge-info';
    } elseif ($status === 'EM_ROTA') {
        $classe = 'badge badge-warning';
    } elseif (in_array($status, ['COLETADO', 'DESTINADA', 'CONFIRMADO'], true)) {
        $classe = 'badge badge-success';
    } elseif ($status === 'CANCELADO') {
        $classe = 'badge badge-danger';
    }

    return '<span class="' . $classe . '">' . h(str_replace('_', ' ', $status)) . '</span>';
}

function configuracao(): array
{
    $cfg = db()->query('SELECT * FROM configuracoes ORDER BY id ASC LIMIT 1')->fetch();
    return $cfg ?: [
        'nome_sistema' => APP_NAME,
        'subtitulo' => 'Controle inteligente de coleta seletiva',
        'whatsapp' => '',
        'email' => '',
        'cidade' => '',
        'estado' => '',
        'logo' => '',
        'meta_mensal_kg' => 1000,
    ];
}
