<?php

session_start();

$nome_professor =
    $_SESSION['nome'] ?? 'Professor';

if (
    !isset($_SESSION['id']) ||
    $_SESSION['tipo'] !== 'professor'
) {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$professor_id = (int) $_SESSION['id'];


/*
|--------------------------------------------------------------------------
| TOTAL DE ALUNOS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmt_total_alunos = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM usuario u
    INNER JOIN turma t
        ON t.id = u.turma_id
    WHERE u.tipo = 'aluno'
      AND t.professor_id = ?
");

$stmt_total_alunos->bind_param(
    "i",
    $professor_id
);

$stmt_total_alunos->execute();

$total_alunos =
    (int) (
        $stmt_total_alunos
            ->get_result()
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| DESEMPENHO GERAL
|--------------------------------------------------------------------------
| 1. Calcula o desempenho de cada atividade concluída.
| 2. Calcula a média de todas essas atividades.
|--------------------------------------------------------------------------
*/

$stmt_media_geral = $conn->prepare("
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

$stmt_media_geral->bind_param(
    "i",
    $professor_id
);

$stmt_media_geral->execute();

$media_geral =
    (float) (
        $stmt_media_geral
            ->get_result()
            ->fetch_assoc()['media']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| TURMAS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmt_turmas = $conn->prepare("
    SELECT
        t.id,
        t.nome,
        t.codigo,
        t.criada_em,

        COUNT(DISTINCT u.id) AS total_alunos

    FROM turma t

    LEFT JOIN usuario u
        ON u.turma_id = t.id
        AND u.tipo = 'aluno'

    WHERE t.professor_id = ?

    GROUP BY
        t.id,
        t.nome,
        t.codigo,
        t.criada_em

    ORDER BY t.criada_em DESC
");

$stmt_turmas->bind_param(
    "i",
    $professor_id
);

$stmt_turmas->execute();

$res_turmas =
    $stmt_turmas->get_result();

$turmas_dashboard = [];

while ($turma = $res_turmas->fetch_assoc()) {

    $turma_id =
        (int) $turma['id'];


    /*
    |--------------------------------------------------------------------------
    | DESEMPENHO DA TURMA
    |--------------------------------------------------------------------------
    */

    $stmt_media_turma = $conn->prepare("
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

            INNER JOIN atividade a
                ON a.id = pa.atividade_id

            INNER JOIN exercicio e
                ON e.atividade_id = a.id

            LEFT JOIN resultado r
                ON r.exercicio_id = e.id
                AND r.usuario_id = pa.usuario_id

            WHERE pa.concluido = 1
              AND u.turma_id = ?

            GROUP BY
                pa.usuario_id,
                a.id

        ) AS atividades_concluidas
    ");

    $stmt_media_turma->bind_param(
        "i",
        $turma_id
    );

    $stmt_media_turma->execute();

    $mediaTurma =
        $stmt_media_turma
            ->get_result()
            ->fetch_assoc();

    $turma['media_turma'] =
        (float) ($mediaTurma['media'] ?? 0);

    $turmas_dashboard[] =
        $turma;
}


/*
|--------------------------------------------------------------------------
| DESEMPENHO POR ALUNO
|--------------------------------------------------------------------------
| Média das atividades concluídas por cada aluno.
|--------------------------------------------------------------------------
*/

$stmt_alunos_perf = $conn->prepare("
    SELECT
        u.id,
        u.nome,

        ROUND(
            COALESCE(
                AVG(
                    atividade_resultado.desempenho_atividade
                ),
                0
            ),
            2
        ) AS percentual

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

    ORDER BY percentual DESC
");

$stmt_alunos_perf->bind_param(
    "i",
    $professor_id
);

$stmt_alunos_perf->execute();

$res_alunos =
    $stmt_alunos_perf->get_result();

$nomes = [];
$percentuais = [];

while ($row = $res_alunos->fetch_assoc()) {

    $nomes[] =
        $row['nome'];

    $percentuais[] =
        (float) $row['percentual'];
}


/*
|--------------------------------------------------------------------------
| DESEMPENHO POR MÓDULO
|--------------------------------------------------------------------------
| Média das atividades concluídas de todos os alunos
| do professor em cada módulo.
|--------------------------------------------------------------------------
*/

$stmt_modulos = $conn->prepare("
    SELECT
        m.id,
        m.titulo AS modulo,
        m.ordem,

        ROUND(
            COALESCE(
                AVG(
                    atividade_resultado.desempenho_atividade
                ),
                0
            ),
            2
        ) AS media_modulo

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

    ORDER BY
        m.ordem ASC
");

$stmt_modulos->bind_param(
    "i",
    $professor_id
);

$stmt_modulos->execute();

$res_modulos =
    $stmt_modulos->get_result();

$nomes_modulos = [];
$medias_modulos = [];

while ($mod = $res_modulos->fetch_assoc()) {

    $nomes_modulos[] =
        $mod['modulo'];

    $medias_modulos[] =
        (float) $mod['media_modulo'];
}


/*
|--------------------------------------------------------------------------
| EVOLUÇÃO TEMPORAL DAS RESPOSTAS
|--------------------------------------------------------------------------
| Este gráfico permanece baseado na data das respostas porque
| a tabela resultado possui a informação temporal disponível.
|--------------------------------------------------------------------------
*/

$stmt_evolucao = $conn->prepare("
    SELECT
        DATE(r.data) AS data,

        ROUND(
            AVG(r.acertou) * 100,
            2
        ) AS media_dia

    FROM resultado r

    INNER JOIN usuario u
        ON u.id = r.usuario_id
        AND u.tipo = 'aluno'

    INNER JOIN turma t
        ON t.id = u.turma_id

    WHERE t.professor_id = ?

    GROUP BY DATE(r.data)

    ORDER BY DATE(r.data) ASC
");

$stmt_evolucao->bind_param(
    "i",
    $professor_id
);

$stmt_evolucao->execute();

$res_evolucao =
    $stmt_evolucao->get_result();

$datas = [];
$medias_dia = [];

while ($row = $res_evolucao->fetch_assoc()) {

    $datas[] =
        date(
            "d/m",
            strtotime($row['data'])
        );

    $medias_dia[] =
        (float) $row['media_dia'];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Professor</title>
    <link rel="stylesheet" href="../css/style.css">
    <link
    rel="stylesheet"
    href="../css/sidebar.css"
>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<style>
    /* =========================
   SIDEBAR - EDULOGIC
========================= */

    .professor-sidebar {
        width: 220px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;

        background: linear-gradient(180deg,
                #071f3d 0%,
                #082b50 55%,
                #0a3c69 100%);

        padding: 24px 12px;
        display: flex;
        flex-direction: column;

        box-sizing: border-box;
        z-index: 1000;
    }

    /* LOGO */

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 10px;

        padding: 0 20px;
        margin-bottom: 30px;
    }

    .logo-icon {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #2dd4bf;
        color: #06213d;

        border-radius: 10px;

        font-size: 17px;
        font-weight: 700;
    }

    .logo-texto strong {
        color: #ffffff;
        font-size: 22px;
        font-weight: 700;
    }

    /* MENU */

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .professor-sidebar .menu-item {
        position: relative;

        display: flex;
        align-items: center;
        gap: 15px;

        width: 100%;
        min-height: 54px;

        padding: 0 20px;

        color: #ffffff;
        text-decoration: none;

        border-radius: 10px;

        font-size: 15px;
        font-weight: 500;

        box-sizing: border-box;

        transition: 0.2s ease;
    }

    .professor-sidebar .menu-item i {
        width: 20px;
        text-align: center;
        font-size: 17px;
    }

    .professor-sidebar .menu-item:hover {
        background: rgba(255, 255, 255, 0.08);
    }

    /* ITEM ATIVO */

    .professor-sidebar .menu-item.ativo {
        background: rgba(32, 112, 190, 0.38);
    }

    .professor-sidebar .menu-item.ativo::before {
        content: "";

        position: absolute;

        left: 0;
        top: 10px;
        bottom: 10px;

        width: 3px;

        background: #2dd4bf;

        border-radius: 0 4px 4px 0;
    }

    /* FRASE INFERIOR */

    .sidebar-frase {
        margin-top: auto;

        padding: 0 22px 25px;
    }

    .sidebar-linha {
        width: 40px;
        height: 3px;

        background: #2dd4bf;

        border-radius: 5px;

        margin-bottom: 18px;
    }

    .sidebar-frase p {
        margin: 0;

        color: #d8e7f5;

        font-size: 14px;
        line-height: 1.55;
    }

    /* CONTEÚDO AO LADO DA SIDEBAR */

    .main-content {
        margin-left: 220px;
    }

    /* =========================
   CABEÇALHO DO PROFESSOR
========================= */

    .professor-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        margin-bottom: 22px;
        padding: 4px 4px 0;
    }

    .professor-boas-vindas h1 {
        margin: 0;

        color: #06214a;

        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }

    .professor-boas-vindas p {
        margin: 6px 0 0;

        color: #64748b;

        font-size: 14px;
        font-weight: 400;
    }

    .professor-perfil {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .notificacao {
        position: relative;

        width: 36px;
        height: 36px;

        display: flex;
        align-items: center;
        justify-content: center;

        color: #0b2c50;

        font-size: 17px;
    }

    .notificacao-ponto {
        position: absolute;

        width: 6px;
        height: 6px;

        top: 6px;
        right: 6px;

        background: #22c55e;

        border: 2px solid #f5f8fc;
        border-radius: 50%;
    }

    .perfil-divisor {
        width: 1px;
        height: 32px;

        background: #dbe4ee;

        margin: 0 4px;
    }

    .avatar-professor {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #0b2c50;
        color: #ffffff;

        border-radius: 50%;

        font-size: 14px;
        font-weight: 600;
    }

    .perfil-info {
        display: flex;
        flex-direction: column;

        line-height: 1.25;
    }

    .perfil-info strong {
        color: #071f3d;

        font-size: 13px;
        font-weight: 600;
    }

    .perfil-info span {
        margin-top: 3px;

        color: #64748b;

        font-size: 11px;
    }

    .perfil-seta {
        margin-left: 5px;

        color: #0b2c50;

        font-size: 10px;
    }

    /* =========================
   VISÃO GERAL DAS TURMAS
========================= */

    .visao-geral-professor {
        min-height: 180px;
        margin-bottom: 18px;

        display: flex;

        background: linear-gradient(110deg,
                #06274b 0%,
                #073b5c 62%,
                #076577 100%);

        border-radius: 16px;
        overflow: hidden;

        color: #ffffff;
    }

    .visao-geral-conteudo {
        flex: 1;
        padding: 22px 28px;
    }

    .visao-geral-titulo {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .visao-geral-icone {
        width: 48px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        background: rgba(14, 181, 190, 0.25);
        color: #2dd4bf;

        border-radius: 12px;

        font-size: 21px;
    }

    .visao-geral-titulo h2 {
        margin: 0 0 3px;

        font-size: 20px;
        font-weight: 600;
    }

    .visao-geral-titulo p {
        margin: 0;

        color: #d7e5ef;

        font-size: 13px;
    }

    .visao-geral-dados {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;

        margin-top: 24px;
    }

    .visao-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .visao-item-icone {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 10px;

        font-size: 17px;
    }

    .visao-item-icone.verde {
        color: #4ade80;
        background: rgba(74, 222, 128, 0.12);
    }

    .visao-item-icone.azul {
        color: #60a5fa;
        background: rgba(96, 165, 250, 0.12);
    }

    .visao-item-icone.amarelo {
        color: #facc15;
        background: rgba(250, 204, 21, 0.12);
    }

    .visao-item div:last-child {
        display: flex;
        flex-direction: column;
    }

    .visao-item strong {
        font-size: 19px;
        line-height: 1.2;
    }

    .visao-item span {
        margin-top: 3px;

        color: #d9e7f0;

        font-size: 12px;
    }

    /* LADO DIREITO */

    .visao-geral-mensagem {
        width: 290px;

        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;

        padding: 20px;

        background: rgba(5, 124, 132, 0.22);
        border-left: 1px solid rgba(255, 255, 255, 0.08);

        box-sizing: border-box;
    }

    .mensagem-icone {
        color: #2dd4bf;
        font-size: 45px;
    }

    .visao-geral-mensagem strong {
        color: #2dd4bf;

        font-size: 20px;
        line-height: 1.35;
    }

    /* =========================
   CARDS DE ESTATÍSTICAS
========================= */

    .professor-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;

        margin-bottom: 20px;
    }

    .professor-stat-card {
        min-height: 100px;

        display: flex;
        align-items: center;

        padding: 18px 22px;

        background: #ffffff;

        border: 1px solid #e8eef5;
        border-radius: 15px;

        box-shadow: 0 5px 18px rgba(15, 42, 70, 0.04);

        box-sizing: border-box;
    }

    .stat-icon {
        width: 55px;
        height: 55px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 13px;

        font-size: 23px;
    }

    .stat-icon-azul {
        background: #e7f1ff;
        color: #1677ff;
    }

    .stat-icon-verde {
        background: #ddf8e9;
        color: #16b866;
    }

    .stat-conteudo {
        display: flex;
        flex-direction: column;

        margin-left: 16px;
    }

    .stat-titulo {
        color: #64748b;

        font-size: 13px;
        font-weight: 500;
    }

    .stat-conteudo strong {
        margin-top: 1px;

        color: #08254c;

        font-size: 26px;
        font-weight: 700;
        line-height: 1.2;
    }

    .stat-conteudo small {
        margin-top: 3px;

        color: #8291a6;

        font-size: 11px;
    }

    .stat-grafico {
        margin-left: auto;

        font-size: 25px;
    }

    .stat-grafico.azul {
        color: #2584ff;
    }

    .stat-grafico.verde {
        color: #20c875;
    }

    /* =========================
   CARDS DOS GRÁFICOS
========================= */

    .professor-grafico-card {
        padding: 18px 20px 16px;
    }

    .grafico-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        margin-bottom: 12px;
    }

    .grafico-titulo-area {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .grafico-icone {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 11px;

        font-size: 18px;
    }

    .grafico-icone.azul {
        background: #e8f2ff;
        color: #1877f2;
    }

    .grafico-icone.roxo {
        background: #eee9ff;
        color: #7c4dff;
    }

    .grafico-titulo-area h3 {
        margin: 0;

        color: #08254c;

        font-size: 17px;
        font-weight: 600;
    }

    .grafico-titulo-area p {
        margin: 3px 0 0;

        color: #718096;

        font-size: 11px;
    }

    .grafico-tag {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 9px 12px;

        color: #40536d;
        background: #ffffff;

        border: 1px solid #dce5ef;
        border-radius: 9px;

        font-size: 11px;
    }

    .grafico-tag i {
        font-size: 9px;
    }

    .grafico-canvas {
        position: relative;
        width: 100%;
        height: 245px;
    }

    /* =========================
   EVOLUÇÃO DA TURMA
========================= */

    .evolucao-card {
        margin-top: 0;
    }

    .evolucao-canvas {
        height: 250px;
    }

    /* =========================
   MINHAS TURMAS
========================= */

    .dashboard-turmas {
        margin-top: 20px;
        padding: 20px;

        background: #ffffff;

        border: 1px solid #e7edf5;
        border-radius: 15px;

        box-shadow: 0 5px 18px rgba(15, 42, 70, 0.04);
    }

    .turmas-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        margin-bottom: 18px;
    }

    .turmas-titulo-area {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .turmas-icone {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #e8f2ff;
        color: #1877f2;

        border-radius: 11px;

        font-size: 18px;
    }

    .turmas-titulo-area h2 {
        margin: 0;

        color: #08254c;

        font-size: 17px;
        font-weight: 600;
    }

    .turmas-titulo-area p {
        margin: 3px 0 0;

        color: #718096;

        font-size: 11px;
    }

    .nova-turma-btn {
        display: flex;
        align-items: center;
        gap: 8px;

        padding: 10px 16px;

        background: #1677f2;
        color: #ffffff;

        border-radius: 9px;

        text-decoration: none;

        font-size: 12px;
        font-weight: 500;

        transition: 0.2s;
    }

    .nova-turma-btn:hover {
        background: #0d68dc;
        transform: translateY(-1px);
    }

    /* LISTA */

    .turmas-dashboard-lista {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .turma-dashboard-card {
        min-height: 72px;

        display: flex;
        align-items: center;

        padding: 12px 15px;

        color: inherit;
        text-decoration: none;

        border: 1px solid #dfe8f2;
        border-radius: 11px;

        transition: 0.2s;
    }

    .turma-dashboard-card:hover {
        border-color: #b8d4f5;
        background: #f9fbfe;
        transform: translateY(-1px);
    }

    .turma-card-icone {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        background: #dcf8e8;
        color: #16b866;

        border-radius: 10px;

        font-size: 17px;
    }

    .turma-card-info {
        display: flex;
        flex-direction: column;

        margin-left: 13px;
    }

    .turma-card-info strong {
        color: #08254c;

        font-size: 13px;
    }

    .turma-card-info span {
        margin-top: 4px;

        color: #718096;

        font-size: 10px;
    }

    .turma-card-data {
        display: flex;
        flex-direction: column;

        margin-left: auto;
        margin-right: 18px;

        text-align: right;
    }

    .turma-card-data span {
        color: #8492a6;
        font-size: 9px;
    }

    .turma-card-data strong {
        margin-top: 3px;

        color: #08254c;

        font-size: 11px;
    }

    .turma-card-seta {
        color: #08254c;
        font-size: 11px;
    }

    /* SEM TURMAS */

    .turmas-vazio {
        display: flex;
        align-items: center;
        gap: 13px;

        padding: 18px;

        background: #f8fbff;

        border: 1px dashed #cddbea;
        border-radius: 11px;
    }

    .turmas-vazio-icone {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #e8f2ff;
        color: #1677f2;

        border-radius: 10px;
    }

    .turmas-vazio strong {
        color: #08254c;
        font-size: 13px;
    }

    .turmas-vazio p {
        margin: 3px 0 0;

        color: #718096;
        font-size: 10px;
    }
</style>

<body>

    <?php
$paginaAtiva = 'dashboard';
include "../includes/sidebar_professor.php";
?>

    <div class="main-content">
        <header class="professor-header">

            <div class="professor-boas-vindas">
                <h1>
                    Olá, <?php echo htmlspecialchars($nome_professor); ?>! 👋
                </h1>

                <p>
                    Acompanhe o desempenho das suas turmas e gerencie o conteúdo da plataforma.
                </p>
            </div>

            <div class="professor-perfil">

                <div class="notificacao">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notificacao-ponto"></span>
                </div>

                <div class="perfil-divisor"></div>

                <div class="avatar-professor">
                    <?php
                    echo strtoupper(
                        substr($nome_professor, 0, 1)
                    );
                    ?>
                </div>

                <div class="perfil-info">
                    <strong>
                        <?php echo htmlspecialchars($nome_professor); ?>
                    </strong>
                    <span>Professor</span>
                </div>

                <i class="fa-solid fa-chevron-down perfil-seta"></i>

            </div>

        </header>
        <section class="visao-geral-professor">

            <div class="visao-geral-conteudo">

                <div class="visao-geral-titulo">
                    <div class="visao-geral-icone">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                    <div>
                        <h2>Visão Geral das Turmas</h2>
                        <p>Acompanhe o desempenho geral dos seus alunos na plataforma.</p>
                    </div>
                </div>

                <div class="visao-geral-dados">

                    <div class="visao-item">
                        <div class="visao-item-icone verde">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                        <div>
                            <strong><?php echo $total_alunos; ?></strong>
                            <span>Alunos cadastrados</span>
                        </div>
                    </div>

                    <div class="visao-item">
                        <div class="visao-item-icone azul">
                            <i class="fa-solid fa-book-open"></i>
                        </div>

                        <div>
                            <strong>11</strong>
                            <span>Módulos disponíveis</span>
                        </div>
                    </div>

                    <div class="visao-item">
                        <div class="visao-item-icone amarelo">
                            <i class="fa-solid fa-trophy"></i>
                        </div>

                        <div>
                            <strong><?php echo $media_geral; ?>%</strong>
                            <span>Média geral de desempenho</span>
                        </div>
                    </div>

                </div>

            </div>

            <div class="visao-geral-mensagem">
                <div class="mensagem-icone">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <strong>
                    Educação que<br>
                    forma futuros!
                </strong>
            </div>

        </section>

        <section class="professor-stats">

            <div class="professor-stat-card">

                <div class="stat-icon stat-icon-azul">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div class="stat-conteudo">
                    <span class="stat-titulo">Total de Alunos</span>

                    <strong>
                        <?php echo $total_alunos; ?>
                    </strong>

                    <small>Alunos cadastrados</small>
                </div>

                <div class="stat-grafico azul">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>

            </div>


            <div class="professor-stat-card">

                <div class="stat-icon stat-icon-verde">
                    <i class="fa-solid fa-chart-column"></i>
                </div>

                <div class="stat-conteudo">
                    <span class="stat-titulo">Média Geral</span>

                    <strong>
                        <?php echo $media_geral; ?>%
                    </strong>

                    <small>Desempenho dos alunos</small>
                </div>

                <div class="stat-grafico verde">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>

            </div>

        </section>


        <div class="dashboard-grid">

            <div class="card-grafico professor-grafico-card">

                <div class="grafico-header">

                    <div class="grafico-titulo-area">
                        <div class="grafico-icone azul">
                            <i class="fa-solid fa-users"></i>
                        </div>

                        <div>
                            <h3>Desempenho por Aluno</h3>
                            <p>Média de desempenho nas atividades concluídas</p>
                        </div>
                    </div>

                    <div class="grafico-tag">
                        Todos os alunos
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>

                <div class="grafico-canvas">
                    <canvas id="graficoAluno"></canvas>
                </div>

            </div>


            <div class="card-grafico professor-grafico-card">

                <div class="grafico-header">

                    <div class="grafico-titulo-area">
                        <div class="grafico-icone roxo">
                            <i class="fa-solid fa-chart-column"></i>
                        </div>

                        <div>
                            <h3>Desempenho por Módulo</h3>
                            <p>Média de desempenho das atividades por módulo</p>
                        </div>
                    </div>

                    <div class="grafico-tag">
                        Todos os módulos
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>

                <div class="grafico-canvas">
                    <canvas id="graficoModulo"></canvas>
                </div>

            </div>

            <div class="card-grafico full-width professor-grafico-card evolucao-card">

                <div class="grafico-header">

                    <div class="grafico-titulo-area">

                        <div class="grafico-icone roxo">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>

                        <div>
                            <h3>Evolução das Respostas</h3>
<p>Percentual de acertos nas respostas registradas ao longo do tempo</p>
                        </div>

                    </div>

                    <div class="grafico-tag">
                        Histórico geral
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                </div>

                <div class="grafico-canvas evolucao-canvas">
                    <canvas id="graficoEvolucao"></canvas>
                </div>

            </div>

        </div>
        <section class="dashboard-turmas">

            <div class="turmas-header">

                <div class="turmas-titulo-area">

                    <div class="turmas-icone">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <h2>Minhas Turmas</h2>
                        <p>Gerencie suas turmas e acompanhe seus alunos.</p>
                    </div>

                </div>

                <a href="criar_turma.php" class="nova-turma-btn">
                    <i class="fa-solid fa-plus"></i>
                    Nova Turma
                </a>

            </div>


            <?php if (count($turmas_dashboard) === 0): ?>

                <div class="turmas-vazio">

                    <div class="turmas-vazio-icone">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <strong>Nenhuma turma criada</strong>
                        <p>Crie sua primeira turma para começar a organizar seus alunos.</p>
                    </div>

                </div>

            <?php else: ?>

                <div class="turmas-dashboard-lista">

                    <?php foreach ($turmas_dashboard as $turma): ?>

                        <a href="turmas.php" class="turma-dashboard-card">

                            <div class="turma-card-icone">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <div class="turma-card-info">

                                <strong>
                                    <?php echo htmlspecialchars($turma['nome']); ?>
                                </strong>

                                <span>
                                    <?php echo $turma['total_alunos']; ?>

                                    <?php echo $turma['total_alunos'] == 1 ? 'aluno' : 'alunos'; ?>
                                </span>

                            </div>

                            <div class="turma-card-data">

                                <span>Média da Turma</span>

                                <strong>
                                    <?php echo number_format(
                                        (float)$turma['media_turma'],
                                        2,
                                        ',',
                                        '.'
                                    ); ?>%
                                </strong>

                            </div>

                            <i class="fa-solid fa-chevron-right turma-card-seta"></i>

                        </a>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>
    </div>

    <script>
        // =======================
        // GRÁFICO POR ALUNO
        // =======================
        new Chart(document.getElementById('graficoAluno'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($nomes); ?>,
                datasets: [{
                    label: 'Percentual (%)',
                    data: <?php echo json_encode($percentuais); ?>,

                    backgroundColor: [
                        '#3498db',
                        '#2ecc71',
                        '#f1c40f',
                        '#e74c3c',
                        '#9b59b6',
                        '#1abc9c',
                        '#e67e22',
                        '#34495e'
                    ],

                    borderRadius: 6,

                    // 🔥 CONTROLE DAS BARRAS
                    barThickness: 30,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        // =======================
        // GRÁFICO POR MÓDULO
        // =======================
        new Chart(document.getElementById('graficoModulo'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($nomes_modulos); ?>,
                datasets: [{
                    label: 'Média (%)',
                    data: <?php echo json_encode($medias_modulos); ?>,

                    backgroundColor: 'rgba(255,99,132,0.6)',
                    borderRadius: 6,

                    // 🔥 CONTROLE DAS BARRAS
                    barThickness: 30,
                    maxBarThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500
                },
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        // =======================
        // GRÁFICO EVOLUÇÃO
        // =======================
        new Chart(document.getElementById('graficoEvolucao'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($datas); ?>,
                datasets: [{
                    label: 'Média Geral (%)',
                    data: <?php echo json_encode($medias_dia); ?>,
                    borderColor: 'rgba(153,102,255,1)',
                    backgroundColor: 'rgba(153,102,255,0.2)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                animation: {
                    duration: 1500
                },

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    </script>

</body>

</html>