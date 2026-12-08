<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$nome_professor = $_SESSION['nome'] ?? 'Professor';

$inicial_professor = strtoupper(
    substr(trim($nome_professor), 0, 1)
);

/*
|--------------------------------------------------------------------------
| MÓDULOS DA TRILHA
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    m.*,

    (
        SELECT COUNT(*)
        FROM conteudo_modulo c
        WHERE c.modulo_id = m.id
        AND c.tipo = 'pdf'
    ) AS total_pdf,

    (
        SELECT COUNT(*)
        FROM conteudo_modulo c
        WHERE c.modulo_id = m.id
        AND c.tipo = 'video'
    ) AS total_video,

    (
        SELECT COUNT(*)
        FROM conteudo_modulo c
        WHERE c.modulo_id = m.id
        AND c.tipo = 'texto'
    ) AS total_texto,

    (
        SELECT COUNT(*)
        FROM exercicio e
        WHERE e.modulo_id = m.id
    ) AS total_exercicios

FROM modulo m

ORDER BY m.ordem
";

$resultado_modulos = $conn->query($sql);

$modulos = [];

while ($modulo = $resultado_modulos->fetch_assoc()) {
    $modulos[] = $modulo;
}


/*
|--------------------------------------------------------------------------
| TOTAIS
|--------------------------------------------------------------------------
*/

$total_modulos = count($modulos);

$total_materiais = 0;
$total_videos = 0;
$total_exercicios = 0;

