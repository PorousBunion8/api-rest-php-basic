<?php
header("Content-Type: application/json; charset=UTF-8");

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', trim($uri, '/'));


$endpoint = end($uri);


$arquivoRota = __DIR__ . '/../src/routes/' . $endpoint . '.php';

if (file_exists($arquivoRota)) {
    require $arquivoRota;
    exit;
}

http_response_code(404);
echo json_encode(["erro" => "Rota não encontrada"]);
exit;
