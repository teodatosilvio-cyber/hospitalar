<?php
// GET /api/clinicas.php            -> todas as clínicas ativas
// GET /api/clinicas.php?municipio=Viana -> só as desse município
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/util.php';

$sql = 'SELECT id, nome, municipio, zona, latitude, longitude, telefone, horario FROM clinicas WHERE ativa = 1';
$args = [];
if (!empty($_GET['municipio'])) { $sql .= ' AND municipio = ?'; $args[] = (string)$_GET['municipio']; }
$st = db()->prepare($sql . ' ORDER BY municipio, nome');
$st->execute($args);
responder(200, ['clinicas' => $st->fetchAll()]);
