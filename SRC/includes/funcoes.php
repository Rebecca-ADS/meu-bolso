<?php

// Escapa texto para exibir no HTML (prevenção de XSS)
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function moeda($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

// Token CSRF: gera um por sessão
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_valido($token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Regra de senha forte: 8 a 4096 caracteres, com maiúscula, minúscula, número e símbolo
const REGRA_SENHA = 'A senha deve ter no mínimo 8 caracteres, com letra maiúscula, letra minúscula, número e símbolo.';

function senha_forte($senha): bool
{
    return is_string($senha)
        && strlen($senha) >= 8
        && strlen($senha) <= 4096
        && preg_match('/[A-Z]/', $senha) === 1
        && preg_match('/[a-z]/', $senha) === 1
        && preg_match('/[0-9]/', $senha) === 1
        && preg_match('/[^A-Za-z0-9]/', $senha) === 1;
}