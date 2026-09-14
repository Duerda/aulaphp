<?php
declare(strict_types=1);
require_once __DIR__ . '/../model/Conn.php';
require_once __DIR__ . '/../model/Cliente.php';

class ClienteDAO
{
    private PDO $conn;
    private string $tabela = 'cliente';

    public function __construct() { $this->conn = new Conn(); }
    public function excluir(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->tabela} WHERE var_id = ?");
        return $stmt->execute([$id]);
    }
    public function listar(): array
    {
        return $this->conn->query("SELECT var_id AS id, var_nome AS nome, var_email AS email FROM {$this->tabela} ORDER BY var_nome")->fetchAll();
    }
    public function consultarPorId(int $id): ?Cliente
    {
        $stmt = $this->conn->prepare("SELECT var_id AS id, var_nome AS nome, var_email AS email FROM {$this->tabela} WHERE var_id = ?");
        $stmt->execute([$id]);
        $dados = $stmt->fetch();
        if (!$dados) return null;
        return (new Cliente())->setId((int)$dados['id'])->setNome($dados['nome'])->setEmail($dados['email']);
    }
    public function salvar(Cliente $cliente): bool
    {
        if ($cliente->getId() === null) {
            $stmt = $this->conn->prepare("INSERT INTO {$this->tabela} (var_nome, var_email) VALUES (?, ?)");
            return $stmt->execute([$cliente->getNome(), $cliente->getEmail()]);
        }
        $stmt = $this->conn->prepare("UPDATE {$this->tabela} SET var_nome = ?, var_email = ? WHERE var_id = ?");
        return $stmt->execute([$cliente->getNome(), $cliente->getEmail(), $cliente->getId()]);
    }
}
