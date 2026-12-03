<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

const ADMIN_USUARIO = 'miriam';
const ADMIN_SENHA_HASH_PADRAO = '$2y$12$O2LsirkKtIfTvWnqh4sC..H1so5EBQ4gpxamidPO6SN2im5txnkcC';

function adminSenhaHash(): string
{
    return getenv('ADMIN_SENHA_HASH') ?: ADMIN_SENHA_HASH_PADRAO;
}

function adminEstaAutenticado(): bool
{
    return ($_SESSION['administracao_autenticada'] ?? false) === true
        && ($_SESSION['administracao_usuario'] ?? '') === ADMIN_USUARIO;
}

function adminTokenCsrf(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf'];
}

function adminValidarTokenCsrf(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && !empty($_SESSION['admin_csrf'])
        && hash_equals($_SESSION['admin_csrf'], $token);
}

function adminAutenticar(string $usuario, string $senha): bool
{
    if (!hash_equals(ADMIN_USUARIO, $usuario)) {
        return false;
    }

    $senhaValida = password_verify($senha, adminSenhaHash());
    if (!$senhaValida) return false;

    session_regenerate_id(true);
    $_SESSION['administracao_autenticada'] = true;
    $_SESSION['administracao_usuario'] = ADMIN_USUARIO;
    return true;
}

function adminEncerrarSessao(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $parametros['path'], $parametros['domain'], $parametros['secure'], $parametros['httponly']);
    }
    session_destroy();
}