foreach ($modulos as $modulo) {

    $total_materiais +=
        (int)$modulo['total_pdf'] +
        (int)$modulo['total_texto'];

    $total_videos += (int)$modulo['total_video'];

    $total_exercicios += (int)$modulo['total_exercicios'];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Trilha | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/style.css">

    <link
        rel="stylesheet"
        href="../css/gerenciar-trilha.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<link rel="stylesheet" href="../css/sidebar.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body>


    <!-- =====================================================
     SIDEBAR
===================================================== -->

    <?php
$paginaAtiva = 'trilha';
include "../includes/sidebar_professor.php";
?>



    <!-- =====================================================
     CONTEÚDO
===================================================== -->

    <main class="trilha-main">


        <!-- =================================================
         TOPO
    ================================================== -->

        <header class="trilha-topbar">

            <div class="titulo-pagina">

                <div class="titulo-pagina-icone">

                    <i class="fa-solid fa-book"></i>

                </div>

                <div>

                    <h1>Gerenciar Trilha</h1>

                    <p>
                        Organize os conteúdos, exercícios e materiais
                        da trilha de aprendizagem.
                    </p>

                </div>

            </div>


            <div class="professor-area">

                <div class="notificacao">

                    <i class="fa-regular fa-bell"></i>

                    <span></span>

                </div>


                <div class="professor-divisor"></div>


                <div class="professor-avatar">

                    <?php echo htmlspecialchars($inicial_professor); ?>

                </div>


                <div class="professor-info">

                    <strong>
                        <?php echo htmlspecialchars($nome_professor); ?>
                    </strong>

                    <span>Professor</span>

                </div>


                <i class="fa-solid fa-chevron-down professor-seta"></i>

            </div>

        </header>



        <!-- =================================================
         BANNER
    ================================================== -->

        <section class="trilha-banner">

            <div class="banner-conteudo">

                <div class="banner-icone">

                    <i class="fa-solid fa-book-open"></i>

                </div>


                <div>

                    <h2>Trilha Oficial da EduLogic</h2>

                    <p>
                        <?php echo $total_modulos; ?> módulos organizados
                        para ensinar lógica de programação de forma
                        prática e interativa.
                    </p>

                </div>

            </div>


            <div class="banner-direita">

                <i class="fa-solid fa-graduation-cap"></i>

                <strong>
                    Educação que<br>
                    forma futuros!
                </strong>

            </div>

        </section>



        <!-- =================================================
         INDICADORES
    ================================================== -->

        <section class="resumo-trilha">


            <!-- MÓDULOS -->

            <div class="resumo-card">

                <div class="resumo-icone roxo">

                    <i class="fa-solid fa-book-open"></i>

                </div>

                <div>

                    <strong>
                        <?php echo $total_modulos; ?>
                    </strong>

                    <span>
                        Módulos no total
                    </span>

                </div>

            </div>



            <!-- MATERIAIS -->

            <div class="resumo-card">

                <div class="resumo-icone verde">

                    <i class="fa-solid fa-file-lines"></i>

                </div>

                <div>

                    <strong>
                        <?php echo $total_materiais; ?>
                    </strong>

                    <span>
                        Materiais disponíveis
                    </span>

                </div>

            </div>



            <!-- VÍDEOS -->

            <div class="resumo-card">

                <div class="resumo-icone vermelho">

                    <i class="fa-solid fa-video"></i>

                </div>

                <div>

                    <strong>
                        <?php echo $total_videos; ?>
                    </strong>

                    <span>
                        Vídeos disponíveis
                    </span>

                </div>

            </div>



            <!-- EXERCÍCIOS -->

            <div class="resumo-card">

                <div class="resumo-icone amarelo">

                    <i class="fa-solid fa-circle-question"></i>

                </div>

                <div>

                    <strong>
                        <?php echo $total_exercicios; ?>
                    </strong>

                    <span>
                        Exercícios no total
                    </span>

                </div>

            </div>

        </section>



        <!-- =================================================
         FILTROS
    ================================================== -->

        <section class="barra-filtros">

            <div class="filtro-nivel">

                <i class="fa-solid fa-filter"></i>

                <select id="filtroNivel">

                    <option value="todos">
                        Todos os níveis
                    </option>

                    <option value="basico">
                        Básico
                    </option>

                    <option value="intermediario">
                        Intermediário
                    </option>

                    <option value="avancado">
                        Avançado
                    </option>

                </select>

            </div>


            <div class="busca-modulo">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="buscaModulo"
                    placeholder="Buscar módulo..."
                    autocomplete="off">

            </div>

        </section>



        <!-- =================================================
         MÓDULOS
    ================================================== -->

        <section
            class="modulos-grid"
            id="modulosGrid">


            <?php foreach ($modulos as $m): ?>

                <?php

                $ordemModulo = (int)$m['ordem'];

if ($ordemModulo >= 1 && $ordemModulo <= 4) {
    $classeNivel = 'basico';

} elseif ($ordemModulo >= 5 && $ordemModulo <= 7) {
    $classeNivel = 'intermediario';

} elseif ($ordemModulo >= 8 && $ordemModulo <= 10) {
    $classeNivel = 'avancado';

} elseif ($ordemModulo === 11) {
    $classeNivel = 'projeto-final';

} else {
    $classeNivel = 'basico';
}
                ?>


                <article
                    class="modulo-card <?php echo $classeNivel; ?>"
                    data-nivel="<?php echo $classeNivel; ?>"
                    data-titulo="<?php echo htmlspecialchars(
                                        strtolower($m['titulo'])
                                    ); ?>">


                    <!-- TOPO DO CARD -->

                    <div class="modulo-card-topo">

                        <span class="nivel-badge">

                            <i class="fa-solid fa-cube"></i>

                            <?php echo htmlspecialchars($m['nivel']); ?>

                        </span>


                        <span class="numero-modulo">

                            Módulo <?php echo $m['ordem']; ?>

                        </span>

                    </div>



                    <!-- TÍTULO -->

                    <h2 class="modulo-titulo">

                        <?php echo $m['ordem']; ?> •

                        <?php echo htmlspecialchars($m['titulo']); ?>

                    </h2>



                    <!-- DESCRIÇÃO -->

                    <p class="modulo-descricao">

                        <?php echo htmlspecialchars($m['descricao']); ?>

                    </p>



                    <!-- OBJETIVO -->

                    <div class="modulo-objetivo">

                        <strong>Objetivo</strong>

                        <p>

                            <?php echo htmlspecialchars($m['objetivo']); ?>

                        </p>

                    </div>



                    <!-- ESTATÍSTICAS -->

                    <div class="modulo-stats">


                        <div class="modulo-stat pdf">

                            <i class="fa-regular fa-file-pdf"></i>

                            <strong>
                                <?php echo $m['total_pdf']; ?>
                            </strong>

                            <span>PDFs</span>

                        </div>



                        <div class="modulo-stat texto">

                            <i class="fa-regular fa-file-lines"></i>

                            <strong>
                                <?php echo $m['total_texto']; ?>
                            </strong>

                            <span>Textos</span>

                        </div>



                        <div class="modulo-stat video">

                            <i class="fa-solid fa-video"></i>

                            <strong>
                                <?php echo $m['total_video']; ?>
                            </strong>

                            <span>Vídeos</span>

                        </div>



                        <div class="modulo-stat exercicio">

                            <i class="fa-solid fa-circle-question"></i>

                            <strong>
                                <?php echo $m['total_exercicios']; ?>
                            </strong>

                            <span>Exercícios</span>

                        </div>


                    </div>



                    <!-- BOTÃO -->

                    <div class="modulo-acao">

                        <a
                            href="gerenciar_conteudo.php?modulo=<?php echo $m['id']; ?>">

                            <i class="fa-solid fa-folder-open"></i>

                            <span>
                                Gerenciar Módulo
                            </span>

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>


                </article>

            <?php endforeach; ?>


        </section>



        <!-- =================================================
         RESULTADO VAZIO DA BUSCA
    ================================================== -->

        <div
            class="nenhum-modulo"
            id="nenhumModulo">

            <div>

                <i class="fa-solid fa-magnifying-glass"></i>

            </div>

            <strong>Nenhum módulo encontrado</strong>

            <p>
                Tente alterar o nível selecionado ou o termo pesquisado.
            </p>

        </div>


    </main>



    <!-- =====================================================
     JAVASCRIPT
===================================================== -->

    <script>
        const filtroNivel = document.getElementById('filtroNivel');
        const buscaModulo = document.getElementById('buscaModulo');
        const cardsModulos = document.querySelectorAll('.modulo-card');
        const nenhumModulo = document.getElementById('nenhumModulo');


        function normalizarTexto(texto) {

            return texto
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim();
        }


        function filtrarModulos() {

            const nivelSelecionado = filtroNivel.value;

            const busca = normalizarTexto(
                buscaModulo.value
            );

            let encontrados = 0;


            cardsModulos.forEach(card => {

                const nivel = card.dataset.nivel;

                const titulo = normalizarTexto(
                    card.dataset.titulo
                );


                const correspondeNivel =
                    nivelSelecionado === 'todos' ||
                    nivel === nivelSelecionado;


                const correspondeBusca =
                    busca === '' ||
                    titulo.includes(busca);


                if (
                    correspondeNivel &&
                    correspondeBusca
                ) {

                    card.style.display = '';
                    encontrados++;

                } else {

                    card.style.display = 'none';
                }

            });


            nenhumModulo.style.display =
                encontrados === 0 ?
                'flex' :
                'none';
        }


        filtroNivel.addEventListener(
            'change',
            filtrarModulos
        );


        buscaModulo.addEventListener(
            'input',
            filtrarModulos
        );
    </script>


</body>

</html>