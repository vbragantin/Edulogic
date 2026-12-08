<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'professor') {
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

$stmtProfessor->bind_param("i", $professor_id);
$stmtProfessor->execute();

$professor = $stmtProfessor->get_result()->fetch_assoc();

$nomeProfessor = $professor['nome'] ?? 'Professor';

$partesNome = preg_split('/\s+/', trim($nomeProfessor));

$iniciais = '';

if (!empty($partesNome[0])) {
    $iniciais .= mb_substr($partesNome[0], 0, 1);
}

if (count($partesNome) > 1) {
    $iniciais .= mb_substr(
        $partesNome[count($partesNome) - 1],
        0,
        1
    );
}

$iniciais = mb_strtoupper($iniciais);


/*
|--------------------------------------------------------------------------
| VERIFICA O MÓDULO
|--------------------------------------------------------------------------
*/

$modulo_id = filter_input(
    INPUT_GET,
    'modulo',
    FILTER_VALIDATE_INT
);

if (!$modulo_id) {
    die("Módulo inválido.");
}


/*
|--------------------------------------------------------------------------
| BUSCA O MÓDULO
|--------------------------------------------------------------------------
*/

$stmtModulo = $conn->prepare("
    SELECT
        id,
        titulo,
        descricao,
        objetivo,
        nivel,
        ordem
    FROM modulo
    WHERE id = ?
    LIMIT 1
");

$stmtModulo->bind_param("i", $modulo_id);
$stmtModulo->execute();

$resultModulo = $stmtModulo->get_result();

if ($resultModulo->num_rows === 0) {
    die("Módulo não encontrado.");
}

$modulo = $resultModulo->fetch_assoc();


/*
|--------------------------------------------------------------------------
| TURMAS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmtTurmas = $conn->prepare("
    SELECT
        id,
        nome,
        codigo
    FROM turma
    WHERE professor_id = ?
    ORDER BY nome ASC
");

$stmtTurmas->bind_param("i", $professor_id);
$stmtTurmas->execute();

$turmas = $stmtTurmas->get_result();


/*
|--------------------------------------------------------------------------
| CONTEÚDOS DO MÓDULO
|--------------------------------------------------------------------------
*/

$stmtConteudos = $conn->prepare("
    SELECT
        c.id,
        c.titulo,
        c.tipo,
        c.arquivo,
        c.texto,
        c.ordem,
        t.nome AS turma_nome
    FROM conteudo_modulo c

    INNER JOIN turma t
        ON t.id = c.turma_id

    WHERE
        c.modulo_id = ?
        AND t.professor_id = ?

    ORDER BY
        t.nome ASC,
        c.ordem ASC,
        c.id ASC
");

$stmtConteudos->bind_param(
    "ii",
    $modulo_id,
    $professor_id
);

$stmtConteudos->execute();

$resultConteudos = $stmtConteudos->get_result();

$conteudos = [];

while ($conteudo = $resultConteudos->fetch_assoc()) {
    $conteudos[] = $conteudo;
}

$totalConteudos = count($conteudos);

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Gerenciar Conteúdo | EduLogic
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css"
    >

    <link
        rel="stylesheet"
        href="../css/gerenciar-conteudo.css"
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

</head>

<body>

<div class="layout-conteudo">


    <!-- =====================================================
         SIDEBAR
    ====================================================== -->

   <?php
$paginaAtiva = 'trilha';
include "../includes/sidebar_professor.php";
?>

    <!-- =====================================================
         CONTEÚDO PRINCIPAL
    ====================================================== -->

    <main class="main-conteudo">


        <!-- =================================================
             CABEÇALHO
        ================================================== -->

        <header class="topbar-conteudo">

            <div class="titulo-pagina">

                <div class="titulo-icone">

                    <i class="fa-solid fa-book-open"></i>

                </div>


                <div>

                    <h1>
                        Gerenciar Conteúdo
                    </h1>

                    <p>
                        Adicione, edite e organize os materiais do módulo.
                    </p>

                </div>

            </div>


            <div class="professor-area">

                <div class="notificacao">

                    <i class="fa-regular fa-bell"></i>

                    <span></span>

                </div>


                <div class="avatar-professor">

                    <?= htmlspecialchars($iniciais) ?>

                </div>


                <div class="professor-info">

                    <strong>
                        <?= htmlspecialchars($nomeProfessor) ?>
                    </strong>

                    <span>Professor</span>

                </div>

            </div>

        </header>


        <!-- =================================================
             VOLTAR
        ================================================== -->

        <div class="area-voltar">

            <a
                href="gerenciar_trilha.php"
                class="btn-voltar"
            >

                <i class="fa-solid fa-arrow-left"></i>

                Voltar para a Trilha

            </a>

        </div>


        <!-- =================================================
             INFORMAÇÕES DO MÓDULO
        ================================================== -->

        <section class="modulo-resumo">

            <div class="modulo-info">

                <div class="modulo-icone">

                    <i class="fa-regular fa-file-lines"></i>

                </div>


                <div class="modulo-texto">

                    <span class="numero-modulo">
                        Módulo <?= (int) $modulo['ordem'] ?>
                    </span>

                    <h2>
                        <?= htmlspecialchars($modulo['titulo']) ?>
                    </h2>

                    <p>
                        <?=
                        !empty($modulo['descricao'])
                            ? htmlspecialchars($modulo['descricao'])
                            : 'Conteúdos e materiais complementares deste módulo.'
                        ?>
                    </p>

                </div>

            </div>


            <div class="objetivo-modulo">

                <div class="objetivo-icone">

                    <i class="fa-solid fa-bullseye"></i>

                </div>


                <div>

                    <strong>
                        Objetivo do módulo
                    </strong>

                    <p>
                        <?=
                        !empty($modulo['objetivo'])
                            ? htmlspecialchars($modulo['objetivo'])
                            : 'Desenvolver os conhecimentos propostos neste módulo.'
                        ?>
                    </p>

                </div>

            </div>

        </section>


        <!-- =================================================
             GRID PRINCIPAL
        ================================================== -->

        <div class="conteudo-grid">


            <!-- =============================================
                 ADICIONAR MATERIAL
            ============================================== -->

            <section class="painel-material">

                <div class="painel-cabecalho">

                    <div class="painel-icone">

                        <i class="fa-solid fa-plus"></i>

                    </div>


                    <div>

                        <h2>
                            Adicionar novo material
                        </h2>

                        <p>
                            Preencha as informações para adicionar
                            um novo conteúdo a este módulo.
                        </p>

                    </div>

                </div>


                <form
                    action="../process/processa_conteudo.php"
                    method="POST"
                    enctype="multipart/form-data"
                    class="form-material"
                >

                    <input
                        type="hidden"
                        name="modulo_id"
                        value="<?= (int) $modulo['id'] ?>"
                    >


                    <!-- TURMA -->

                    <div class="campo-form">

                        <label for="turma_id">

                            Turma
                            <span>*</span>

                        </label>


                        <div class="select-wrapper">

                            <select
                                name="turma_id"
                                id="turma_id"
                                required
                            >

                                <option value="">
                                    Selecione a turma
                                </option>


                                <?php if ($turmas->num_rows > 0): ?>

                                    <?php while ($turma = $turmas->fetch_assoc()): ?>

                                        <option
                                            value="<?= (int) $turma['id'] ?>"
                                        >

                                            <?= htmlspecialchars($turma['nome']) ?>

                                            (<?= htmlspecialchars($turma['codigo']) ?>)

                                        </option>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <option
                                        value=""
                                        disabled
                                    >
                                        Você não possui turmas cadastradas
                                    </option>

                                <?php endif; ?>

                            </select>

                        </div>

                    </div>


                    <!-- TÍTULO -->

                    <div class="campo-form">

                        <label for="titulo">

                            Título
                            <span>*</span>

                        </label>


                        <input
                            type="text"
                            name="titulo"
                            id="titulo"
                            maxlength="255"
                            placeholder="Ex.: Aula 1 - O que é um algoritmo?"
                            required
                        >

                    </div>


                    <!-- TIPO -->

                    <div class="campo-form">

                        <label for="tipoSelect">

                            Tipo
                            <span>*</span>

                        </label>


                        <select
                            name="tipo"
                            id="tipoSelect"
                            required
                            onchange="toggleCampos()"
                        >

                            <option value="">
                                Selecione o tipo de material
                            </option>

                            <option value="pdf">
                                PDF
                            </option>

                            <option value="video">
                                Vídeo
                            </option>

                            <option value="texto">
                                Texto
                            </option>

                        </select>

                    </div>


                    <!-- PDF -->

                    <div
                        id="campoArquivo"
                        class="campo-dinamico"
                    >

                        <div class="campo-form">

                            <label for="arquivo">

                                Arquivo PDF
                                <span>*</span>

                            </label>


                            <label
                                for="arquivo"
                                class="upload-area"
                            >

                                <i class="fa-solid fa-cloud-arrow-up"></i>

                                <strong>
                                    Selecionar arquivo PDF
                                </strong>

                                <span id="nomeArquivo">
                                    Nenhum arquivo selecionado
                                </span>

                            </label>


                            <input
                                type="file"
                                name="arquivo"
                                id="arquivo"
                                accept=".pdf,application/pdf"
                                class="input-arquivo"
                            >

                        </div>

                    </div>


                    <!-- VÍDEO -->

                    <div
                        id="campoVideo"
                        class="campo-dinamico"
                    >

                        <div class="campo-form">

                            <label for="link_video">

                                Link do vídeo
                                <span>*</span>

                            </label>


                            <input
                                type="url"
                                name="link_video"
                                id="link_video"
                                placeholder="https://www.youtube.com/..."
                            >

                        </div>

                    </div>


                    <!-- TEXTO -->

                    <div
                        id="campoTexto"
                        class="campo-dinamico"
                    >

                        <div class="campo-form">

                            <label for="texto">

                                Conteúdo
                                <span>*</span>

                            </label>


                            <div class="textarea-wrapper">

                                <textarea
                                    name="texto"
                                    id="texto"
                                    rows="7"
                                    maxlength="5000"
                                    placeholder="Digite o conteúdo aqui..."
                                ></textarea>

                                <span
                                    class="contador-texto"
                                    id="contadorTexto"
                                >
                                    0/5000
                                </span>

                            </div>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="btn-salvar"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Salvar Conteúdo

                    </button>

                </form>

            </section>


            <!-- =============================================
                 MATERIAIS ADICIONADOS
            ============================================== -->

            <section class="painel-materiais">

                <div class="materiais-cabecalho">

                    <div class="materiais-titulo">

                        <div class="painel-icone">

                            <i class="fa-regular fa-file-lines"></i>

                        </div>


                        <div>

                            <h2>
                                Materiais adicionados
                            </h2>

                            <p>
                                Veja e gerencie os materiais já cadastrados
                                neste módulo.
                            </p>

                        </div>

                    </div>


                    <div class="contador-materiais">

                        <?= $totalConteudos ?>

                        <?= $totalConteudos === 1
                            ? 'material'
                            : 'materiais'
                        ?>

                    </div>

                </div>


                <div class="lista-materiais">

                    <?php if ($totalConteudos > 0): ?>


                        <?php foreach ($conteudos as $conteudo): ?>

                            <?php

                            $tipo = strtolower($conteudo['tipo']);

                            $classeTipo = 'tipo-texto';
                            $iconeTipo = 'fa-regular fa-file-lines';

                            if ($tipo === 'pdf') {

                                $classeTipo = 'tipo-pdf';
                                $iconeTipo = 'fa-regular fa-file-pdf';

                            } elseif ($tipo === 'video') {

                                $classeTipo = 'tipo-video';
                                $iconeTipo = 'fa-solid fa-circle-play';

                            }

                            ?>


                            <article class="material-card">


                                <div
                                    class="material-icone <?= $classeTipo ?>"
                                >

                                    <i class="<?= $iconeTipo ?>"></i>

                                </div>


                                <div class="material-conteudo">

                                    <h3>

                                        <?= htmlspecialchars(
                                            $conteudo['titulo']
                                        ) ?>

                                    </h3>


                                    <div class="material-tags">

                                        <span class="tag-turma">

                                            <?= htmlspecialchars(
                                                $conteudo['turma_nome']
                                            ) ?>

                                        </span>


                                        <span
                                            class="tag-tipo <?= $classeTipo ?>"
                                        >

                                            <?= strtoupper(
                                                htmlspecialchars(
                                                    $conteudo['tipo']
                                                )
                                            ) ?>

                                        </span>

                                    </div>


                                    <!-- TEXTO -->

                                    <?php if (
                                        $tipo === 'texto' &&
                                        !empty($conteudo['texto'])
                                    ): ?>

                                        <p class="material-preview">

                                            <?= nl2br(
                                                htmlspecialchars(
                                                    mb_strimwidth(
                                                        $conteudo['texto'],
                                                        0,
                                                        180,
                                                        '...'
                                                    )
                                                )
                                            ) ?>

                                        </p>

                                    <?php endif; ?>


                                    <!-- PDF -->

                                    <?php if (
                                        $tipo === 'pdf' &&
                                        !empty($conteudo['arquivo'])
                                    ): ?>

                                        <a
                                            href="../<?= htmlspecialchars(
                                                $conteudo['arquivo']
                                            ) ?>"
                                            target="_blank"
                                            class="material-link"
                                        >

                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>

                                            Abrir PDF

                                        </a>

                                    <?php endif; ?>


                                    <!-- VÍDEO -->

                                    <?php if (
                                        $tipo === 'video' &&
                                        !empty($conteudo['arquivo'])
                                    ): ?>

                                        <a
                                            href="<?= htmlspecialchars(
                                                $conteudo['arquivo']
                                            ) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="material-link"
                                        >

                                            <i class="fa-solid fa-play"></i>

                                            Abrir vídeo

                                        </a>

                                    <?php endif; ?>

                                </div>


                                <div class="material-acoes">


                                    <!-- EDITAR -->

                                    <a
                                        href="../process/editar_conteudo.php?id=<?= (int) $conteudo['id'] ?>&modulo=<?= (int) $modulo['id'] ?>"
                                        class="btn-material editar"
                                        title="Editar material"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <!-- EXCLUIR -->

                                    <a
                                        href="../process/excluir_conteudo.php?id=<?= (int) $conteudo['id'] ?>&modulo=<?= (int) $modulo['id'] ?>"
                                        class="btn-material excluir"
                                        title="Excluir material"
                                        onclick="return confirmarExclusao();"
                                    >

                                        <i class="fa-regular fa-trash-can"></i>

                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>


                    <?php else: ?>


                        <div class="sem-materiais">

                            <div class="sem-materiais-icone">

                                <i class="fa-regular fa-folder-open"></i>

                            </div>

                            <h3>
                                Nenhum material adicionado
                            </h3>

                            <p>
                                Adicione o primeiro material complementar
                                deste módulo utilizando o formulário ao lado.
                            </p>

                        </div>


                    <?php endif; ?>

                </div>


                <div class="dica-materiais">

                    <div>

                        <i class="fa-solid fa-circle-info"></i>

                    </div>


                    <p>

                        <strong>Dica</strong>

                        Utilize diferentes tipos de materiais,
                        como textos, vídeos e PDFs, para tornar
                        o aprendizado mais dinâmico.

                    </p>

                </div>

            </section>

        </div>

    </main>

</div>


<script>

/*
=========================================================
CAMPOS DINÂMICOS
=========================================================
*/

function toggleCampos() {

    const tipo =
        document.getElementById("tipoSelect").value;

    const campoArquivo =
        document.getElementById("campoArquivo");

    const campoVideo =
        document.getElementById("campoVideo");

    const campoTexto =
        document.getElementById("campoTexto");

    const arquivo =
        document.getElementById("arquivo");

    const video =
        document.getElementById("link_video");

    const texto =
        document.getElementById("texto");


    campoArquivo.style.display = "none";
    campoVideo.style.display = "none";
    campoTexto.style.display = "none";


    arquivo.required = false;
    video.required = false;
    texto.required = false;


    if (tipo === "pdf") {

        campoArquivo.style.display = "block";
        arquivo.required = true;

    } else if (tipo === "video") {

        campoVideo.style.display = "block";
        video.required = true;

    } else if (tipo === "texto") {

        campoTexto.style.display = "block";
        texto.required = true;

    }

}


/*
=========================================================
CONTADOR DO TEXTO
=========================================================
*/

const textarea =
    document.getElementById("texto");

const contador =
    document.getElementById("contadorTexto");


if (textarea && contador) {

    textarea.addEventListener(
        "input",
        function () {

            contador.textContent =
                this.value.length + "/5000";

        }
    );

}


/*
=========================================================
NOME DO PDF
=========================================================
*/

const inputArquivo =
    document.getElementById("arquivo");

const nomeArquivo =
    document.getElementById("nomeArquivo");


if (inputArquivo && nomeArquivo) {

    inputArquivo.addEventListener(
        "change",
        function () {

            if (this.files.length > 0) {

                nomeArquivo.textContent =
                    this.files[0].name;

            } else {

                nomeArquivo.textContent =
                    "Nenhum arquivo selecionado";

            }

        }
    );

}


/*
=========================================================
CONFIRMAÇÃO DE EXCLUSÃO
=========================================================
*/

function confirmarExclusao() {

    return confirm(
        "Deseja realmente excluir este material?"
    );

}

</script>

</body>

</html>