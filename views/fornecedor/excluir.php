<?php
require_once __DIR__ . '/../../controller/FornecedorController.php';
$id = (int) filter_input(INPUT_GET, 'id');
$sucesso = $id > 0 && (new FornecedorController())->excluir($id);
header('Location: ?p=fornecedor&mensagem=' . ($sucesso ? 'excluido' : 'erro'));
exit;
