<?php
declare(strict_types=1);
require_once __DIR__ . '/../model/Fornecedor.php';
require_once __DIR__ . '/../dao/FornecedorDAO.php';

class FornecedorController
{
    private FornecedorDAO $dao;
    public function __construct() { $this->dao = new FornecedorDAO(); }
    public function salvar(): bool
    {
        $fornecedor = (new Fornecedor())
            ->setNome((string) filter_input(INPUT_POST, 'txtnome'))
            ->setCidade((string) filter_input(INPUT_POST, 'txtcidade'));
        return $this->dao->salvar($fornecedor);
    }
    public function alterar(): bool
    {
        $fornecedor = (new Fornecedor())
            ->setId((int) filter_input(INPUT_POST, 'txtid'))
            ->setNome((string) filter_input(INPUT_POST, 'txtnome'))
            ->setCidade((string) filter_input(INPUT_POST, 'txtcidade'));
        return $this->dao->salvar($fornecedor);
    }
    public function excluir(int $id): bool { return $this->dao->excluir($id); }
    public function listar(): array { return $this->dao->listar(); }
    public function consultarPorId(int $id): ?Fornecedor { return $this->dao->consultarPorId($id); }
}
