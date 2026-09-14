<?php
require_once __DIR__ . '/../../controller/ClienteController.php';
$controller = new ClienteController();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnsalvar'])) { $controller->salvar(); header('Location: ?p=cliente&mensagem=salvo'); exit; }
?>
<h3 class="mt-3 text-primary">Cliente</h3>

<div class="card shadow mt-3"><!-- acrescentei um card com sombra aqui tbm -->
    <form method="post" name="formsalvar" id="formSalvar" class="m-3">

        <div class="form-group row">
            <label for="inputText" class="col-sm-2 col-form-label">
                Nome
            </label> 
            <div class="col-sm-10">
                <input required type="text" class="form-control" id="txtnome" name="txtnome" placeholder="Nome do cliente">
            </div>
        </div>
        <div class="form-group row">
            <label for="inputText" class="col-sm-2 col-form-label">
                E-mail
            </label>
            <div class="col-sm-10">
                <input required type="email" class="form-control" id="txtemail" name="txtemail" placeholder="cliente@exemplo.com">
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
            <a href="?p=cliente" class="btn btn-danger">Cancelar</a>
        </div>
    </form>
</div>
