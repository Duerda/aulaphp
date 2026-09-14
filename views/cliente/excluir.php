<?php
require_once __DIR__ . '/../../controller/ClienteController.php';
$id = (int) filter_input(INPUT_GET, 'id');
$sucesso = $id > 0 && (new ClienteController())->excluir($id);
header('Location: ?p=cliente&mensagem=' . ($sucesso ? 'excluido' : 'erro'));
exit;
