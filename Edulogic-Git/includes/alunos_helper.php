<?php

/*
============================================================
LISTAR ALUNOS
============================================================
*/

function listarAlunos($conn, $professor_id)
{
    $sql = "
        SELECT
            u.id,
            u.nome,
            u.email
        FROM usuario u
        INNER JOIN turma t
            ON u.turma_id = t.id
        WHERE
            u.tipo = 'aluno'
            AND t.professor_id = ?
        ORDER BY u.nome ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $professor_id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $alunos = [];


    /*
    ========================================================
    TOTAL DE MÓDULOS
    ========================================================
    */

    $stmtTotalModulos = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM modulo
    ");

    $stmtTotalModulos->execute();

    $totalModulos =
        $stmtTotalModulos
            ->get_result()
            ->fetch_assoc()['total'] ?? 0;


    /*
    ========================================================
    PROCESSAR CADA ALUNO
    ========================================================
    */

    while ($aluno = $resultado->fetch_assoc()) {

        $usuario_id = (int) $aluno['id'];


        /*
        ====================================================
        MÓDULOS CONCLUÍDOS
        ====================================================
        */

        $stmtConcluidos = $conn->prepare("
            SELECT COUNT(*) AS concluidos
            FROM progresso_aula
            WHERE usuario_id = ?
              AND concluido = 1
        ");

        $stmtConcluidos->bind_param(
            "i",
            $usuario_id
        );

        $stmtConcluidos->execute();

        $concluidos =
            $stmtConcluidos
                ->get_result()
                ->fetch_assoc()['concluidos'] ?? 0;


        /*
        ====================================================
        PERCENTUAL DA TRILHA
        ====================================================
        */

        $percentual = 0;

        if ($totalModulos > 0) {

            $percentual = round(
                ($concluidos / $totalModulos) * 100
            );
        }


        /*
        ====================================================
        MÓDULO ATUAL
        ====================================================
        */

        $stmtAtual = $conn->prepare("
            SELECT
                m.titulo
            FROM modulo m

            LEFT JOIN progresso_aula pa
                ON pa.modulo_id = m.id
                AND pa.usuario_id = ?

            WHERE IFNULL(pa.concluido, 0) = 0

            ORDER BY m.ordem ASC

            LIMIT 1
        ");

        $stmtAtual->bind_param(
            "i",
            $usuario_id
        );

        $stmtAtual->execute();

        $moduloAtual =
            $stmtAtual
                ->get_result()
                ->fetch_assoc();


        if ($moduloAtual) {

            $nomeModuloAtual =
                $moduloAtual['titulo'];

        } else {

            $nomeModuloAtual =
                "Todos os módulos concluídos 🎉";
        }


        /*
        ====================================================
        DESEMPENHO POR ATIVIDADES
        ====================================================

        Primeiro calcula o percentual de cada atividade
        concluída.

        Depois calcula a média dessas atividades.
        ====================================================
        */

        $stmtDesempenho = $conn->prepare("
            SELECT
                COUNT(*) AS total_atividades,
                ROUND(
                    COALESCE(
                        AVG(desempenho_atividade),
                        0
                    ),
                    2
                ) AS media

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
        ");

        $stmtDesempenho->bind_param(
            "i",
            $usuario_id
        );

        $stmtDesempenho->execute();

        $desempenho =
            $stmtDesempenho
                ->get_result()
                ->fetch_assoc();


        $totalAtividades =
            (int) ($desempenho['total_atividades'] ?? 0);

        $media =
            (float) ($desempenho['media'] ?? 0);


        /*
        ====================================================
        ADICIONAR DADOS
        ====================================================
        */

        $aluno['total_modulos'] =
            $totalModulos;

        $aluno['concluidos'] =
            $concluidos;

        $aluno['percentual'] =
            $percentual;

        $aluno['modulo_atual'] =
            $nomeModuloAtual;

        $aluno['total_atividades'] =
            $totalAtividades;

        $aluno['media'] =
            $media;


        $alunos[] = $aluno;
    }


    return $alunos;
}


/*
============================================================
BUSCAR UM ALUNO
============================================================
*/

function buscarAluno($conn, $aluno_id, $professor_id)
{
    $sql = "
        SELECT
            u.id,
            u.nome,
            u.email
        FROM usuario u
        INNER JOIN turma t
            ON u.turma_id = t.id
        WHERE
            u.id = ?
            AND u.tipo = 'aluno'
            AND t.professor_id = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param(
        "ii",
        $aluno_id,
        $professor_id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    return $resultado->fetch_assoc();
}


/*
============================================================
RESUMO DO ALUNO
============================================================
*/

function resumoAlunoProfessor($conn, $usuario_id)
{
    $sql = "
        SELECT
            COUNT(*) AS total_atividades,

            ROUND(
                COALESCE(
                    AVG(desempenho_atividade),
                    0
                ),
                2
            ) AS desempenho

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

    $stmt->bind_param(
        "i",
        $usuario_id
    );

    $stmt->execute();

    $resultado =
        $stmt->get_result()->fetch_assoc();

    return [
        'total_atividades' =>
            (int) ($resultado['total_atividades'] ?? 0),

        'desempenho' =>
            (float) ($resultado['desempenho'] ?? 0)
    ];
}


/*
============================================================
MÓDULOS DO ALUNO
============================================================
*/

function modulosAlunoProfessor($conn, $aluno_id)
{
    $sql = "
        SELECT
            m.id,
            m.titulo,
            m.descricao,
            m.nivel,
            m.cor,
            m.ordem,

            IFNULL(pa.concluido, 0) AS concluido

        FROM modulo m

        LEFT JOIN progresso_aula pa
            ON pa.modulo_id = m.id
            AND pa.usuario_id = ?

        ORDER BY m.ordem ASC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $aluno_id
    );

    $stmt->execute();

    $resultado = $stmt->get_result();

    $modulos = [];

    while ($m = $resultado->fetch_assoc()) {

        /*
        ====================================================
        CONCLUSÃO
        ====================================================
        */

        $m['concluido'] = ($m['concluido'] == 1);


        /*
        ====================================================
        PERCENTUAL
        ====================================================
        */

        $m['percentual'] =
            $m['concluido'] ? 100 : 0;


        /*
        ====================================================
        MÓDULO LIBERADO
        ====================================================

        Primeiro módulo:
        sempre liberado.

        Demais módulos:
        só ficam liberados se o módulo anterior
        estiver concluído.
        ====================================================
        */

        if ($m['ordem'] == 1) {

            $m['liberado'] = true;
        } else {

            $ordemAnterior = $m['ordem'] - 1;

            $stmtAnterior = $conn->prepare("
                SELECT
                    id
                FROM modulo
                WHERE ordem = ?
                LIMIT 1
            ");

            $stmtAnterior->bind_param(
                "i",
                $ordemAnterior
            );

            $stmtAnterior->execute();

            $moduloAnterior =
                $stmtAnterior
                ->get_result()
                ->fetch_assoc();


            if ($moduloAnterior) {

                $stmtConclusao = $conn->prepare("
                    SELECT
                        concluido
                    FROM progresso_aula
                    WHERE usuario_id = ?
                      AND modulo_id = ?
                    LIMIT 1
                ");

                $stmtConclusao->bind_param(
                    "ii",
                    $aluno_id,
                    $moduloAnterior['id']
                );

                $stmtConclusao->execute();

                $resultadoAnterior =
                    $stmtConclusao
                    ->get_result()
                    ->fetch_assoc();


                $m['liberado'] =
                    ($resultadoAnterior &&
                        $resultadoAnterior['concluido'] == 1);
            } else {

                $m['liberado'] = false;
            }
        }


        $modulos[] = $m;
    }


    return $modulos;
}


/*
============================================================
TRILHA DO ALUNO
============================================================
*/

function trilhaAlunoProfessor($modulos)
{
    $total =
        count($modulos);

    $concluidos = 0;

    foreach ($modulos as $m) {

        if ($m['concluido']) {
            $concluidos++;
        }
    }

    $percentual = 0;

    if ($total > 0) {

        $percentual =
            round(
                ($concluidos / $total) * 100
            );
    }

    return [
        'total' => $total,
        'concluidos' => $concluidos,
        'percentual' => $percentual
    ];
}


/*
============================================================
GRÁFICO DE DESEMPENHO POR MÓDULO
============================================================

Aqui usamos a tabela resultado.

resultado
   ↓
exercicio
   ↓
modulo

Se o aluno ainda não possui exercícios respondidos
em determinado módulo, o valor será 0%.
============================================================
*/

function graficoAlunoProfessor($conn, $usuario_id)
{
    $sql = "
        SELECT
            m.id,
            m.titulo,
            m.ordem,

            ROUND(
                COALESCE(
                    AVG(
                        atividade_resultado.desempenho_atividade
                    ),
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

    $stmt->bind_param(
        "i",
        $usuario_id
    );

    $stmt->execute();

    $resultado =
        $stmt->get_result();

    $labels = [];
    $medias = [];

    while ($row = $resultado->fetch_assoc()) {

        $labels[] =
            $row['titulo'];

        $medias[] =
            (float) $row['media'];
    }

    return [
        'labels' => $labels,
        'medias' => $medias
    ];
}


/*
============================================================
PRÓXIMO MÓDULO
============================================================
*/

function proximoModuloProfessor($modulos)
{
    foreach ($modulos as $modulo) {

        if (!$modulo['concluido']) {

            return $modulo;
        }
    }

    return null;
}


/*
============================================================
DADOS COMPLETOS DO ALUNO
============================================================
*/

function dadosCompletosAluno($conn, $aluno_id)
{
    /*
    --------------------------------------------
    RESUMO
    --------------------------------------------
    */

    $resumo =
        resumoAlunoProfessor(
            $conn,
            $aluno_id
        );


    /*
    --------------------------------------------
    MÓDULOS
    --------------------------------------------
    */

    $modulos =
        modulosAlunoProfessor(
            $conn,
            $aluno_id
        );


    /*
    --------------------------------------------
    TRILHA
    --------------------------------------------
    */

    $trilha =
        trilhaAlunoProfessor(
            $modulos
        );


    /*
    --------------------------------------------
    GRÁFICO
    --------------------------------------------
    */

    $grafico =
        graficoAlunoProfessor(
            $conn,
            $aluno_id
        );


    /*
    --------------------------------------------
    PRÓXIMO MÓDULO
    --------------------------------------------
    */

    $proximo =
        proximoModuloProfessor(
            $modulos
        );


    return [
        'resumo' => $resumo,
        'modulos' => $modulos,
        'trilha' => $trilha,
        'grafico' => $grafico,
        'proximo' => $proximo
    ];
}


/*
============================================================
HISTÓRICO DE EXERCÍCIOS
============================================================
*/

function historicoExercicios($conn, $aluno_id)
{
    $sql = "
        SELECT

            m.titulo AS modulo,

            e.pergunta,

            r.acertou

        FROM resultado r

        INNER JOIN exercicio e
            ON e.id = r.exercicio_id

        INNER JOIN modulo m
            ON m.id = e.modulo_id

        WHERE r.usuario_id = ?

        ORDER BY
            m.ordem ASC,
            r.id DESC
    ";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "i",
        $aluno_id
    );

    $stmt->execute();

    return $stmt->get_result();
}
