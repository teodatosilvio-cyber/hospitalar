<?php
// POST /api/marcacoes.php  ->  guarda um pedido de marcação de consulta.
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/util.php';
so_post();
$d = entrada();

$sn      = ['Sim', 'Não'];
$muns    = ['Luanda','Belas','Cacuaco','Cazenga','Kilamba Kiaxi','Talatona','Viana'];
$duracao = ['Há 1 dia','Há 2 dias','Há 3 dias','Há 4 dias','Há 5 dias','Há 1 semana','Há 2 semanas',
            'Há 3 semanas','Há 1 mês','Há mais de 1 mês','Não tenho sintomas (consulta de rotina)'];

$nome   = obrigatorio(texto($d['nome'] ?? null, 120), 'nome completo');
$nasc   = data_valida($d['data_nascimento'] ?? '', 'data de nascimento');
if ($nasc > date('Y-m-d')) responder(422, ['erro' => 'A data de nascimento não pode ser no futuro.']);
$sexo   = escolha($d['sexo'] ?? '', ['Feminino', 'Masculino'], 'sexo');
$tel    = obrigatorio(texto($d['telefone'] ?? null, 30), 'telefone');
if (!preg_match('/^[+0-9 ]{9,20}$/', $tel)) responder(422, ['erro' => 'Telefone inválido.']);
$email  = texto($d['email'] ?? null, 120);
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) responder(422, ['erro' => 'Email inválido.']);
$munmor = escolha($d['municipio_morada'] ?? '', $muns, 'município');
$resp   = texto($d['responsavel'] ?? null, 120);
$p1     = escolha($d['pergunta1'] ?? '', $sn, 'pergunta 1');
$p2     = escolha($d['pergunta2'] ?? '', $sn, 'pergunta 2');
$prim   = escolha($d['primeira_vez'] ?? '', $sn, 'primeira vez');
$dur    = escolha($d['duracao_sintomas'] ?? '', $duracao, 'tempo dos sintomas');
$alerg  = texto($d['alergias'] ?? null, 200);
$meds   = texto($d['medicamentos'] ?? null, 200);
$motivo = obrigatorio(texto($d['motivo'] ?? null, 2000), 'motivo da consulta');
$dpref  = data_valida($d['data_preferida'] ?? '', 'data preferida');
if ($dpref < date('Y-m-d')) responder(422, ['erro' => 'A data preferida já passou.']);
$per    = escolha($d['periodo'] ?? '', ['Manhã', 'Tarde'], 'período');
if (empty($d['consentimento'])) responder(422, ['erro' => 'É preciso autorizar o uso dos dados.']);

$pdo = db();

$st = $pdo->prepare('SELECT id FROM especialidades WHERE slug = ?');
$st->execute([(string)($d['especialidade'] ?? '')]);
$esp = $st->fetchColumn();
if (!$esp) responder(422, ['erro' => 'Especialidade inválida.']);

$clinica = null;
if (!empty($d['clinica_id'])) {
    $st = $pdo->prepare('SELECT id FROM clinicas WHERE id = ? AND ativa = 1');
    $st->execute([(int)$d['clinica_id']]);
    $clinica = $st->fetchColumn() ?: null;
}

$st = $pdo->prepare('INSERT INTO marcacoes
  (clinica_id, especialidade_id, nome, data_nascimento, sexo, telefone, email, municipio_morada, responsavel,
   pergunta1, pergunta2, primeira_vez, duracao_sintomas, alergias, medicamentos, motivo,
   data_preferida, periodo, consentimento)
  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1)');
$st->execute([$clinica, $esp, $nome, $nasc, $sexo, $tel, $email, $munmor, $resp,
              $p1, $p2, $prim, $dur, $alerg, $meds, $motivo, $dpref, $per]);

responder(201, ['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
