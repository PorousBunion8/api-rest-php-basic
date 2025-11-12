<?php
require_once __DIR__ . '/../config/database.php';

class ClienteModel {
    public static function all() {
        return loadData();
    }

    public static function findByCpf($cpf) {
        $clientes = loadData();
        foreach ($clientes as $c) {
            if ($c['cpf'] === $cpf) return $c;
        }
        return null;
    }

    public static function create($nome, $cpf) {
        $clientes = loadData();

        if (self::findByCpf($cpf)) {
            return ["erro" => "CPF já cadastrado."];
        }

        $novo = [
            "id" => count($clientes) + 1,
            "nome" => $nome,
            "cpf" => $cpf
        ];

        $clientes[] = $novo;
        saveData($clientes);
        return $novo;
    }

    public static function update($cpf, $nome) {
        $clientes = loadData();
        foreach ($clientes as &$cliente) {
            if ($cliente['cpf'] === $cpf) {
                $cliente['nome'] = $nome;
                saveData($clientes);
                return ["mensagem" => "Cliente atualizado."];
            }
        }
        return ["erro" => "Cliente não encontrado."];
    }

    public static function delete($cpf) {
        $clientes = loadData();
        $clientesFiltrados = array_filter($clientes, fn($c) => $c['cpf'] !== $cpf);

        if (count($clientes) === count($clientesFiltrados)) {
            return ["erro" => "Cliente não encontrado."];
        }

        saveData(array_values($clientesFiltrados));
        return ["mensagem" => "Cliente removido."];
    }
}
