<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";
require "../includes/alunos_helper.php";

$alunos = listarAlunos(
    $conn,
    $_SESSION['id']
);


/*
|--------------------------------------------------------------------------
| RESUMO DOS ALUNOS
|--------------------------------------------------------------------------
*/

$totalAlunos = count($alunos);

$somaProgresso = 0;
$somaDesempenho = 0;

foreach ($alunos as $aluno) {

    $somaProgresso +=
        (float) $aluno['percentual'];

    $somaDesempenho +=
        (float) $aluno['media'];
}


/*
|--------------------------------------------------------------------------
| PROGRESSO MÉDIO
|--------------------------------------------------------------------------
*/

$progressoMedio = $totalAlunos > 0
    ? round($somaProgresso / $totalAlunos)
    : 0;


/*
|--------------------------------------------------------------------------
| DESEMPENHO MÉDIO
|--------------------------------------------------------------------------
| A média de cada aluno já é calculada com base
| nas atividades concluídas.
|--------------------------------------------------------------------------
*/

$desempenhoMedio = $totalAlunos > 0
    ? round($somaDesempenho / $totalAlunos)
    : 0;


/*
|--------------------------------------------------------------------------
| DADOS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$nomeProfessor =
    $_SESSION['nome'] ?? 'Professor';

$iniciaisProfessor = '';

foreach (
    explode(' ', trim($nomeProfessor))
    as $parte
) {

    if ($parte !== '') {

        $iniciaisProfessor .=
            strtoupper(
                substr($parte, 0, 1)
            );
    }

    if (strlen($iniciaisProfessor) >= 2) {
        break;
    }
}

if ($iniciaisProfessor === '') {
    $iniciaisProfessor = 'P';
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

    <title>Alunos | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <link
        rel="stylesheet"
        href="../css/alunos.css"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="../css/sidebar.css"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >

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
         CONTEÚDO PRINCIPAL
    ====================================================== -->

    <main class="main-content">


        <!-- =================================================
             TOPO
        ================================================== -->

        <header class="topbar">

            <div class="titulo-pagina">

                <div class="titulo-icon">

                    <i class="fa-solid fa-user-graduate"></i>

                </div>

                <div>

                    <h1>
                        Alunos
                    </h1>

                    <p>
                        Acompanhe o progresso dos alunos na trilha oficial.
                    </p>

                </div>

            </div>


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

                    <?php
                    echo htmlspecialchars(
                        $iniciaisProfessor
                    );
                    ?>

                </div>


                <div class="dados-professor">

                    <strong>

                        <?php
                        echo htmlspecialchars(
                            $nomeProfessor
                        );
                        ?>

                    </strong>

                    <span>
                        Professor
                    </span>

                </div>

            </div>

        </header>


        <!-- =================================================
             HERO
        ================================================== -->

        <section class="hero-alunos">

            <div class="hero-info">

                <div class="hero-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div>

                    <h2>
                        Acompanhamento dos Alunos
                    </h2>

                    <p>
                        Visão geral do progresso e desempenho dos alunos na plataforma.
                    </p>

                </div>

            </div>


            <div class="hero-resumo">


                <!-- TOTAL DE ALUNOS -->

                <div class="resumo-item">

                    <div class="resumo-icon azul">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $totalAlunos; ?>
                        </strong>

                        <span>
                            alunos cadastrados
                        </span>

                    </div>

                </div>


                <!-- PROGRESSO MÉDIO -->

                <div class="resumo-item">

                    <div class="resumo-icon verde">

                        <i class="fa-solid fa-chart-simple"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $progressoMedio; ?>%
                        </strong>

                        <span>
                            progresso médio
                        </span>

                    </div>

                </div>


                <!-- DESEMPENHO MÉDIO -->

                <div class="resumo-item">

                    <div class="resumo-icon rosa">

                        <i class="fa-solid fa-bullseye"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $desempenhoMedio; ?>%
                        </strong>

                        <span>
                            desempenho médio
                        </span>

                    </div>

                </div>

            </div>

        </section>


        <!-- =================================================
             ÁREA DOS ALUNOS
        ================================================== -->

        <section class="painel-alunos">

            <div class="painel-cabecalho">

                <div>

                    <h2>
                        Alunos da Plataforma
                    </h2>

                    <p>
                        Visualize o progresso individual de cada aluno.
                    </p>

                </div>


                <div class="filtros-alunos">


                    <!-- BUSCA -->

                    <div class="campo-busca">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="buscarAluno"
                            placeholder="Buscar aluno..."
                            autocomplete="off"
                        >

                    </div>


                    <!-- FILTRO -->

                    <div class="campo-filtro">

                        <i class="fa-solid fa-filter"></i>

                        <select id="filtroAluno">

                            <option value="todos">
                                Todos os alunos
                            </option>

                            <option value="andamento">
                                Em andamento
                            </option>

                            <option value="concluido">
                                Trilha concluída
                            </option>

                        </select>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 CARDS DOS ALUNOS
            ================================================== -->

            <div
                class="lista-alunos"
                id="listaAlunos"
            >

                <?php if (empty($alunos)): ?>


                    <!-- SEM ALUNOS -->

                    <div class="sem-alunos">

                        <i class="fa-solid fa-user-group"></i>

                        <h3>
                            Nenhum aluno encontrado
                        </h3>

                        <p>
                            Ainda não existem alunos cadastrados para exibir.
                        </p>

                    </div>


                <?php else: ?>


                    <?php foreach ($alunos as $index => $a): ?>


                        <?php

                        $percentual =
                            (float) $a['percentual'];

                        $concluido =
                            $percentual >= 100;

                        $classeStatus =
                            $concluido
                                ? 'concluido'
                                : 'andamento';

                        $primeiraLetra =
                            strtoupper(
                                substr(
                                    $a['nome'],
                                    0,
                                    1
                                )
                            );

                        $classeAvatar =
                            'avatar-' .
                            (($index % 3) + 1);

                        ?>


                        <article
                            class="card-aluno"

                            data-status="<?php
                                echo $classeStatus;
                            ?>"

                            data-nome="<?php
                                echo htmlspecialchars(
                                    strtolower(
                                        $a['nome']
                                        . ' '
                                        . $a['email']
                                    )
                                );
                            ?>"
                        >


                            <!-- TRILHA CONCLUÍDA -->

                            <?php if ($concluido): ?>

                                <div class="badge-concluido">

                                    <i class="fa-solid fa-trophy"></i>

                                    Trilha concluída

                                </div>

                            <?php endif; ?>


                            <!-- =====================================
                                 IDENTIFICAÇÃO DO ALUNO
                            ====================================== -->

                            <div class="aluno-topo">

                                <div
                                    class="avatar <?php
                                        echo $classeAvatar;
                                    ?>"
                                >

                                    <?php
                                    echo htmlspecialchars(
                                        $primeiraLetra
                                    );
                                    ?>

                                </div>


                                <div class="aluno-identificacao">

                                    <h3>

                                        <?php
                                        echo htmlspecialchars(
                                            $a['nome']
                                        );
                                        ?>

                                    </h3>

                                    <p>

                                        <?php
                                        echo htmlspecialchars(
                                            $a['email']
                                        );
                                        ?>

                                    </p>

                                </div>

                            </div>


                            <!-- =====================================
                                 PROGRESSO DA TRILHA
                            ====================================== -->

                            <div class="progresso">

                                <div class="progresso-info">

                                    <span>
                                        Trilha concluída
                                    </span>

                                    <strong>

                                        <?php
                                        echo $a['percentual'];
                                        ?>%

                                    </strong>

                                </div>


                                <div class="barra">

                                    <div
                                        class="barra-fill"

                                        style="width: <?php
                                            echo min(
                                                100,
                                                $percentual
                                            );
                                        ?>%;"
                                    ></div>

                                </div>


                                <small>

                                    <?php
                                    echo $a['concluidos'];
                                    ?>

                                    de

                                    <?php
                                    echo $a['total_modulos'];
                                    ?>

                                    módulos concluídos

                                </small>

                            </div>


                            <!-- =====================================
                                 MÓDULO ATUAL
                            ====================================== -->

                            <div
                                class="modulo-atual <?php
                                    echo $concluido
                                        ? 'modulo-concluido'
                                        : '';
                                ?>"
                            >

                                <div class="modulo-icon">

                                    <i class="fa-solid fa-book-open"></i>

                                </div>


                                <div>

                                    <strong>
                                        Módulo Atual
                                    </strong>

                                    <p>

                                        <?php
                                        echo htmlspecialchars(
                                            $a['modulo_atual']
                                        );
                                        ?>

                                    </p>

                                </div>


                                <?php if ($concluido): ?>

                                    <i
                                        class="fa-solid fa-circle-check check-concluido"
                                    ></i>

                                <?php endif; ?>

                            </div>


                            <!-- =====================================
                                 DESEMPENHO
                            ====================================== -->

                            <div class="desempenho">


                                <!-- DESEMPENHO DAS ATIVIDADES -->

                                <div class="desempenho-item">

                                    <span>

                                        <i
                                            class="fa-solid fa-bullseye icone-acertos"
                                        ></i>

                                        Desempenho

                                    </span>


                                    <strong
                                        class="<?php
                                            echo $a['media'] >= 50
                                                ? 'positivo'
                                                : '';
                                        ?>"
                                    >

                                        <?php
                                        echo round(
                                            (float) $a['media']
                                        );
                                        ?>%

                                    </strong>

                                </div>


                                <!-- ATIVIDADES CONCLUÍDAS -->

                                <div class="desempenho-item">

                                    <span>

                                        <i class="fa-regular fa-file-lines"></i>

                                        Atividades

                                    </span>


                                    <strong>

                                        <?php
                                        echo $a['total_atividades'];
                                        ?>

                                    </strong>

                                </div>

                            </div>


                            <!-- =====================================
                                 BOTÃO
                            ====================================== -->

                            <a
                                class="btn-desempenho"

                                href="ver_aluno.php?id=<?php
                                    echo $a['id'];
                                ?>"
                            >

                                Ver desempenho

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </article>


                    <?php endforeach; ?>


                <?php endif; ?>

            </div>

        </section>

    </main>

</div>


<script>

const busca =
    document.getElementById('buscarAluno');

const filtro =
    document.getElementById('filtroAluno');

const cards =
    document.querySelectorAll('.card-aluno');


function filtrarAlunos() {

    const texto =
        busca.value
            .toLowerCase()
            .trim();

    const status =
        filtro.value;


    cards.forEach(card => {

        const nome =
            card.dataset.nome;

        const statusAluno =
            card.dataset.status;


        const correspondeBusca =
            nome.includes(texto);


        const correspondeStatus =
            status === 'todos'
            || status === statusAluno;


        card.style.display =
            correspondeBusca
            && correspondeStatus
                ? ''
                : 'none';

    });

}


busca.addEventListener(
    'input',
    filtrarAlunos
);

filtro.addEventListener(
    'change',
    filtrarAlunos
);

</script>

</body>

</html>