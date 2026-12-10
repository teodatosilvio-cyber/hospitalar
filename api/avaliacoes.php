<?php
// POST /api/avaliacoes.php -> guarda uma avaliação da página.
// GET  /api/avaliacoes.php -> devolve a média de estrelas e o total.
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/util.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $r = $pdo->query('SELECT COUNT(*) AS total, AVG(nota_geral) AS media FROM avaliacoes')->fetch();
    responder(200, ['total' => (int)$r['total'], 'media' => $r['media'] ? round((float)$r['media'], 1) : null]);
}
so_post();
$d = entrada();

$geral = nota($d['nota_geral'] ?? null, 1, 5, 'nota geral', true);
$uso   = nota($d['nota_uso'] ?? null, 1, 5, 'facilidade de uso');
$rap   = nota($d['nota_rapidez'] ?? null, 1, 5, 'rapidez');
$apar  = nota($d['nota_aparencia'] ?? null, 1, 5, 'aparência');
$reco  = nota($d['recomendaria'] ?? null, 0, 10, 'recomendação');
$cons  = texto($d['conseguiu_marcar'] ?? null, 40);

// Listas de opções (checkboxes): guardadas como texto separado por " | ".
function lista($v): ?string {
    if (!is_array($v)) return null;
    $v = array_slice(array_filter(array_map(fn($x) => texto($x, 60), $v)), 0, 10);
    return $v ? implode(' | ', $v) : null;
}

$st = $pdo->prepare('INSERT INTO avaliacoes
  (nota_geral, nota_uso, nota_rapidez, nota_aparencia, motivos_online, motivo_outro,
   conseguiu_marcar, recomendaria, melhorias, comentario, nome)
  VALUES (?,?,?,?,?,?,?,?,?,?,?)');
$st->execute([$geral, $uso, $rap, $apar, lista($d['motivos_online'] ?? null),
              texto($d['motivo_outro'] ?? null, 200), $cons, $reco, lista($d['melhorias'] ?? null),
              texto($d['comentario'] ?? null, 2000), texto($d['nome'] ?? null, 80)]);

responder(201, ['ok' => true]);
