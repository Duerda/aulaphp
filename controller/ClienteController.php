<?php
declare(strict_types=1);
require_once __DIR__ . '/../model/Cliente.php';
require_once __DIR__ . '/../dao/ClienteDAO.php';

class ClienteController
{
    private ClienteDAO $dao;
    public function __construct() { $this->dao = new ClienteDAO(); }
    public function salvar(): bool
    {
        $cliente = (new Cliente())
            ->setNome((string) filter_input(INPUT_POST, 'txtnome'))
            ->setEmail((string) filter_input(INPUT_POST, 'txtemail'));
        return $this->dao->salvar($cliente);
    }
    public function alterar(): bool
    {
        $cliente = (new Cliente())
            ->setId((int) filter_input(INPUT_POST, 'txtid'))
            ->setNome((string) filter_input(INPUT_POST, 'txtnome'))
            ->setEmail((string) filter_input(INPUT_POST, 'txtemail'));
        return $this->dao->salvar($cliente);
    }
    public function excluir(int $id): bool { return $this->dao->excluir($id); }
    public function listar(): array { return $this->dao->listar(); }
    public function consultarPorId(int $id): ?Cliente { return $this->dao->consultarPorId($id); }
}
