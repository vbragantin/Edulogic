<?php

require "../config/conexao.php";

$nome=trim($_POST['nome']);
$email=trim($_POST['email']);
$senha=password_hash($_POST['senha'],PASSWORD_DEFAULT);
$tipo=$_POST['tipo'];

$conn->begin_transaction();

try{

    if($tipo==="professor"){

        $stmt=$conn->prepare("
        INSERT INTO usuario
        (nome,email,senha,tipo)
        VALUES(?,?,?,?)
        ");

        $stmt->bind_param(
        "ssss",
        $nome,
        $email,
        $senha,
        $tipo
        );

        $stmt->execute();

    }else{

        $codigo=strtoupper(trim($_POST['codigo_turma']));

        $stmt=$conn->prepare("
        SELECT id
        FROM turma
        WHERE codigo=?
        ");

        $stmt->bind_param("s",$codigo);
        $stmt->execute();

        $turma=$stmt->get_result()->fetch_assoc();

        if(!$turma){

            throw new Exception("Código da turma inválido.");

        }

        $turma_id=$turma['id'];

        $stmt=$conn->prepare("
        INSERT INTO usuario
        (nome,email,senha,tipo,turma_id)
        VALUES(?,?,?,?,?)
        ");

        $stmt->bind_param(
        "ssssi",
        $nome,
        $email,
        $senha,
        $tipo,
        $turma_id
        );

        $stmt->execute();

    }

    $conn->commit();

    header("Location: ../auth/login.php");
    exit();

}catch(Exception $e){

    $conn->rollback();

    die($e->getMessage());

}