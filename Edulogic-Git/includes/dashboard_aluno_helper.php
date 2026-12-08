<?php

function resumoAluno($conn, $usuario_id)
{
    /*
    ============================================================
    RESUMO POR ATIVIDADES CONCLUÍDAS
    ============================================================

    Cada atividade possui vários exercícios.

    O desempenho de uma atividade é:
        acertos / exercícios da atividade * 100

    O desempenho geral é a média do desempenho
    das atividades concluídas.
    */

    $sql = "
        SELECT
            COUNT(*) AS total_atividades,
            ROUND(AVG(desempenho_atividade), 2) AS desempenho
        FROM (
            SELECT
                a.id AS atividade_id,

                (
                    SUM(
                        CASE
                            WHEN r.acertou = 1 THEN 1
                            ELSE 0
                        END
                    )
                    /
                    NULLIF(COUNT(e.id), 0)
                ) * 100 AS desempenho_atividade

            FROM progresso_atividade pa

            INNER JOIN atividade a
                ON a.id = pa.atividade_id

            INNER JOIN exercicio e
                ON e.atividade_id = a.id

            LEFT JOIN resultado r
                ON r.exercicio_id = e.id
                AND r.usuario_id = pa.usuario_id

            WHERE pa.usuario_id = ?
              AND pa.concluido = 1

            GROUP BY a.id

        ) AS atividades_concluidas
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();

    $dados = $stmt->get_result()->fetch_assoc();

    $total_atividades =
        intval($dados['total_atividades'] ?? 0);

    $desempenho =
        floatval($dados['desempenho'] ?? 0);

    return [
        'total_atividades' => $total_atividades,
        'desempenho' => $desempenho
    ];
}
function graficoAluno($conn, $usuario_id)
{
    $sql = "
        SELECT
            m.id,
            m.titulo,
            m.ordem,

            ROUND(
                IFNULL(
                    AVG(atividade_resultado.desempenho_atividade),
                    0
                ),
                2
            ) AS media

        FROM modulo m

        LEFT JOIN (
            SELECT
                a.id AS atividade_id,
                a.modulo_id,

                (
                    SUM(
                        CASE
                            WHEN r.acertou = 1 THEN 1
                            ELSE 0
                        END
                    )
                    /
                    NULLIF(COUNT(e.id), 0)
                ) * 100 AS desempenho_atividade

            FROM progresso_atividade pa

            INNER JOIN atividade a
                ON a.id = pa.atividade_id

            INNER JOIN exercicio e
                ON e.atividade_id = a.id

            LEFT JOIN resultado r
                ON r.exercicio_id = e.id
                AND r.usuario_id = pa.usuario_id

            WHERE pa.usuario_id = ?
              AND pa.concluido = 1

            GROUP BY
                a.id,
                a.modulo_id

        ) AS atividade_resultado
            ON atividade_resultado.modulo_id = m.id

        GROUP BY
            m.id,
            m.titulo,
            m.ordem

        ORDER BY
            m.ordem
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();

    $res = $stmt->get_result();

    $labels = [];
    $medias = [];

    while ($row = $res->fetch_assoc()) {

        $labels[] = $row['titulo'];
        $medias[] = (float) $row['media'];
    }

    return [
        'labels' => $labels,
        'medias' => $medias
    ];
}
function listarModulosAluno($conn, $usuario_id)
{
    $sql = "
        SELECT
            m.id,
            m.titulo,
            m.descricao,
            m.nivel,
            m.cor,
            m.ordem,
            IFNULL(pa.concluido,0) AS concluido

        FROM modulo m

        LEFT JOIN progresso_aula pa
            ON pa.modulo_id = m.id
            AND pa.usuario_id = ?

        ORDER BY m.ordem
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $modulos = [];

    while ($m = $resultado->fetch_assoc()) {

        $m['concluido'] = ($m['concluido'] == 1);

        $m['percentual'] = $m['concluido'] ? 100 : 0;

        $m['liberado'] = moduloLiberado(
            $conn,
            $usuario_id,
            $m['ordem']
        );

        $modulos[] = $m;
    }

    return $modulos;
}

function progressoTrilha($modulos)
{
    $total = count($modulos);
    $concluidos = 0;

    foreach ($modulos as $m) {

        if ($m['concluido']) {
            $concluidos++;
        }

    }

    $percentual = ($total > 0)
        ? round(($concluidos / $total) * 100)
        : 0;

    return [
        'total' => $total,
        'concluidos' => $concluidos,
        'percentual' => $percentual
    ];
}

