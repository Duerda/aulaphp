<?php
require_once __DIR__ . '/../../controller/FornecedorController.php';
$controller = new FornecedorController();
if (isset($_GET['excluir'])) { $controller->excluir((int) $_GET['excluir']); header('Location: ?p=fornecedor&mensagem=excluido'); exit; }
$fornecedores = $controller->listar();
?>
<div class="col-sm-12 mb-4"><div class="card shadow mb-4"><div class="table-responsive-sm mt-4">
<h3 class="ml-3">Listar Fornecedores <a class="btn btn-success float-right mb-3 mr-3" href="?p=add/fornecedor"><i class="bi bi-database-fill-add"></i></a></h3>
<?php if (isset($_GET['mensagem'])): ?><div class="alert alert-success mx-3">Fornecedor excluído com sucesso.</div><?php endif; ?>
<table class="table table-striped table-sm"><thead><tr><th>ID</th><th>Nome</th><th>Cidade</th><th>Ações</th></tr></thead><tbody>
<?php foreach ($fornecedores as $fornecedor): ?><tr><td><?= (int)$fornecedor['id'] ?></td><td><?= htmlspecialchars($fornecedor['nome']) ?></td><td><?= htmlspecialchars($fornecedor['cidade']) ?></td><td><a class="btn btn-sm btn-danger" href="?p=excluir/fornecedor&id=<?= (int)$fornecedor['id'] ?>" onclick="return confirm('Excluir este fornecedor?')"><i class="bi bi-trash"></i></a></td></tr><?php endforeach; ?>
<?php if (!$fornecedores): ?><tr><td colspan="4" class="text-center">Nenhum fornecedor cadastrado.</td></tr><?php endif; ?></tbody></table>
</div></div></div>
