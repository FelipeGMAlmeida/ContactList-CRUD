<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Db\Database;

// Força o navegador a entender que o retorno é um JSON
header('Content-Type: application/json');

$stateId = $_GET['state_id'] ?? null;

if (!$stateId) {
    echo json_encode([]);
    exit;
}

// Criamos uma consulta rápida para trazer as cidades filtradas
$db = new Database('cities');

// Usando o select da sua classe Database passando o WHERE
$cities = $db->select("state_id = " . (int)$stateId)
             ->fetchAll(PDO::FETCH_ASSOC); // FETCH_ASSOC gera um array simples, perfeito para virar JSON

echo json_encode($cities);
exit;