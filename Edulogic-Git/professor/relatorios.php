<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$professorId = (int) $_SESSION['id'];


/*
|--------------------------------------------------------------------------
| DADOS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmtProfessor = $conn->prepare("
    SELECT nome
    FROM usuario
    WHERE id = ?
    LIMIT 1
");

$stmtProfessor->bind_param("i", $professorId);
$stmtProfessor->execute();

$professor =
    $stmtProfessor
    ->get_result()
    ->fetch_assoc();

$nomeProfessor =
    $professor['nome'] ?? 'Professor';

$partesNome =
    preg_split('/\s+/', trim($nomeProfessor));

$iniciaisProfessor = '';

if (!empty($partesNome[0])) {
    $iniciaisProfessor .= mb_strtoupper(
        mb_substr($partesNome[0], 0, 1)
    );
}

if (count($partesNome) > 1) {
    $iniciaisProfessor .= mb_strtoupper(
        mb_substr(
            $partesNome[count($partesNome) - 1],
            0,
            1
        )
    );
}


/*
|--------------------------------------------------------------------------
| TOTAL DE ALUNOS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total

    FROM usuario u

    INNER JOIN turma t
        ON t.id = u.turma_id

    WHERE u.tipo = 'aluno'
      AND t.professor_id = ?
");

$stmt->bind_param("i", $professorId);
$stmt->execute();

$totalAlunos =
    (int) (
        $stmt
            ->get_result()
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| TOTAL DE MÓDULOS
|--------------------------------------------------------------------------
*/

