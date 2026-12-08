<?php
session_start();

require "../config/conexao.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario = $_SESSION['id'];
$modulo = intval($_GET['modulo']);

$stmt = $conn->prepare("
INSERT INTO progresso_aula(usuario_id, modulo_id, concluido)
VALUES(?,?,1)
ON DUPLICATE KEY UPDATE
concluido=1,
data_conclusao=NOW()
");

$stmt->bind_param("ii",$usuario,$modulo);
$stmt->execute();

header("Location: ../aluno/ver_modulo.php?id=".$modulo."#atividades");
exit();