<?php
require_once __DIR__ . '/../../controller/FornecedorController.php';
$controller = new FornecedorController();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnsalvar'])) { $controller->salvar(); header('Location: ?p=fornecedor&mensagem=salvo'); exit; }
?>
<h3 class="mt-3 text-primary">Fornecedor</h3>

<div class="card shadow mt-3"><!-- acrescentei um card com sombra aqui tbm -->
    <form method="post" name="formsalvar" id="formSalvar" class="m-3" enctype="multipart/form-data">

        <div class="form-group row">
            <label for="inputText" class="col-sm-2 col-form-label">
                Nome
            </label>
            <div class="col-sm-10">
                <input required type="text" class="form-control" id="txtnome" name="txtnome" placeholder="Nome do fornecedor">
            </div>
        </div>
        <div class="form-group row">
            <label for="inputText" class="col-sm-2 col-form-label">
                Cidade
            </label>
            <div class="col-sm-10">
                <input required type="text" class="form-control" id="txtcidade" name="txtcidade" placeholder="Cidade">
            </div>
        </div>

        <div class="form-group row">
            <div class="col-sm-10">
                <input type="submit"
                    class="btn btn-primary"
                    name="btnsalvar"
                    value="Cadastrar">
            </div>
            <!-- faltou um link aqui-->
            <a href="?p=fornecedor" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>