$resultado =
    $conn->query("
        SELECT COUNT(*) AS total
        FROM modulo
    ");

$totalModulos =
    (int) (
        $resultado
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| TOTAL DE CONTEÚDOS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total

    FROM conteudo_modulo cm

    INNER JOIN turma t
        ON t.id = cm.turma_id

    WHERE t.professor_id = ?
");

$stmt->bind_param("i", $professorId);
$stmt->execute();

$totalConteudos =
    (int) (
        $stmt
            ->get_result()
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| TOTAL DE ATIVIDADES CONCLUÍDAS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total

    FROM progresso_atividade pa

    INNER JOIN usuario u
        ON u.id = pa.usuario_id
        AND u.tipo = 'aluno'

    INNER JOIN turma t
        ON t.id = u.turma_id

    WHERE pa.concluido = 1
      AND t.professor_id = ?
");

$stmt->bind_param("i", $professorId);
$stmt->execute();

$totalAtividades =
    (int) (
        $stmt
            ->get_result()
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| MÉDIA GERAL
|--------------------------------------------------------------------------
| Cada atividade concluída gera um percentual.
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT
        ROUND(
            COALESCE(
                AVG(desempenho_atividade),
                0
            ),
            2
        ) AS media

    FROM (

        SELECT
            pa.usuario_id,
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

        INNER JOIN usuario u
            ON u.id = pa.usuario_id
            AND u.tipo = 'aluno'

        INNER JOIN turma t
            ON t.id = u.turma_id

        INNER JOIN atividade a
            ON a.id = pa.atividade_id

        INNER JOIN exercicio e
            ON e.atividade_id = a.id

        LEFT JOIN resultado r
            ON r.exercicio_id = e.id
            AND r.usuario_id = pa.usuario_id

        WHERE pa.concluido = 1
          AND t.professor_id = ?

        GROUP BY
            pa.usuario_id,
            a.id

    ) AS atividades_concluidas
");

$stmt->bind_param("i", $professorId);
$stmt->execute();

$mediaGeral =
    (float) (
        $stmt
            ->get_result()
            ->fetch_assoc()['media']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| DESEMPENHO POR MÓDULO
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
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
            pa.usuario_id,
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

        INNER JOIN usuario u
            ON u.id = pa.usuario_id
            AND u.tipo = 'aluno'

        INNER JOIN turma t
            ON t.id = u.turma_id

        INNER JOIN atividade a
            ON a.id = pa.atividade_id

        INNER JOIN exercicio e
            ON e.atividade_id = a.id

        LEFT JOIN resultado r
            ON r.exercicio_id = e.id
            AND r.usuario_id = pa.usuario_id

        WHERE pa.concluido = 1
          AND t.professor_id = ?

        GROUP BY
            pa.usuario_id,
            a.id,
            a.modulo_id

    ) AS atividade_resultado
        ON atividade_resultado.modulo_id = m.id

    GROUP BY
        m.id,
        m.titulo,
        m.ordem

    ORDER BY m.ordem
");

$stmt->bind_param("i", $professorId);
$stmt->execute();

$res =
    $stmt->get_result();

$labelsModulo = [];
$mediasModulo = [];

while ($row = $res->fetch_assoc()) {

    $labelsModulo[] =
        $row['titulo'];

    $mediasModulo[] =
        (float) $row['media'];
}


/*
|--------------------------------------------------------------------------
| DESEMPENHO DOS ALUNOS
|--------------------------------------------------------------------------
*/

$stmtRanking = $conn->prepare("
    SELECT
        u.id,
        u.nome,

        COUNT(
            atividade_resultado.atividade_id
        ) AS atividades,

        ROUND(
            COALESCE(
                AVG(
                    atividade_resultado.desempenho_atividade
                ),
                0
            ),
            2
        ) AS media

    FROM usuario u

    INNER JOIN turma t
        ON t.id = u.turma_id

    LEFT JOIN (

        SELECT
            pa.usuario_id,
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

        WHERE pa.concluido = 1

        GROUP BY
            pa.usuario_id,
            a.id

    ) AS atividade_resultado
        ON atividade_resultado.usuario_id = u.id

    WHERE u.tipo = 'aluno'
      AND t.professor_id = ?

    GROUP BY
        u.id,
        u.nome

    ORDER BY media DESC

    LIMIT 10
");

$stmtRanking->bind_param(
    "i",
    $professorId
);

$stmtRanking->execute();

$ranking =
    $stmtRanking->get_result();


/*
|--------------------------------------------------------------------------
| MÓDULOS COM MAIOR DIFICULDADE
|--------------------------------------------------------------------------
*/

$stmtDificeis = $conn->prepare("
    SELECT
        m.id,
        m.titulo,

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
            pa.usuario_id,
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

        INNER JOIN usuario u
            ON u.id = pa.usuario_id
            AND u.tipo = 'aluno'

        INNER JOIN turma t
            ON t.id = u.turma_id

        INNER JOIN atividade a
            ON a.id = pa.atividade_id

        INNER JOIN exercicio e
            ON e.atividade_id = a.id

        LEFT JOIN resultado r
            ON r.exercicio_id = e.id
            AND r.usuario_id = pa.usuario_id

        WHERE pa.concluido = 1
          AND t.professor_id = ?

        GROUP BY
            pa.usuario_id,
            a.id,
            a.modulo_id

    ) AS atividade_resultado
        ON atividade_resultado.modulo_id = m.id

    GROUP BY
        m.id,
        m.titulo

    HAVING COUNT(
        atividade_resultado.atividade_id
    ) > 0

    ORDER BY media ASC

    LIMIT 5
");

$stmtDificeis->bind_param(
    "i",
    $professorId
);

$stmtDificeis->execute();

$modulosDificeis =
    $stmtDificeis->get_result();


/*
|--------------------------------------------------------------------------
| ALUNO COM MAIOR MÉDIA
|--------------------------------------------------------------------------
*/

$stmtMelhorAluno = $conn->prepare("
    SELECT
        u.id,
        u.nome,

        ROUND(
            AVG(
                atividade_resultado.desempenho_atividade
            ),
            2
        ) AS media

    FROM usuario u

    INNER JOIN turma t
        ON t.id = u.turma_id

    INNER JOIN (

        SELECT
            pa.usuario_id,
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

        WHERE pa.concluido = 1

        GROUP BY
            pa.usuario_id,
            a.id

    ) AS atividade_resultado
        ON atividade_resultado.usuario_id = u.id

    WHERE u.tipo = 'aluno'
      AND t.professor_id = ?

    GROUP BY
        u.id,
        u.nome

    ORDER BY media DESC

    LIMIT 1
");

$stmtMelhorAluno->bind_param(
    "i",
    $professorId
);

$stmtMelhorAluno->execute();

$melhorAluno =
    $stmtMelhorAluno
    ->get_result()
    ->fetch_assoc();


/*
|--------------------------------------------------------------------------
| ALUNOS ABAIXO DE 50%
|--------------------------------------------------------------------------
| Somente alunos que já concluíram pelo menos uma atividade.
|--------------------------------------------------------------------------
*/

$stmtRisco = $conn->prepare("
    SELECT COUNT(*) AS total

    FROM (

        SELECT
            u.id,

            AVG(
                atividade_resultado.desempenho_atividade
            ) AS media

        FROM usuario u

        INNER JOIN turma t
            ON t.id = u.turma_id

        INNER JOIN (

            SELECT
                pa.usuario_id,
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

            WHERE pa.concluido = 1

            GROUP BY
                pa.usuario_id,
                a.id

        ) AS atividade_resultado
            ON atividade_resultado.usuario_id = u.id

        WHERE u.tipo = 'aluno'
          AND t.professor_id = ?

        GROUP BY u.id

        HAVING media < 50

    ) AS alunos_abaixo
");

$stmtRisco->bind_param(
    "i",
    $professorId
);

$stmtRisco->execute();

$alunosRisco =
    (int) (
        $stmtRisco
            ->get_result()
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| MÓDULO CRÍTICO
|--------------------------------------------------------------------------
*/

$stmtModuloCritico = $conn->prepare("
    SELECT
        m.id,
        m.titulo,

        ROUND(
            AVG(
                atividade_resultado.desempenho_atividade
            ),
            2
        ) AS media

    FROM modulo m

    INNER JOIN (

        SELECT
            pa.usuario_id,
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

        INNER JOIN usuario u
            ON u.id = pa.usuario_id
            AND u.tipo = 'aluno'

        INNER JOIN turma t
            ON t.id = u.turma_id

        INNER JOIN atividade a
            ON a.id = pa.atividade_id

        INNER JOIN exercicio e
            ON e.atividade_id = a.id

        LEFT JOIN resultado r
            ON r.exercicio_id = e.id
            AND r.usuario_id = pa.usuario_id

        WHERE pa.concluido = 1
          AND t.professor_id = ?

        GROUP BY
            pa.usuario_id,
            a.id,
            a.modulo_id

    ) AS atividade_resultado
        ON atividade_resultado.modulo_id = m.id

    GROUP BY
        m.id,
        m.titulo

    ORDER BY media ASC

    LIMIT 1
");

$stmtModuloCritico->bind_param(
    "i",
    $professorId
);

$stmtModuloCritico->execute();

$moduloCritico =
    $stmtModuloCritico
    ->get_result()
    ->fetch_assoc();


/*
|--------------------------------------------------------------------------
| EVOLUÇÃO DAS RESPOSTAS
|--------------------------------------------------------------------------
| Mantemos este gráfico baseado na data das respostas,
| pois é a informação temporal disponível no banco.
|--------------------------------------------------------------------------
*/

$stmtEvolucao = $conn->prepare("
    SELECT
        DATE(r.data) AS dia,

        ROUND(
            AVG(r.acertou) * 100,
            2
        ) AS media

    FROM resultado r

    INNER JOIN usuario u
        ON u.id = r.usuario_id
        AND u.tipo = 'aluno'

    INNER JOIN turma t
        ON t.id = u.turma_id

    WHERE t.professor_id = ?

    GROUP BY DATE(r.data)

    ORDER BY DATE(r.data)
");

$stmtEvolucao->bind_param(
    "i",
    $professorId
);

$stmtEvolucao->execute();

$res =
    $stmtEvolucao->get_result();

$datas = [];
$medias = [];

while ($row = $res->fetch_assoc()) {

    $datas[] =
        date(
            "d/m",
            strtotime($row['dia'])
        );

    $medias[] =
        (float) $row['media'];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relatórios | EduLogic</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/relatorios.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="../css/sidebar.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

    <div class="app-layout">

        <!-- =========================================
         SIDEBAR
    ========================================== -->

        <?php
        $paginaAtiva = 'relatorios';
        include "../includes/sidebar_professor.php";
        ?>


        <!-- =========================================
         CONTEÚDO
    ========================================== -->

        <main class="main-content">

            <!-- TOPBAR -->

            <header class="topbar">

                <div class="topbar-title">

                    <div class="page-icon">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                    <div>
                        <h1>Relatórios</h1>
                        <p>
                            Análise geral do desempenho da plataforma.
                        </p>
                    </div>

                </div>

                <div class="topbar-user">

                    <button class="notification-button" type="button">
                        <i class="fa-regular fa-bell"></i>
                        <span></span>
                    </button>

                    <div class="professor-avatar">
                        <?php echo htmlspecialchars($iniciaisProfessor); ?>
                    </div>

                    <div class="professor-info">
                        <strong>
                            <?php echo htmlspecialchars($nomeProfessor); ?>
                        </strong>
                        <small>Professor</small>
                    </div>

                </div>

            </header>


            <div class="page-content">

                <!-- =========================================
                 CABEÇALHO DA PÁGINA
            ========================================== -->

                <section class="relatorio-header">

                    <div>

                        <div class="relatorio-titulo">

                            <div class="relatorio-icon">
                                <i class="fa-solid fa-chart-simple"></i>
                            </div>

                            <div>
                                <h2>Visão Geral da Plataforma</h2>
                                <p>
                                    Acompanhe os principais indicadores de
                                    desempenho e evolução dos alunos.
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="periodo-box">

                        <div class="periodo-icon">
                            <i class="fa-regular fa-calendar"></i>
                        </div>

                        <div>
                            <span>Período</span>

                            <select>
                                <option>Todo o período</option>
                            </select>
                        </div>

                    </div>

                </section>


                <!-- =========================================
                 INDICADORES
            ========================================== -->

                <section class="cards-dashboard">

                    <div class="card-info">

                        <div class="card-info-icon azul">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div>
                            <h3><?php echo $totalAlunos; ?></h3>
                            <span>Alunos</span>
                        </div>

                    </div>


                    <div class="card-info">

                        <div class="card-info-icon verde">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <div>
                            <h3><?php echo $totalModulos; ?></h3>
                            <span>Módulos</span>
                        </div>

                    </div>


                    <div class="card-info">

                        <div class="card-info-icon roxo">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>

                        <div>
                            <h3><?php echo $totalAtividades; ?></h3>
                            <span>Atividades Concluídas</span>
                        </div>

                    </div>


                    <div class="card-info">

                        <div class="card-info-icon vermelho">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>

                        <div>
                            <h3><?php echo $mediaGeral; ?>%</h3>
                            <span>Média Geral</span>
                        </div>

                    </div>

                </section>


                <!-- =========================================
                 DESEMPENHO POR MÓDULO
            ========================================== -->

                <section class="relatorio-card grafico-modulos">

                    <div class="card-header">

                        <div class="card-header-icon azul-claro">
                            <i class="fa-solid fa-chart-column"></i>
                        </div>

                        <div>
                            <h2>Desempenho por Módulo</h2>
                            <p>
                                Média de desempenho das atividades concluídas em cada módulo.
                            </p>
                        </div>

                    </div>

                    <div class="chart-container chart-modulos">
                        <canvas id="graficoModulo"></canvas>
                    </div>

                </section>


                <!-- =========================================
                 INSIGHTS
            ========================================== -->

                <section class="relatorio-card insights-card">

                    <div class="section-title">
                        <span>💡</span>

                        <div>
                            <h2>Insights da Plataforma</h2>
                            <p>
                                Indicadores importantes para acompanhamento
                                da aprendizagem.
                            </p>
                        </div>
                    </div>

                    <div class="insights-grid">

                        <div class="insight-item">

                            <div class="insight-icon trofeu">
                                <i class="fa-solid fa-trophy"></i>
                            </div>

                            <div>
                                <strong>Maior média</strong>

                                <span>
                                    <?php
                                    echo htmlspecialchars(
                                        $melhorAluno['nome'] ?? '-'
                                    );
                                    ?>
                                </span>

                                <small>
                                    <?php echo $melhorAluno['media'] ?? 0; ?>%
                                </small>
                            </div>

                        </div>


                        <div class="insight-item">

                            <div class="insight-icon alerta">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>

                            <div>
                                <strong>Alunos abaixo de 50%</strong>
                                <span><?php echo $alunosRisco; ?></span>
                            </div>

                        </div>


                        <div class="insight-item">

                            <div class="insight-icon modulo">
                                <i class="fa-solid fa-book"></i>
                            </div>

                            <div>
                                <strong>Módulo crítico</strong>

                                <span>
                                    <?php
                                    echo htmlspecialchars(
                                        $moduloCritico['titulo'] ?? '-'
                                    );
                                    ?>
                                </span>

                                <small>
                                    <?php echo $moduloCritico['media'] ?? 0; ?>%
                                </small>
                            </div>

                        </div>


                        <div class="insight-item">

                            <div class="insight-icon documento">
                                <i class="fa-solid fa-file-pen"></i>
                            </div>

                            <div>
                                <strong>Atividades Concluídas</strong>
                                <span><?php echo $totalAtividades; ?></span>
                            </div>

                        </div>

                    </div>

                </section>


                <!-- =========================================
                 EVOLUÇÃO
            ========================================== -->

                <section class="relatorio-card">

                    <div class="card-header">

                        <div class="card-header-icon verde-claro">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>

                        <div>
                            <h2>Evolução das Respostas</h2>
                            <p>
                                Percentual de acertos nas respostas registradas ao longo do tempo.
                            </p>
                        </div>

                    </div>

                    <div class="chart-container chart-evolucao">
                        <canvas id="graficoEvolucao"></canvas>
                    </div>

                </section>


                <!-- =========================================
                 TABELAS
            ========================================== -->

                <section class="grid-relatorios">

                    <!-- ALUNOS -->

                    <div class="relatorio-card card-tabela">

                        <div class="card-header">

                            <div class="card-header-icon roxo-claro">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <div>
                                <h2>Desempenho dos Alunos</h2>
                                <p>
                                    Média de desempenho das atividades concluídas por aluno. </p>
                            </div>

                        </div>

                        <div class="table-wrapper">

                            <table>

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Aluno</th>
                                        <th>Desempenho</th>
                                        <th>Atividades</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    $posicao = 1;

                                    while ($aluno = $ranking->fetch_assoc()):
                                    ?>

                                        <tr>

                                            <td>
                                                <?php echo $posicao++; ?>
                                            </td>

                                            <td class="nome-aluno">
                                                <?php
                                                echo htmlspecialchars(
                                                    $aluno['nome']
                                                );
                                                ?>
                                            </td>

                                            <td>
                                                <span class="media-badge">
                                                    <?php echo $aluno['media']; ?>%
                                                </span>
                                            </td>

                                            <td>
                                                <?php echo $aluno['atividades']; ?>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>


                    <!-- MÓDULOS -->

                    <div class="relatorio-card card-tabela">

                        <div class="card-header">

                            <div class="card-header-icon vermelho-claro">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>

                            <div>
                                <h2>Módulos com Maior Dificuldade</h2>
                                <p>
                                    Módulos com menores médias de desempenho.
                                </p>
                            </div>

                        </div>

                        <div class="table-wrapper">

                            <table>

                                <thead>
                                    <tr>
                                        <th>Módulo</th>
                                        <th>Média</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php
                                    while ($m = $modulosDificeis->fetch_assoc()):
                                    ?>

                                        <tr>

                                            <td>
                                                <?php
                                                echo htmlspecialchars(
                                                    $m['titulo']
                                                );
                                                ?>
                                            </td>

                                            <td>
                                                <span class="dificuldade-badge">
                                                    <?php echo $m['media']; ?>%
                                                </span>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </section>

            </div>

        </main>

    </div>


    <script>
        const labelsModulo =
            <?php echo json_encode(
                $labelsModulo,
                JSON_UNESCAPED_UNICODE
            ); ?>;

        const mediasModulo =
            <?php echo json_encode(
                array_map('floatval', $mediasModulo)
            ); ?>;

        const datasEvolucao =
            <?php echo json_encode(
                $datas,
                JSON_UNESCAPED_UNICODE
            ); ?>;

        const mediasEvolucao =
            <?php echo json_encode(
                array_map('floatval', $medias)
            ); ?>;


        // =========================================
        // GRÁFICO POR MÓDULO
        // =========================================

        const ctxModulo =
            document.getElementById("graficoModulo");

        new Chart(ctxModulo, {

            type: "bar",

            data: {
                labels: labelsModulo,

                datasets: [{
                    data: mediasModulo,

                    backgroundColor: [
                        "#3498db",
                        "#2ecc71",
                        "#f39c12",
                        "#9b59b6",
                        "#e74c3c",
                        "#1abc9c",
                        "#34495e",
                        "#f1c40f",
                        "#3498db",
                        "#2ecc71",
                        "#f39c12"
                    ],

                    borderRadius: 6,
                    borderSkipped: false
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return " Média: " +
                                    context.parsed.y.toFixed(2) +
                                    "%";
                            }
                        }
                    }
                },

                scales: {

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: "#65758b",

                            font: {
                                family: "Poppins",
                                size: 12
                            },

                            autoSkip: false,
                            maxRotation: 25,
                            minRotation: 25
                        }
                    },

                    y: {
                        beginAtZero: true,
                        max: 100,

                        ticks: {
                            stepSize: 20,
                            color: "#718096",

                            font: {
                                family: "Poppins",
                                size: 12
                            }
                        },

                        grid: {
                            color: "#edf1f5"
                        },

                        border: {
                            display: false
                        }
                    }
                }
            }
        });

        // =========================================
        // EVOLUÇÃO
        // =========================================

        const ctxEvolucao =
            document.getElementById("graficoEvolucao");

        new Chart(ctxEvolucao, {

            type: "line",

            data: {

                labels: datasEvolucao,

                datasets: [{

                    data: mediasEvolucao,

                    borderColor: "#2388f2",

                    backgroundColor: "rgba(35, 136, 242, 0.12)",

                    borderWidth: 2.5,

                    fill: true,

                    tension: 0.35,

                    pointRadius: 4,

                    pointHoverRadius: 6,

                    pointBackgroundColor: "#ffffff",

                    pointBorderColor: "#2388f2",

                    pointBorderWidth: 2

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {
                                return " Média: " +
                                    context.parsed.y.toFixed(2) +
                                    "%";
                            }

                        }

                    }

                },

                scales: {

                    x: {

                        grid: {
                            color: "#edf1f5"
                        },

                        ticks: {

                            color: "#718096",

                            font: {
                                family: "Poppins",
                                size: 12
                            }

                        }

                    },

                    y: {

                        beginAtZero: true,
                        max: 100,

                        ticks: {

                            stepSize: 20,

                            color: "#718096",

                            font: {
                                family: "Poppins",
                                size: 12
                            }

                        },

                        grid: {
                            color: "#edf1f5"
                        },

                        border: {
                            display: false
                        }

                    }

                }

            }

        });
    </script>

</body>

</html>