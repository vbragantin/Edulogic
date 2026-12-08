<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";
require "../includes/alunos_helper.php";

if (!isset($_GET['id'])) {
    header("Location: alunos.php");
    exit();
}

$aluno_id = intval($_GET['id']);

$aluno = buscarAluno(
    $conn,
    $aluno_id,
    $_SESSION['id']
);

if (!$aluno) {
    die("Aluno não encontrado.");
}

$dados = dadosCompletosAluno($conn, $aluno_id);

$resumo  = $dados['resumo'];
$modulos = $dados['modulos'];
$trilha  = $dados['trilha'];
$grafico = $dados['grafico'];
$proximo = $dados['proximo'];

$historico = historicoExercicios($conn, $aluno_id);

/*
|--------------------------------------------------------------------------
| DADOS VISUAIS
|--------------------------------------------------------------------------
*/

$nomeProfessor = $_SESSION['nome'] ?? 'Professor';

$iniciaisProfessor = '';

foreach (explode(' ', trim($nomeProfessor)) as $parte) {

    if ($parte !== '') {
        $iniciaisProfessor .= strtoupper(substr($parte, 0, 1));
    }

    if (strlen($iniciaisProfessor) >= 2) {
        break;
    }
}

if ($iniciaisProfessor === '') {
    $iniciaisProfessor = 'P';
}

$inicialAluno = strtoupper(
    substr($aluno['nome'], 0, 1)
);

/*
|--------------------------------------------------------------------------
| MÓDULO ATUAL
|--------------------------------------------------------------------------
*/

$moduloAtual = 'Todos os módulos concluídos';

foreach ($modulos as $m) {

    if (!$m['concluido'] && $m['liberado']) {
        $moduloAtual = $m['titulo'];
        break;
    }
}

/*
|--------------------------------------------------------------------------
| MÓDULOS DISPONÍVEIS NO HISTÓRICO
|--------------------------------------------------------------------------
*/

$modulosHistorico = [];

