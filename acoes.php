<?php

//create user

session_start();
require 'conexao.php';

if (isset($_POST['create_usuario'])){

    $nome = mysqli_real_escape_string($conexao, trim($_POST['name']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
    $senha = mysqli_real_escape_string($conexao, password_hash(trim($_POST['senha'] ?? ''), PASSWORD_DEFAULT));

        if ($nome != '' && $email != '' && $data_nascimento != '' && $senha != ''){

            $sql = "INSERT INTO usuarios (nome, email, data_nascimento, senha) VALUES ('$nome', '$email', '$data_nascimento', '$senha')";

        }else{
            $_SESSION["mensagem"] = "Dados insuficientes!";
            header('Location:index.php');
            exit();
        }


    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows( $conexao) > 0) {
        $_SESSION["mensagem"] = "Usuario criado com sucesso";
        header('Location:index.php');
        exit();
    }else{
        $_SESSION["mensagem"] = "Usuario não foi criado";
        header('Location:index.php');
        exit();
    }

}

//edit user

if (isset($_POST['update_usuario'])){

    $usuario_id = mysqli_real_escape_string($conexao, $_POST['usuario_id']);

    $nome = mysqli_real_escape_string($conexao, trim($_POST['name']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = mysqli_real_escape_string($conexao, trim($_POST['data_nascimento']));
    $senha = mysqli_real_escape_string($conexao, trim($_POST['senha']));



    if ($nome != '' && $email != '' && $data_nascimento != ''){

        $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento'";

        if (!empty($senha)){
           $sql .= ", senha='" . password_hash($senha, PASSWORD_DEFAULT) . "'";
        }

        $sql .= " WHERE id = '$usuario_id'";


    }


    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows( $conexao) > 0) {
        $_SESSION["mensagem"] = "Usuario atualizado com sucesso";
        header('Location:index.php');
        exit();
    }else{
        $_SESSION["mensagem"] = "Usuario não foi atualizado";
        header('Location:index.php');
        exit();
    }

}


//delete user

if (isset($_POST['delete_usuario'])){
    $usuario_id = mysqli_real_escape_string($conexao, $_POST['delete_usuario']);

    $sql = "DELETE FROM usuarios WHERE id='$usuario_id'";
    mysqli_query($conexao,$sql);

    if (mysqli_affected_rows($conexao)>0){
        $_SESSION['message'] = 'Usuario deletado com sucesso';
        header('Location: index.php');
        exit;
    }else{
        $_SESSION['message'] = 'O usuario nao foideletado com sucesso';
        header('Location: index.php');
        exit;
    }


}


?>