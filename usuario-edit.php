<?php
session_start();
require 'conexao.php';

?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?php include('nav-bar.php');?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>
                            Editar usuario
                            <a href="index.php" class="btn btn-danger float-end">voltar</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_GET['id'])){
                            $usuario_id = mysqli_real_escape_string($conexao, $_GET['id']);
                            $sql = "SELECT * FROM usuarios WHERE id='$usuario_id'";
                            $query = mysqli_query($conexao, $sql);
                            
                            if (mysqli_num_rows($query) > 0){
                                $usuario = mysqli_fetch_array($query);
                        ?>







                      <form action="acoes.php" method="POST">

                        <input type="hidden" name="usuario_id" value="<?=$usuario['id']?>">
                        <div class="mb-3">
                          <label>Nome</label>
                          <input type="text" value="<?= $usuario['nome'] ?>" name="name" class="form-control">
                        </div>
                        <div class="mb-3">
                          <label>Email</label>
                          <input type="text" value="<?= $usuario['email'] ?>" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                          <label>Data de nascimento</label>
                          <input type="date" value="<?= $usuario['data_nascimento'] ?>" name="data_nascimento" class="form-control">
                        </div>
                        <div class="mb-3">
                          <label>Senha</label>
                          <input type="password" name="senha" class="form-control">
                        </div>
                        <div class="mb-3">
                          <button type="submit" name="update_usuario" class="btn btn-primary">Salvar</button>
                        </div>
                      </form>

                        <?php
                        }else{
                            echo '<h5> Usuario não encontrado<h5>';
                        }
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>