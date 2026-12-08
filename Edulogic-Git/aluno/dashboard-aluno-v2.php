<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";
require "../includes/dashboard_aluno_helper.php";
require "../includes/funcoes_trilha.php";

$usuario_id = $_SESSION['id'];

$resumo = resumoAluno($conn, $usuario_id);
$grafico = graficoAluno($conn, $usuario_id);
$modulos = listarModulosAluno($conn, $usuario_id);

$trilha = progressoTrilha($modulos);
$proximo = proximoModulo($modulos);

$total_atividades = $resumo['total_atividades'];
$desempenho = $resumo['desempenho'];

$nome = $_SESSION['nome'] ?? 'Aluno';
$primeiroNome = explode(' ', trim($nome))[0];
$inicial = strtoupper(substr($primeiroNome, 0, 1));

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard do Aluno | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/dashboard-aluno.css"
    >
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<link rel="stylesheet" href="../css/sidebar.css">
    

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<!-- ======================================================
     SIDEBAR
====================================================== -->

<?php
$paginaAtiva = 'dashboard';
include "../includes/sidebar_aluno.php";
?>


<!-- ======================================================
     CONTEÚDO
====================================================== -->

<main class="main-content">


<!-- ======================================================
     HEADER
====================================================== -->

<header class="dashboard-header">

    <div>

        <h1>
            Olá, <?php echo htmlspecialchars($primeiroNome); ?>! 👋
        </h1>

        <p>
            Continue evoluindo na sua jornada em Lógica de Programação.
        </p>

    </div>


    <div class="header-user">

        <div class="notificacao">
            ♧
            <span></span>
        </div>

        <div class="divisor"></div>

        <div class="avatar">
            <?php echo htmlspecialchars($inicial); ?>
        </div>

        <div class="usuario-info">

            <strong>
                <?php echo htmlspecialchars($primeiroNome); ?>
            </strong>

            <span>
                Estudante
            </span>

        </div>

        <span class="seta-user">⌄</span>

    </div>

</header>


<!-- ======================================================
     HERO DA TRILHA
====================================================== -->

<section class="hero-trilha">

    <div class="hero-principal">

        <div class="hero-titulo">

            <div class="hero-icon">
                ▥
            </div>

            <div>

                <h2>
                    Sua Trilha de Aprendizagem
                </h2>

                <p>
                    Você concluiu
                    <strong>
                        <?php echo $trilha['concluidos']; ?>
                    </strong>
                    de
                    <strong>
                        <?php echo $trilha['total']; ?>
                    </strong>
                    módulos.
                </p>

            </div>

        </div>


        <div class="hero-progress">

            <div class="hero-progress-bar">

                <div
                    class="hero-progress-fill"
                    style="width: <?php echo $trilha['percentual']; ?>%;"
                ></div>

            </div>

            <strong>
                <?php echo $trilha['percentual']; ?>%
            </strong>

        </div>


        <div class="hero-detalhes">

            <div class="hero-detalhe">

                <div class="detalhe-icon verde">
                    ✓
                </div>

                <div>

                    <strong>Trilha concluída</strong>

                    <span>
                        Parabéns pelo seu esforço!
                    </span>

                </div>

            </div>


            <div class="hero-detalhe">

                <div class="detalhe-icon amarelo">
                    ★
                </div>

                <div>

                    <strong>
                        <?php echo $trilha['total']; ?> módulos
                    </strong>

                    <span>
                        Todos os conteúdos concluídos
                    </span>

                </div>

            </div>


            <div class="hero-detalhe">

                <div class="detalhe-icon amarelo">
                    🏆
                </div>

                <div>

                    <strong>
                        Continue aprendendo
                    </strong>

                    <span>
                        Novos desafios te esperam!
                    </span>

                </div>

            </div>

        </div>

    </div>


    <div class="hero-conquista">

        <div class="trofeu">
            🏆
        </div>

        <h3>
            Você concluiu<br>
            toda a trilha!
        </h3>

    </div>

</section>


<!-- ======================================================
     CARDS DE ESTATÍSTICAS
====================================================== -->

<section class="cards-dashboard">


    <!-- ATIVIDADES -->