if ($historico) {

    while ($linha = $historico->fetch_assoc()) {
        $modulosHistorico[$linha['modulo']] = true;
    }

    $historico->data_seek(0);
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Desempenho do Aluno | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <link
        rel="stylesheet"
        href="../css/ver-aluno.css"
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

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="app-professor">

    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

    <?php
$paginaAtiva = 'alunos';
include "../includes/sidebar_professor.php";
?>

    <!-- =====================================================
         CONTEÚDO
    ====================================================== -->

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div></div>


            <div class="perfil-professor">

                <button
                    type="button"
                    class="notificacao"
                    aria-label="Notificações"
                >
                    <i class="fa-regular fa-bell"></i>
                    <span></span>
                </button>


                <div class="avatar-professor">
                    <?php echo htmlspecialchars($iniciaisProfessor); ?>
                </div>


                <div class="dados-professor">

                    <strong>
                        <?php echo htmlspecialchars($nomeProfessor); ?>
                    </strong>

                    <span>Professor</span>

                </div>

            </div>

        </header>


        <!-- VOLTAR -->

        <a
            href="alunos.php"
            class="voltar-alunos"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Voltar para Alunos

        </a>


        <!-- TÍTULO -->

        <div class="titulo-pagina">

            <div class="titulo-icon">

                <i class="fa-solid fa-user-graduate"></i>

            </div>

            <div>

                <h1>
                    Desempenho do Aluno
                </h1>

                <p>
                    Acompanhe o progresso individual do aluno na trilha oficial.
                </p>

            </div>

        </div>


        <!-- =====================================================
             HERO DO ALUNO
        ====================================================== -->

        <section class="hero-aluno">

            <div class="hero-identidade">

                <div class="avatar-aluno">

                    <?php echo htmlspecialchars($inicialAluno); ?>

                </div>


                <div>

                    <h2>
                        <?php echo htmlspecialchars($aluno['nome']); ?>
                    </h2>

                    <p>
                        <?php echo htmlspecialchars($aluno['email']); ?>
                    </p>

                </div>

            </div>


            <div class="hero-progresso">

                <div class="hero-progresso-topo">

                    <span>
                        Progresso da Trilha
                    </span>

                    <strong>
                        <?php echo $trilha['percentual']; ?>%
                    </strong>

                </div>


                <div class="barra-trilha">

                    <div
                        class="barra-trilha-fill"
                        style="width: <?php echo min(100, (float)$trilha['percentual']); ?>%;"
                    ></div>

                </div>


                <small>
                    <?php echo $trilha['concluidos']; ?>
                    de
                    <?php echo $trilha['total']; ?>
                    módulos concluídos
                </small>

            </div>


            <div class="hero-modulo">

                <div class="hero-modulo-icon">

                    <i class="fa-solid fa-book-open"></i>

                </div>


                <div>

                    <span>
                        Módulo Atual
                    </span>

                    <strong>
                        <?php echo htmlspecialchars($moduloAtual); ?>
                    </strong>

                </div>

            </div>

        </section>


        <!-- =====================================================
             INDICADORES
        ====================================================== -->

      <section class="cards-resumo">

    <!-- ATIVIDADES -->

    <div class="card-resumo">

        <div class="card-resumo-icon azul">

            <i class="fa-regular fa-file-lines"></i>

        </div>

        <div>

            <strong>
                <?php echo $resumo['total_atividades']; ?>
            </strong>

            <span>
                Atividades Concluídas
            </span>

        </div>

    </div>


    <!-- MÓDULOS -->

    <div class="card-resumo">

        <div class="card-resumo-icon rosa">

            <i class="fa-solid fa-book-open"></i>

        </div>

        <div>

            <strong>
                <?php
                echo $trilha['concluidos']
                    . '/'
                    . $trilha['total'];
                ?>
            </strong>

            <span>
                Módulos Concluídos
            </span>

        </div>

    </div>


    <!-- DESEMPENHO -->

    <div class="card-resumo">

        <div class="card-resumo-icon verde">

            <i class="fa-solid fa-chart-simple"></i>

        </div>

        <div>

            <strong>
                <?php
                echo round(
                    (float) $resumo['desempenho']
                );
                ?>%
            </strong>

            <span>
                Desempenho Médio
            </span>

        </div>

    </div>


    <!-- TRILHA -->

    <div class="card-resumo">

        <div class="card-resumo-icon roxo">

            <i class="fa-solid fa-trophy"></i>

        </div>

        <div>

            <strong>
                <?php echo $trilha['percentual']; ?>%
            </strong>

            <span>
                Trilha Concluída
            </span>

        </div>

    </div>

</section>


        <!-- =====================================================
             GRÁFICO + TRILHA
        ====================================================== -->

        <section class="area-desempenho">

            <!-- GRÁFICO -->

            <div class="grafico-card">

                <div class="card-cabecalho">

                    <div class="cabecalho-icon azul">

                        <i class="fa-solid fa-chart-column"></i>

                    </div>


                    <div>

                        <h2>
                            Desempenho por Módulo
                        </h2>

                        <p>
                            Média de desempenho das atividades em cada módulo.
                        </p>

                    </div>

                </div>


                <div class="grafico-container">

                    <canvas id="graficoAluno"></canvas>

                </div>

            </div>


            <!-- TRILHA -->

            <div class="timeline-card">

                <div class="card-cabecalho">

                    <div class="cabecalho-icon azul">

                        <i class="fa-solid fa-book-open"></i>

                    </div>


                    <div>

                        <h2>
                            Trilha de Aprendizagem
                        </h2>

                        <p>
                            Situação de cada módulo da trilha.
                        </p>

                    </div>

                </div>


                <div class="timeline-lista">

                    <?php foreach ($modulos as $indice => $m): ?>

                        <?php

                        if ($m['concluido']) {

                            $classeStatus = 'concluido';
                            $status = 'Concluído';
                            $iconeStatus = 'fa-check';

                        } elseif ($m['liberado']) {

                            $classeStatus = 'andamento';
                            $status = 'Em andamento';
                            $iconeStatus = 'fa-play';

                        } else {

                            $classeStatus = 'bloqueado';
                            $status = 'Bloqueado';
                            $iconeStatus = 'fa-lock';
                        }

                        ?>


                        <div class="timeline-item">

                            <div class="timeline-modulo">

                                <div class="timeline-numero <?php echo $classeStatus; ?>">

                                    <?php if ($classeStatus === 'concluido'): ?>

                                        <i class="fa-solid fa-check"></i>

                                    <?php elseif ($classeStatus === 'andamento'): ?>

                                        <i class="fa-solid fa-play"></i>

                                    <?php else: ?>

                                        <?php echo $indice + 1; ?>

                                    <?php endif; ?>

                                </div>


                                <strong>

                                    <?php echo htmlspecialchars($m['titulo']); ?>

                                </strong>

                            </div>


                            <span class="status-modulo <?php echo $classeStatus; ?>">

                                <?php if ($classeStatus === 'bloqueado'): ?>

                                    <i class="fa-solid fa-lock"></i>

                                <?php elseif ($classeStatus === 'andamento'): ?>

                                    <i class="fa-solid fa-play"></i>

                                <?php else: ?>

                                    <i class="fa-solid fa-check"></i>

                                <?php endif; ?>


                                <?php echo $status; ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- =====================================================
             HISTÓRICO
        ====================================================== -->

        <section class="historico-card">

            <div class="historico-topo">

                <div class="card-cabecalho">

                    <div class="cabecalho-icon documento">

                        <i class="fa-regular fa-file-lines"></i>

                    </div>


                    <div>

                        <h2>
                            Histórico de Exercícios
                        </h2>

                        <p>
                            Veja os exercícios respondidos pelo aluno.
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    id="btnRecolherHistorico"
                    class="btn-recolher-historico"
                >

                    Recolher

                    <i class="fa-solid fa-chevron-up"></i>

                </button>

            </div>


            <div id="conteudoHistorico">

                <!-- FILTROS -->

                <div class="filtros-historico">

                    <div class="filtro-grupo">

                        <label for="filtroModulo">
                            Módulo
                        </label>

                        <select id="filtroModulo">

                            <option value="">
                                Todos os módulos
                            </option>

                            <?php foreach (array_keys($modulosHistorico) as $nomeModulo): ?>

                                <option
                                    value="<?php echo htmlspecialchars($nomeModulo); ?>"
                                >
                                    <?php echo htmlspecialchars($nomeModulo); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="filtro-grupo">

                        <label for="filtroResultado">
                            Resultado
                        </label>

                        <select id="filtroResultado">

                            <option value="">
                                Todos
                            </option>

                            <option value="correto">
                                Correto
                            </option>

                            <option value="incorreto">
                                Incorreto
                            </option>

                        </select>

                    </div>


                    <div class="filtro-grupo filtro-busca">

                        <label for="filtroBusca">
                            Buscar exercício
                        </label>

                        <div class="input-busca">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input
                                type="text"
                                id="filtroBusca"
                                placeholder="Digite parte da pergunta..."
                            >

                        </div>

                    </div>


                    <button
                        type="button"
                        id="limparFiltros"
                        class="btn-limpar-filtros"
                    >

                        Limpar filtros

                    </button>

                </div>


                <!-- CONTADOR -->

                <div class="contador-historico">

                    Exibindo

                    <strong id="quantidadeVisivel">
                        0
                    </strong>

                    de

                    <strong id="quantidadeTotal">
                        0
                    </strong>

                    exercícios

                </div>


                <!-- TABELA -->

                <div class="tabela-historico-wrapper">

                    <table class="tabela-historico">

                        <thead>

                            <tr>

                                <th>Módulo</th>

                                <th>Exercício</th>

                                <th>Resultado</th>

                            </tr>

                        </thead>


                        <tbody id="corpoHistorico">

                            <?php if ($historico): ?>

                                <?php while ($h = $historico->fetch_assoc()): ?>

                                    <tr
                                        class="linha-historico"
                                        data-modulo="<?php echo htmlspecialchars($h['modulo']); ?>"
                                        data-resultado="<?php echo $h['acertou'] ? 'correto' : 'incorreto'; ?>"
                                        data-pergunta="<?php echo htmlspecialchars(strtolower($h['pergunta'])); ?>"
                                    >

                                        <td>

                                            <?php echo htmlspecialchars($h['modulo']); ?>

                                        </td>


                                        <td
                                            title="<?php echo htmlspecialchars($h['pergunta']); ?>"
                                        >

                                            <?php

                                            echo htmlspecialchars(
                                                mb_substr(
                                                    $h['pergunta'],
                                                    0,
                                                    70
                                                )
                                            );

                                            if (mb_strlen($h['pergunta']) > 70) {
                                                echo "...";
                                            }

                                            ?>

                                        </td>


                                        <td>

                                            <?php if ($h['acertou']): ?>

                                                <span class="resultado correto">

                                                    <i class="fa-solid fa-circle-check"></i>

                                                    Correto

                                                </span>

                                            <?php else: ?>

                                                <span class="resultado incorreto">

                                                    <i class="fa-solid fa-circle-xmark"></i>

                                                    Incorreto

                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>


                <div
                    id="semResultados"
                    class="sem-resultados"
                    style="display: none;"
                >

                    <i class="fa-regular fa-folder-open"></i>

                    <span>
                        Nenhum exercício encontrado com os filtros selecionados.
                    </span>

                </div>

            </div>

        </section>

    </main>

</div>


<!-- =====================================================
     CHART
===================================================== -->

<script>

const ctx = document.getElementById("graficoAluno");

new Chart(ctx, {

    type: "bar",

    data: {

        labels: <?php echo json_encode($grafico['labels']); ?>,

        datasets: [{

            label: "Desempenho (%)",

            data: <?php echo json_encode($grafico['medias']); ?>,

            backgroundColor: "#36c987",

            borderRadius: 6,

            borderSkipped: false,

            maxBarThickness: 34

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {

                beginAtZero: true,

                max: 100,

                ticks: {

                    stepSize: 20,

                    color: "#75869a",

                    font: {
                        size: 9,
                        family: "Poppins"
                    }

                },

                grid: {
                    color: "#edf1f5"
                },

                border: {
                    display: false
                }

            },

            x: {

                ticks: {

                    color: "#75869a",

                    font: {
                        size: 8,
                        family: "Poppins"
                    },

                    maxRotation: 28,

                    minRotation: 28

                },

                grid: {
                    display: false
                },

                border: {
                    display: false
                }

            }

        },

        plugins: {

            legend: {
                display: false
            },

            tooltip: {

                callbacks: {

                    label: function(context) {
    return context.raw + "% de desempenho";
}

                }

            }

        }

    }

});

</script>


<!-- =====================================================
     HISTÓRICO
===================================================== -->

<script>

document.addEventListener("DOMContentLoaded", function() {

    const btnRecolherHistorico =
        document.getElementById("btnRecolherHistorico");

    const conteudoHistorico =
        document.getElementById("conteudoHistorico");

    const filtroModulo =
        document.getElementById("filtroModulo");

    const filtroResultado =
        document.getElementById("filtroResultado");

    const filtroBusca =
        document.getElementById("filtroBusca");

    const limparFiltros =
        document.getElementById("limparFiltros");

    const linhas =
        document.querySelectorAll(".linha-historico");

    const quantidadeVisivel =
        document.getElementById("quantidadeVisivel");

    const quantidadeTotal =
        document.getElementById("quantidadeTotal");

    const semResultados =
        document.getElementById("semResultados");


    quantidadeTotal.textContent = linhas.length;


    function aplicarFiltros() {

        const modulo =
            filtroModulo.value.toLowerCase();

        const resultado =
            filtroResultado.value;

        const busca =
            filtroBusca.value
                .toLowerCase()
                .trim();

        let visiveis = 0;


        linhas.forEach(function(linha) {

            const moduloLinha =
                linha.dataset.modulo.toLowerCase();

            const resultadoLinha =
                linha.dataset.resultado;

            const perguntaLinha =
                linha.dataset.pergunta;


            const correspondeModulo =
                modulo === "" ||
                moduloLinha === modulo;

            const correspondeResultado =
                resultado === "" ||
                resultadoLinha === resultado;

            const correspondeBusca =
                busca === "" ||
                perguntaLinha.includes(busca);


            if (
                correspondeModulo &&
                correspondeResultado &&
                correspondeBusca
            ) {

                linha.style.display = "";
                visiveis++;

            } else {

                linha.style.display = "none";

            }

        });


        quantidadeVisivel.textContent = visiveis;

        semResultados.style.display =
            visiveis === 0
                ? "flex"
                : "none";

    }


    filtroModulo.addEventListener(
        "change",
        aplicarFiltros
    );

    filtroResultado.addEventListener(
        "change",
        aplicarFiltros
    );

    filtroBusca.addEventListener(
        "input",
        aplicarFiltros
    );


    limparFiltros.addEventListener(
        "click",
        function() {

            filtroModulo.value = "";
            filtroResultado.value = "";
            filtroBusca.value = "";

            aplicarFiltros();

        }
    );


    let historicoAberto = true;


    btnRecolherHistorico.addEventListener(
        "click",
        function() {

            historicoAberto = !historicoAberto;


            if (historicoAberto) {

                conteudoHistorico.classList.remove(
                    "recolhido"
                );

                btnRecolherHistorico.innerHTML =
                    'Recolher <i class="fa-solid fa-chevron-up"></i>';

            } else {

                conteudoHistorico.classList.add(
                    "recolhido"
                );

                btnRecolherHistorico.innerHTML =
                    'Expandir <i class="fa-solid fa-chevron-down"></i>';

            }

        }
    );


    aplicarFiltros();

});

</script>

</body>

</html>