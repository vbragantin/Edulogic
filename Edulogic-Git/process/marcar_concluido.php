<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$usuario_id = $_SESSION['id'];

if (!isset($_GET['conteudo_id']) || !isset($_GET['modulo_id'])) {
    header("Location: ../aluno/dashboard-aluno.php");
    exit();
}

$conteudo_id = intval($_GET['conteudo_id']);
$modulo_id = intval($_GET['modulo_id']);

// Verificar se já existe registro
$check = $conn->prepare("
    SELECT id FROM progresso_conteudo 
    WHERE usuario_id = ? AND conteudo_id = ?
");
$check->bind_param("ii", $usuario_id, $conteudo_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {

    $stmt = $conn->prepare("
        INSERT INTO progresso_conteudo 
        (usuario_id, conteudo_id, concluido, data_conclusao)
        VALUES (?, ?, 1, NOW())
    ");
    $stmt->bind_param("ii", $usuario_id, $conteudo_id);
    $stmt->execute();
}

header("Location: ../aluno/ver_modulo.php?id=" . $modulo_id);
exit();