<article class="stat-card">

    <div class="stat-icon azul">
        📚
    </div>

    <div class="stat-conteudo">

        <span>
            Atividades
        </span>

        <strong>
            <?php echo $total_atividades; ?>
        </strong>

        <small>
            Atividades concluídas
        </small>

    </div>

    <div class="mini-grafico azul-grafico">

        <svg viewBox="0 0 90 45">

            <polyline
                points="2,34 12,24 22,29 32,18 42,22 52,15 63,18 73,10 88,4"
            />

        </svg>

    </div>

</article>


    <!-- MÓDULOS CONCLUÍDOS -->

<article class="stat-card">

    <div class="stat-icon verde-stat">
        ✓
    </div>

    <div class="stat-conteudo">

        <span>
            Módulos Concluídos
        </span>

        <strong>
            <?php echo $trilha['concluidos']; ?>/<?php echo $trilha['total']; ?>
        </strong>

        <small>
            Progresso na trilha
        </small>

    </div>

    <div class="mini-grafico verde-grafico">

        <svg viewBox="0 0 90 45">

            <polyline
                points="2,35 12,28 22,32 32,20 42,17 52,25 62,17 72,15 88,5"
            />

        </svg>

    </div>

</article>


    <!-- DESEMPENHO -->

    <article class="stat-card">

        <div class="stat-icon laranja">
            🎯
        </div>

        <div class="stat-conteudo">

            <span>
                Desempenho
            </span>

            <strong>
                <?php echo round($desempenho); ?>%
            </strong>

            <small>
                Média das atividades
            </small>

        </div>


        <div class="mini-grafico laranja-grafico">

            <svg viewBox="0 0 90 45">

                <polyline
                    points="2,35 12,26 22,30 32,18 42,16 52,24 62,20 72,11 88,5"
                />

            </svg>

        </div>

    </article>

</section>


<!-- ======================================================
     GRÁFICO + CONTINUE ESTUDANDO
====================================================== -->

<section class="dashboard-grid">


<!-- GRÁFICO -->

<div class="chart-card">

    <div class="card-header">

        <h2>
            Desempenho por Módulo
        </h2>

        <div class="legenda-chart">

            <span></span>
            Desempenho (%)

        </div>

    </div>


    <div class="chart-wrapper">

        <canvas id="graficoGeral"></canvas>

    </div>

</div>


<!-- CONTINUE ESTUDANDO -->

<div class="continue-card">

    <h2>
        🚀 <span>Continue Estudando</span>
    </h2>


    <?php if (!$proximo): ?>

        <div class="parabens-box">

            <div class="parabens-icon">
                🎉
            </div>

            <div>

                <strong>
                    Parabéns!
                </strong>

                <p>
                    Você concluiu todos os módulos
                    disponíveis da trilha atual.
                </p>

            </div>

        </div>


        <div class="continue-options">


            <a href="#trilha-modulos" class="continue-option">

                <span class="option-icon">
                    ♧
                </span>

                <div>

                    <strong>
                        Revisar conteúdos
                    </strong>

                    <small>
                        Reforce seus conhecimentos
                    </small>

                </div>

                <span class="option-arrow">
                    ›
                </span>

            </a>


            <div class="continue-option">

                <span class="option-icon">
                    ♜
                </span>

                <div>

                    <strong>
                        Buscar novos desafios
                    </strong>

                    <small>
                        Em breve novos módulos
                    </small>

                </div>

                <span class="option-arrow">
                    ›
                </span>

            </div>


            <div class="continue-option">

                <span class="option-icon">
                    ♧
                </span>

                <div>

                    <strong>
                        Mantenha o ritmo
                    </strong>

                    <small>
                        A prática leva à excelência
                    </small>

                </div>

                <span class="option-arrow">
                    ›
                </span>

            </div>


        </div>


    <?php else: ?>


        <div class="parabens-box">

            <div class="parabens-icon">
                📘
            </div>

            <div>

                <strong>
                    <?php echo htmlspecialchars($proximo['titulo']); ?>
                </strong>

                <p>
                    <?php echo htmlspecialchars($proximo['descricao']); ?>
                </p>

            </div>

        </div>


        <a
            class="btn-continuar"
            href="ver_modulo.php?id=<?php echo $proximo['id']; ?>"
        >
            Continuar módulo →
        </a>


    <?php endif; ?>


