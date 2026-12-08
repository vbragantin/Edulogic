<?php

function moduloConcluido($conn, $usuario_id, $modulo_id)
{
    // Total de atividades do módulo
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM atividade
        WHERE modulo_id = ?
    ");

    $stmt->bind_param("i", $modulo_id);
    $stmt->execute();

    $total = $stmt->get_result()->fetch_assoc()['total'];

    if ($total == 0) {
        return false;
    }

    // Atividades concluídas pelo aluno
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS concluidas
        FROM progresso_atividade pa
        INNER JOIN atividade a
            ON a.id = pa.atividade_id
        WHERE
            pa.usuario_id = ?
            AND a.modulo_id = ?
            AND pa.concluido = 1
    ");

    $stmt->bind_param(
        "ii",
        $usuario_id,
        $modulo_id
    );

    $stmt->execute();

    $concluidas =
        $stmt->get_result()->fetch_assoc()['concluidas'];

    return ($concluidas >= $total);
}
function moduloLiberado($conn, $usuario_id, $ordemAtual)
{
    // Primeiro módulo sempre liberado
    if ($ordemAtual == 1) {
        return true;
    }

    // Descobrir o módulo anterior
    $stmt = $conn->prepare("
        SELECT id
        FROM modulo
        WHERE ordem = ?
    ");

    $ordemAnterior = $ordemAtual - 1;

    $stmt->bind_param("i", $ordemAnterior);
    $stmt->execute();

    $resultado = $stmt->get_result()->fetch_assoc();

    if (!$resultado) {
        return false;
    }

    return moduloConcluido($conn, $usuario_id, $resultado['id']);
}
function proximoModulo($modulos)
{
    foreach ($modulos as $modulo) {

        if ($modulo['liberado'] && !$modulo['concluido']) {
            return $modulo;
        }

    }

    return null;
}