<?php

session_start();
require "../config/conexao.php";

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

$professor_id = (int) $_SESSION['id'];

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

/*
|--------------------------------------------------------------------------
| VALIDAR ID
|--------------------------------------------------------------------------
*/

if ($id <= 0) {
    header("Location: ../professor/gerenciar_trilha.php");
    exit();
}


/*
|--------------------------------------------------------------------------
| BUSCAR CONTEÚDO
|--------------------------------------------------------------------------
| Também confirma que o conteúdo pertence a uma turma
| do professor logado.
*/

$stmt = $conn->prepare("
    SELECT
        c.id,
        c.modulo_id,
        c.tipo,
        c.arquivo
    FROM conteudo_modulo c
    INNER JOIN turma t
        ON t.id = c.turma_id
    WHERE c.id = ?
      AND t.professor_id = ?
    LIMIT 1
");

$stmt->bind_param(
    "ii",
    $id,
    $professor_id
);

$stmt->execute();

$result = $stmt->get_result();
$conteudo = $result->fetch_assoc();


/*
|--------------------------------------------------------------------------
| CONTEÚDO NÃO ENCONTRADO
|--------------------------------------------------------------------------
*/

if (!$conteudo) {
    header("Location: ../professor/gerenciar_trilha.php");
    exit();
}

$modulo_id = (int) $conteudo['modulo_id'];


/*
|--------------------------------------------------------------------------
| EXCLUIR DO BANCO
|--------------------------------------------------------------------------
*/

$stmtExcluir = $conn->prepare("
    DELETE FROM conteudo_modulo
    WHERE id = ?
");

$stmtExcluir->bind_param(
    "i",
    $id
);

if (!$stmtExcluir->execute()) {
    die("Erro ao excluir o conteúdo.");
}


/*
|--------------------------------------------------------------------------
| VOLTAR PARA GERENCIAR CONTEÚDO
|--------------------------------------------------------------------------
*/

header(
    "Location: ../professor/gerenciar_conteudo.php?modulo=" .
    $modulo_id
);

exit();

?>