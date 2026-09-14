<?php
declare(strict_types=1);
require_once __DIR__ . '/../model/Conn.php';
require_once __DIR__ . '/../model/Fornecedor.php';

class FornecedorDAO
{
    private PDO $conn;
    private string $tabela = 'fornecedor';

    public function __construct() { $this->conn = new Conn(); }
    public function excluir(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->tabela} WHERE var_id = ?");
        return $stmt->execute([$id]);
    }
    public function listar(): array
    {
        return $this->conn->query("SELECT var_id AS id, var_nome AS nome, var_cidade AS cidade FROM {$this->tabela} ORDER BY var_nome")->fetchAll();
    }
    public function consultarPorId(int $id): ?Fornecedor
    {
        $stmt = $this->conn->prepare("SELECT var_id AS id, var_nome AS nome, var_cidade AS cidade FROM {$this->tabela} WHERE var_id = ?");
        $stmt->execute([$id]);
        $dados = $stmt->fetch();
        if (!$dados) return null;
        return (new Fornecedor())->setId((int)$dados['id'])->setNome($dados['nome'])->setCidade($dados['cidade']);
    }
    public function salvar(Fornecedor $fornecedor): bool
    {
        if ($fornecedor->getId() === null) {
            $stmt = $this->conn->prepare("INSERT INTO {$this->tabela} (var_nome, var_cidade) VALUES (?, ?)");
            return $stmt->execute([$fornecedor->getNome(), $fornecedor->getCidade()]);
        }
        $stmt = $this->conn->prepare("UPDATE {$this->tabela} SET var_nome = ?, var_cidade = ? WHERE var_id = ?");
        return $stmt->execute([$fornecedor->getNome(), $fornecedor->getCidade(), $fornecedor->getId()]);
    }
}
