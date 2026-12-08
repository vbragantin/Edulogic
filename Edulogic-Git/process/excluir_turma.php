<?php

session_start();

if (
    !isset($_SESSION['id']) ||
    $_SESSION['tipo'] !== 'professor'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$professor_id = (int) $_SESSION['id'];


// =========================================
// VALIDAR ID DA TURMA
// =========================================

if (
    !isset($_POST['turma_id']) ||
    !is_numeric($_POST['turma_id'])
) {
    header("Location: ../professor/turmas.php");
    exit();
}

$turma_id = (int) $_POST['turma_id'];


// =========================================
// VERIFICAR SE A TURMA PERTENCE AO PROFESSOR
// =========================================

$stmt = $conn->prepare("
    SELECT id
    FROM turma
    WHERE id = ?
      AND professor_id = ?
    LIMIT 1
");

$stmt->bind_param(
    "ii",
    $turma_id,
    $professor_id
);

$stmt->execute();

$turma = $stmt
    ->get_result()
    ->fetch_assoc();


// Turma não existe ou pertence a outro professor
if (!$turma) {
    header("Location: ../professor/turmas.php");
    exit();
}


// =========================================
// INICIAR TRANSAÇÃO
// =========================================

$conn->begin_transaction();

try {

    /*
    =========================================
    RETIRAR OS ALUNOS DA TURMA

    Os alunos NÃO serão excluídos.
    Apenas deixam de pertencer à turma.
    =========================================
    */

    $stmtAlunos = $conn->prepare("
        UPDATE usuario
        SET turma_id = NULL
        WHERE turma_id = ?
          AND tipo = 'aluno'
    ");

    $stmtAlunos->bind_param(
        "i",
        $turma_id
    );

    $stmtAlunos->execute();


    // =========================================
    // EXCLUIR A TURMA
    // =========================================

    $stmtExcluir = $conn->prepare("
        DELETE FROM turma
        WHERE id = ?
          AND professor_id = ?
    ");

    $stmtExcluir->bind_param(
        "ii",
        $turma_id,
        $professor_id
    );

    $stmtExcluir->execute();


    // =========================================
    // CONFIRMAR ALTERAÇÕES
    // =========================================

    $conn->commit();


    // =========================================
    // VOLTAR PARA MINHAS TURMAS
    // =========================================

    header(
        "Location: ../professor/turmas.php?excluida=1"
    );

    exit();


} catch (Throwable $erro) {

    $conn->rollback();

    header(
        "Location: ../professor/turmas.php?erro=excluir"
    );

    exit();
}