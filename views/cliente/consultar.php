<?php
require_once __DIR__ . '/../../controller/ClienteController.php';
$controller = new ClienteController();
if (isset($_GET['excluir'])) { $controller->excluir((int) $_GET['excluir']); header('Location: ?p=cliente&mensagem=excluido'); exit; }
$clientes = $controller->listar();
?>
<div class="col-sm-12 mb-4"><div class="card shadow mb-4"><div class="table-responsive-sm mt-4">
<h3 class="ml-3">Listar Clientes <a class="btn btn-success float-right mb-3 mr-3" href="?p=add/cliente"><i class="bi bi-database-fill-add"></i></a></h3>
<?php if (isset($_GET['mensagem'])): ?><div class="alert alert-success mx-3">Cliente excluído com sucesso.</div><?php endif; ?>
<table class="table table-striped table-sm"><thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($clientes as $cliente): ?><tr><td><?= (int)$cliente['id'] ?></td><td><?= htmlspecialchars($cliente['nome']) ?></td><td><?= htmlspecialchars($cliente['email']) ?></td><td><a class="btn btn-sm btn-danger" href="?p=excluir/cliente&id=<?= (int)$cliente['id'] ?>" onclick="return confirm('Excluir este cliente?')"><i class="bi bi-trash"></i></a></td></tr><?php endforeach; ?>
<?php if (!$clientes): ?><tr><td colspan="4" class="text-center">Nenhum cliente cadastrado.</td></tr><?php endif; ?></tbody></table>
</div></div></div>
