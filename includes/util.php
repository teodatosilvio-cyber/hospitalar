<?php
// Funções comuns a todos os endpoints.
header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $dados): never {
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function so_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') responder(405, ['erro' => 'Use o método POST.']);
}

// Lê o JSON enviado pelo site.
function entrada(): array {
    $d = json_decode(file_get_contents('php://input'), true);
    if (!is_array($d)) responder(400, ['erro' => 'Pedido inválido.']);
    return $d;
}

// Texto limpo e com limite de tamanho. Devolve null se estiver vazio.
function texto($v, int $max): ?string {
    if (!is_string($v)) return null;
    $v = trim(preg_replace('/\s+/u', ' ', $v));
    if ($v === '') return null;
    preg_match('/^.{0,' . $max . '}/us', $v, $m); // corta sem partir letras acentuadas
    return $m[0];
}

function obrigatorio(?string $v, string $campo): string {
    if ($v === null) responder(422, ['erro' => "Falta preencher: $campo."]);
    return $v;
}

function escolha($v, array $permitidos, string $campo): string {
    if (!in_array($v, $permitidos, true)) responder(422, ['erro' => "Valor inválido em: $campo."]);
    return $v;
}

function data_valida($v, string $campo): string {
    $d = DateTime::createFromFormat('Y-m-d', (string)$v);
    if (!$d || $d->format('Y-m-d') !== $v) responder(422, ['erro' => "Data inválida em: $campo."]);
    return $v;
}

function nota($v, int $min, int $max, string $campo, bool $obrig = false): ?int {
    if ($v === null || $v === '') {
        if ($obrig) responder(422, ['erro' => "Falta: $campo."]);
        return null;
    }
    if (!is_numeric($v) || $v < $min || $v > $max) responder(422, ['erro' => "Valor inválido em: $campo."]);
    return (int)$v;
}