</div>

</section>


<!-- ======================================================
     TRILHA DE APRENDIZAGEM
====================================================== -->

<section
    class="trilha-section"
    id="trilha-modulos"
>

    <div class="trilha-header">

        <div>

            <h2>
                🗺️ Trilha de Aprendizagem
            </h2>

            <p>
                Explore os módulos e acompanhe seu progresso
            </p>

        </div>


        <span class="trilha-contador">

            ✓ <?php echo $trilha['concluidos']; ?>
            de
            <?php echo $trilha['total']; ?>
            concluídos

        </span>

    </div>


    <div class="modulos-grid">

        <?php foreach ($modulos as $index => $m): ?>

            <?php

                if ($m['concluido']) {
                    $classe = "modulo-concluido";
                    $status = "Concluído";
                    $icone = "✓";
                }
                elseif ($m['liberado']) {
                    $classe = "modulo-atual";
                    $status = "Em andamento";
                    $icone = "▶";
                }
                else {
                    $classe = "modulo-bloqueado";
                    $status = "Bloqueado";
                    $icone = "🔒";
                }

            ?>


            <article class="modulo-card <?php echo $classe; ?>">


                <div class="modulo-top">

                    <strong class="numero-modulo">

                        <?php
                        echo str_pad(
                            $index + 1,
                            2,
                            "0",
                            STR_PAD_LEFT
                        );
                        ?>

                    </strong>


                    <span class="status-icon">
                        <?php echo $icone; ?>
                    </span>

                </div>


                <h3>
                    <?php echo htmlspecialchars($m['titulo']); ?>
                </h3>


                <div class="modulo-progress-info">

                    <strong>
                        <?php echo $m['percentual']; ?>%
                    </strong>

                </div>


                <div class="modulo-progress">

                    <div
                        class="modulo-progress-fill"
                        style="width: <?php echo $m['percentual']; ?>%;"
                    ></div>

                </div>


                <div class="modulo-footer">

                    <span class="nivel nivel-<?php echo strtolower($m['nivel']); ?>">

                        <?php echo htmlspecialchars($m['nivel']); ?>

                    </span>


                    <span class="status-label">

                        <?php echo $status; ?>

                    </span>

                </div>


                <?php if ($m['liberado']): ?>

                    <a
                        href="ver_modulo.php?id=<?php echo $m['id']; ?>"
                        class="link-modulo"
                    >
                        Abrir módulo
                    </a>

                <?php endif; ?>


            </article>


        <?php endforeach; ?>

    </div>

</section>


</main>


<!-- ======================================================
     CHART
====================================================== -->

<script>

const ctx = document.getElementById('graficoGeral');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?php echo json_encode(
            array_map(
                fn($i) => 'M' . ($i + 1),
                array_keys($grafico['labels'])
            )
        ); ?>,

        datasets: [{

            label: 'Desempenho (%)',

            data:
                <?php echo json_encode($grafico['medias']); ?>,

            backgroundColor:
                'rgba(67, 160, 232, 0.72)',

            borderColor:
                'rgba(67, 160, 232, 1)',

            borderWidth: 1,

            borderRadius: 0,

            barPercentage: 0.78,

            categoryPercentage: 0.88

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

                    title: function(context) {

                        const index = context[0].dataIndex;

                        const nomes =
                            <?php echo json_encode(
                                $grafico['labels']
                            ); ?>;

                        return nomes[index];

                    },

                    label: function(context) {

                        return 'Desempenho: '
                            + context.raw
                            + '%';

                    }

                }

            }

        },


        scales: {

            x: {

                grid: {
                    color: '#e7edf5'
                },

                border: {
                    display: false
                },

                ticks: {

                    color: '#526987',

                    font: {
                        family: 'Poppins',
                        size: 12
                    }

                }

            },


            y: {

                beginAtZero: true,

                max: 100,

                ticks: {

                    stepSize: 20,

                    color: '#526987',

                    font: {
                        family: 'Poppins',
                        size: 12
                    }

                },

                grid: {
                    color: '#e7edf5'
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