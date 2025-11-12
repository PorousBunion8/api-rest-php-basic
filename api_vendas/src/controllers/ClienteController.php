<?php
require_once __DIR__ . '/../models/ClienteModel.php';

class ClienteController {
    public static function handleRequest() {
        header('Content-Type: application/json');
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                echo json_encode(ClienteModel::all());
                break;

            case 'POST':
                $input = json_decode(file_get_contents('php://input'), true);
                echo json_encode(ClienteModel::create($input['nome'], $input['cpf']));
                break;

            case 'PUT':
                $input = json_decode(file_get_contents('php://input'), true);
                echo json_encode(ClienteModel::update($input['cpf'], $input['nome']));
                break;

            case 'DELETE':
                $input = json_decode(file_get_contents('php://input'), true);
                echo json_encode(ClienteModel::delete($input['cpf']));
                break;

            default:
                http_response_code(405);
                echo json_encode(["erro" => "Método não permitido."]);
        }
    }
}
