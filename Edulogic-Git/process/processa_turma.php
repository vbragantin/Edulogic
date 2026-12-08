<?php

session_start();
require "../config/conexao.php";

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != "professor") {
    header("Location: ../auth/login.php");
    exit();
}

$professor_id = $_SESSION['id'];
$nome = trim($_POST['nome']);

function gerarCodigo($conn)
{

    do {

        $codigo = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        $stmt = $conn->prepare("SELECT id FROM turma WHERE codigo=?");
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
    } while ($stmt->get_result()->num_rows > 0);

    return $codigo;
}

$codigo = gerarCodigo($conn);

$stmt = $conn->prepare("
INSERT INTO turma
(nome,codigo,professor_id)
VALUES(?,?,?)
");

$stmt->bind_param(
    "ssi",
    $nome,
    $codigo,
    $professor_id
);

$stmt->execute();

header("Location: ../professor/turmas.php");
exit();
