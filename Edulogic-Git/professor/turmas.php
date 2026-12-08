<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != "professor") {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$professor_id = (int) $_SESSION['id'];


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

$stmtProfessor->bind_param(
    "i",
    $professor_id
);

$stmtProfessor->execute();

$professor =
    $stmtProfessor
        ->get_result()
        ->fetch_assoc();

$nomeProfessor =
    $professor['nome'] ?? 'Professor';


/*
|--------------------------------------------------------------------------
| INICIAIS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$partesNome =
    preg_split(
        '/\s+/',
        trim($nomeProfessor)
    );

$iniciais = '';

if (!empty($partesNome[0])) {

    $iniciais .=
        mb_substr(
            $partesNome[0],
            0,
            1
        );
}

if (count($partesNome) > 1) {

    $iniciais .=
        mb_substr(
            $partesNome[count($partesNome) - 1],
            0,
            1
        );
}

$iniciais =
    mb_strtoupper($iniciais);


/*
|--------------------------------------------------------------------------
| TURMAS DO PROFESSOR
|--------------------------------------------------------------------------
| Primeiro buscamos as turmas e a quantidade de alunos.
| A média de cada turma será calculada separadamente com base
| nas atividades concluídas.
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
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

$stmt->bind_param(
    "i",
    $professor_id
);

$stmt->execute();

$resultadoTurmas =
    $stmt->get_result();

$turmas = [];

$totalAlunos = 0;


/*
|--------------------------------------------------------------------------
| MÉDIA DE CADA TURMA
|--------------------------------------------------------------------------
*/

while ($turma = $resultadoTurmas->fetch_assoc()) {

    $turma_id =
        (int) $turma['id'];

    $stmtMediaTurma = $conn->prepare("
        SELECT

            ROUND(
                COALESCE(
                    AVG(desempenho_atividade),
                    0
                ),
                2
            ) AS media_turma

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

    $stmtMediaTurma->bind_param(
        "i",
        $turma_id
    );

    $stmtMediaTurma->execute();

    $dadosMediaTurma =
        $stmtMediaTurma
            ->get_result()
            ->fetch_assoc();

    $turma['media_turma'] =
        (float) (
            $dadosMediaTurma['media_turma']
            ?? 0
        );

    $totalAlunos +=
        (int) $turma['total_alunos'];

    $turmas[] =
        $turma;
}

$totalTurmas =
    count($turmas);


/*
|--------------------------------------------------------------------------
| TOTAL DE MÓDULOS
|--------------------------------------------------------------------------
*/

$resultadoModulos = $conn->query("
    SELECT COUNT(*) AS total
    FROM modulo
");

$totalModulos =
    (int) (
        $resultadoModulos
            ->fetch_assoc()['total']
        ?? 0
    );


/*
|--------------------------------------------------------------------------
| MÉDIA GERAL DAS TURMAS
|--------------------------------------------------------------------------
| Cada atividade concluída gera um percentual.
| A média geral é a média desses percentuais considerando
| apenas alunos pertencentes às turmas do professor.
|--------------------------------------------------------------------------
*/

$stmtMedia = $conn->prepare("
    SELECT

        ROUND(
            COALESCE(
                AVG(desempenho_atividade),
                0
            ),
            2
        ) AS media_geral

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

$stmtMedia->bind_param(
    "i",
    $professor_id
);

$stmtMedia->execute();

$dadosMedia =
    $stmtMedia
        ->get_result()
        ->fetch_assoc();

$mediaGeral =
    (float) (
        $dadosMedia['media_geral']
        ?? 0
    );

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Minhas Turmas | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/style.css">

    <link
        rel="stylesheet"
        href="../css/turmas.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<link rel="stylesheet" href="../css/sidebar.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <div class="layout-professor">


        <!-- =====================================
         SIDEBAR
    ====================================== -->

       <?php
$paginaAtiva = 'turmas';
include "../includes/sidebar_professor.php";
?>



        <!-- =====================================
         CONTEÚDO PRINCIPAL
    ====================================== -->

        <main class="main-turmas">


            <!-- =================================
             CABEÇALHO
        ================================== -->

            <header class="topbar-turmas">

                <div class="titulo-pagina">

                    <div class="titulo-icone">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div>

                        <h1>Minhas Turmas</h1>

                        <p>
                            Gerencie suas turmas e acompanhe o progresso dos seus alunos.
                        </p>

                    </div>

                </div>


                <div class="professor-area">

                    <div class="notificacao">

                        <i class="fa-regular fa-bell"></i>

                        <span></span>

                    </div>


                    <div class="avatar-professor">

                        <?php echo htmlspecialchars($iniciais); ?>

                    </div>


                    <div class="professor-info">

                        <strong>
                            <?php echo htmlspecialchars($nomeProfessor); ?>
                        </strong>

                        <span>Professor</span>

                    </div>

                </div>

            </header>



            <!-- =================================
             CARDS DE RESUMO
        ================================== -->

            <section class="resumo-turmas">


                <div class="resumo-card">

                    <div class="resumo-icone azul">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $totalTurmas; ?>
                        </strong>

                        <span>
                            <?php echo $totalTurmas == 1
                                ? 'Turma criada'
                                : 'Turmas criadas'; ?>
                        </span>

                    </div>

                </div>



                <div class="resumo-card">

                    <div class="resumo-icone verde">

                        <i class="fa-solid fa-user-group"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $totalAlunos; ?>
                        </strong>

                        <span>Alunos no total</span>

                    </div>

                </div>



                <div class="resumo-card">

                    <div class="resumo-icone roxo">

                        <i class="fa-solid fa-book-open"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo $totalModulos; ?>
                        </strong>

                        <span>Módulos disponíveis</span>

                    </div>

                </div>



                <div class="resumo-card">

                    <div class="resumo-icone vermelho">

                        <i class="fa-solid fa-chart-column"></i>

                    </div>

                    <div>

                        <strong>
                            <?php echo number_format($mediaGeral, 2, ',', '.'); ?>%
                        </strong>

                        <span>Média geral das turmas</span>

                    </div>

                </div>


            </section>



            <!-- =================================
             ÁREA DAS TURMAS
        ================================== -->

            <section class="painel-turmas">


                <!-- PESQUISA / NOVA TURMA -->

                <div class="acoes-turmas">

                    <div class="busca-turma">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            id="buscarTurma"
                            placeholder="Buscar turma pelo nome ou código...">

                    </div>


                    <a
                        href="criar_turma.php"
                        class="btn-nova-turma">

                        <i class="fa-solid fa-plus"></i>

                        Nova Turma

                    </a>

                </div>



                <!-- =================================
                 SEM TURMAS
            ================================== -->

                <?php if ($totalTurmas == 0): ?>

                    <div class="sem-turmas">

                        <div class="sem-turmas-icone">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <h2>
                            Você ainda não possui turmas
                        </h2>

                        <p>
                            Crie sua primeira turma para começar
                            a organizar seus alunos.
                        </p>

                        <a
                            href="criar_turma.php"
                            class="btn-criar-primeira">

                            <i class="fa-solid fa-plus"></i>

                            Criar primeira turma

                        </a>

                    </div>

                <?php endif; ?>



                <!-- =================================
                 LISTA DE TURMAS
            ================================== -->

                <div
                    class="lista-turmas"
                    id="listaTurmas">

                    <?php foreach ($turmas as $turma): ?>

                        <?php

                        $nomeBusca =
                            mb_strtolower(
                                $turma['nome'] . ' ' . $turma['codigo']
                            );

                        ?>

                        <article
                            class="turma-card"
                            data-busca="<?php echo htmlspecialchars($nomeBusca); ?>">


                            <!-- INFORMAÇÕES PRINCIPAIS -->

                            <div class="turma-principal">

                                <div class="turma-icone">

                                    <i class="fa-solid fa-users"></i>

                                </div>


                                <div class="turma-dados">

                                    <h2>
                                        <?php
                                        echo htmlspecialchars(
                                            $turma['nome']
                                        );
                                        ?>
                                    </h2>


                                    <div class="codigo-area">

                                        <span class="codigo-label">
                                            Código da turma:
                                        </span>


                                        <span class="codigo-turma">

                                            <?php
                                            echo htmlspecialchars(
                                                $turma['codigo']
                                            );
                                            ?>

                                        </span>


                                        <button
                                            type="button"
                                            class="btn-copiar"
                                            data-codigo="<?php echo htmlspecialchars($turma['codigo']); ?>"
                                            onclick="copiarCodigo(this)">
                                            <i class="fa-regular fa-copy"></i>
                                            <span>Copiar</span>
                                        </button>

                                        <form
                                            action="../process/excluir_turma.php"
                                            method="POST"
                                            class="form-excluir-turma"
                                            onsubmit="return confirmarExclusaoTurma(this);">

                                            <input
                                                type="hidden"
                                                name="turma_id"
                                                value="<?php echo (int)$turma['id']; ?>">

                                            <input
                                                type="hidden"
                                                name="turma_nome"
                                                value="<?php echo htmlspecialchars($turma['nome']); ?>">

                                            <button
                                                type="submit"
                                                class="btn-excluir-turma">

                                                <i class="fa-regular fa-trash-can"></i>

                                                <span>Excluir</span>

                                            </button>

                                        </form>

                                    </div>


                                    <div class="data-criacao">

                                        <i class="fa-regular fa-calendar"></i>

                                        Criada em:

                                        <?php
                                        echo date(
                                            "d/m/Y",
                                            strtotime(
                                                $turma['criada_em']
                                            )
                                        );
                                        ?>

                                    </div>

                                </div>

                            </div>



                            <!-- INDICADORES -->

                            <div class="turma-indicadores">


                                <div class="indicador">

                                    <div class="indicador-icone azul">

                                        <i class="fa-solid fa-user-group"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            <?php echo (int)$turma['total_alunos']; ?>
                                        </strong>

                                        <span>Alunos</span>

                                    </div>

                                </div>



                                <div class="indicador">

                                    <div class="indicador-icone roxo">

                                        <i class="fa-solid fa-book-open"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            <?php echo $totalModulos; ?>
                                        </strong>

                                        <span>Módulos</span>

                                    </div>

                                </div>



                                <div class="indicador">

                                    <div class="indicador-icone verde">

                                        <i class="fa-solid fa-chart-column"></i>

                                    </div>

                                    <div>

                                        <strong>
                                            <?php
                                            echo number_format(
                                                (float)$turma['media_turma'],
                                                2,
                                                ',',
                                                '.'
                                            );
                                            ?>%
                                        </strong>

                                        <span>Média da turma</span>

                                    </div>

                                </div>

                            </div>



                            <!-- AÇÕES -->

                            <div class="acoes-card">

                                <button
                                    type="button"
                                    class="btn-menu-card"
                                    title="Mais opções">

                                    <i class="fa-solid fa-ellipsis-vertical"></i>

                                </button>


                                <a
                                    href="alunos.php"
                                    class="btn-detalhes">

                                    Ver alunos

                                    <i class="fa-solid fa-arrow-right"></i>

                                </a>

                            </div>


                        </article>

                    <?php endforeach; ?>

                </div>



                <div
                    class="nenhuma-busca"
                    id="nenhumaBusca">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <p>
                        Nenhuma turma encontrada.
                    </p>

                </div>


            </section>


        </main>

    </div>



    <script>
        // =========================================
        // COPIAR CÓDIGO
        // =========================================

        async function copiarCodigo(botao) {

            const codigo = botao.dataset.codigo;
            const texto = botao.querySelector("span");

            try {

                await navigator.clipboard.writeText(codigo);

                const textoOriginal = texto.textContent;

                texto.textContent = "Copiado!";
                botao.classList.add("copiado");

                setTimeout(() => {

                    texto.textContent = textoOriginal;
                    botao.classList.remove("copiado");

                }, 2000);

            } catch (erro) {

                alert("Não foi possível copiar o código da turma.");

            }

        }


        // =========================================
        // BUSCA DE TURMAS
        // =========================================

        const campoBusca =
            document.getElementById("buscarTurma");

        const cardsTurma =
            document.querySelectorAll(".turma-card");

        const nenhumaBusca =
            document.getElementById("nenhumaBusca");


        if (campoBusca) {

            campoBusca.addEventListener(
                "input",
                function() {

                    const busca =
                        this.value
                        .toLowerCase()
                        .trim();

                    let encontrados = 0;


                    cardsTurma.forEach(function(card) {

                        const dados =
                            card.dataset.busca.toLowerCase();

                        if (dados.includes(busca)) {

                            card.style.display = "";
                            encontrados++;

                        } else {

                            card.style.display = "none";

                        }

                    });


                    if (
                        nenhumaBusca &&
                        cardsTurma.length > 0
                    ) {

                        nenhumaBusca.style.display =
                            encontrados === 0 ?
                            "flex" :
                            "none";

                    }

                }
            );

        }
        function confirmarExclusaoTurma(form) {

    const nomeInput =
        form.querySelector('input[name="turma_nome"]');

    const nome =
        nomeInput ? nomeInput.value : "esta turma";

    return confirm(
        'Tem certeza que deseja excluir a turma "' +
        nome +
        '"?\n\nEssa ação não poderá ser desfeita.'
    );
}
    </script>

</body>

</html>