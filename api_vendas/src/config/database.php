<?php
function getDatabasePath() {
    return __DIR__ . '/../../database/clientes.json';
}

function loadData() {
    $file = getDatabasePath();
    if (!file_exists($file)) file_put_contents($file, json_encode([]));
    $data = json_decode(file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function saveData($data) {
    $file = getDatabasePath();
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
