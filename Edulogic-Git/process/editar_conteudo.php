<?php

session_start();

require "../config/conexao.php";

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

$professor_id = (int) $_SESSION['id'];

/*
|--------------------------------------------------------------------------
| VALIDAÇÃO DO CONTEÚDO
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {
    header("Location: ../professor/gerenciar_trilha.php");
    exit();
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| BUSCAR CONTEÚDO
|--------------------------------------------------------------------------
| Também validamos se o conteúdo pertence a uma turma do professor.
*/

$stmt = $conn->prepare("
    SELECT
        c.*,
        t.nome AS turma_nome,
        t.codigo AS turma_codigo,
        m.titulo AS modulo_titulo,
        m.descricao AS modulo_descricao,
        m.ordem AS modulo_ordem
    FROM conteudo_modulo c
    INNER JOIN turma t
        ON t.id = c.turma_id
    INNER JOIN modulo m
        ON m.id = c.modulo_id
    WHERE c.id = ?
      AND t.professor_id = ?
    LIMIT 1
");

$stmt->bind_param("ii", $id, $professor_id);
$stmt->execute();

$result = $stmt->get_result();
$conteudo = $result->fetch_assoc();

if (!$conteudo) {
    echo "Conteúdo não encontrado ou você não possui permissão para editá-lo.";
    exit();
}

/*
|--------------------------------------------------------------------------
| MÓDULO
|--------------------------------------------------------------------------
*/

$modulo_id = (int) $conteudo['modulo_id'];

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

$resultProfessor = $stmtProfessor->get_result();
$professor = $resultProfessor->fetch_assoc();

$nomeProfessor = $professor['nome'] ?? 'Professor';

/*
|--------------------------------------------------------------------------
| INICIAIS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$partesNome = preg_split('/\s+/', trim($nomeProfessor));

$iniciais = '';

if (!empty($partesNome[0])) {
    $iniciais .= mb_substr($partesNome[0], 0, 1);
}

if (count($partesNome) > 1) {
    $iniciais .= mb_substr($partesNome[count($partesNome) - 1], 0, 1);
}

$iniciais = mb_strtoupper($iniciais);

/*
|--------------------------------------------------------------------------
| TURMAS DO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmtTurmas = $conn->prepare("
    SELECT id, nome, codigo
    FROM turma
    WHERE professor_id = ?
    ORDER BY nome ASC
");

$stmtTurmas->bind_param("i", $professor_id);
$stmtTurmas->execute();

$turmas = $stmtTurmas->get_result();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Editar Conteúdo | EduLogic</title>

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../css/editar-conteudo.css"
    >
    <link rel="stylesheet" href="../css/editar-conteudo.css">

<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<link rel="stylesheet" href="../css/sidebar.css">

</head>

<body>

<div class="professor-layout">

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

    <main class="main-content">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="titulo-pagina">

                <div class="titulo-icon">
                    ✎
                </div>

                <div>

                    <h1>
                        Editar Conteúdo
                    </h1>

                    <p>
                        Altere as informações do material e salve as mudanças.
                    </p>

                </div>

            </div>


            <div class="usuario-topo">

                <div class="notificacao">
                    ♧
                </div>

                <div class="avatar">
                    <?= htmlspecialchars($iniciais) ?>
                </div>

                <div class="usuario-dados">

                    <strong>
                        <?= htmlspecialchars($nomeProfessor) ?>
                    </strong>

                    <span>
                        Professor
                    </span>

                </div>

            </div>

        </header>


        <div class="pagina-conteudo">

            <!-- VOLTAR -->

            <a
                class="btn-voltar"
                href="../professor/gerenciar_conteudo.php?modulo=<?= $modulo_id ?>"
            >
                ← Voltar para Gerenciar Conteúdo
            </a>


            <!-- =================================================
                 INFORMAÇÕES DO MÓDULO
            ================================================== -->

            <section class="modulo-resumo">

                <div class="modulo-principal">

                    <div class="modulo-icon">
                        ▤
                    </div>

                    <div>

                        <span class="modulo-numero">

                            Módulo
                            <?= (int) $conteudo['modulo_ordem'] ?>

                        </span>

                        <h2>

                            <?= htmlspecialchars(
                                $conteudo['modulo_titulo']
                            ) ?>

                        </h2>

                        <?php if (!empty($conteudo['modulo_descricao'])): ?>

                            <p>

                                <?= htmlspecialchars(
                                    $conteudo['modulo_descricao']
                                ) ?>

                            </p>

                        <?php endif; ?>

                    </div>

                </div>


                <div class="editando-box">

                    <div class="editando-icon">
                        ◎
                    </div>

                    <div>

                        <strong>
                            Editando material
                        </strong>

                        <p>
                            Faça as alterações necessárias e clique em
                            Salvar Alterações para atualizar o conteúdo.
                        </p>

                    </div>

                </div>

            </section>


            <!-- =================================================
                 FORMULÁRIO
            ================================================== -->

            <section class="editor-card">

                <div class="formulario-area">

                    <div class="secao-titulo">

                        <div class="secao-icon">
                            ▧
                        </div>

                        <div>

                            <h2>
                                Informações do material
                            </h2>

                            <p>
                                Edite os campos abaixo para atualizar o conteúdo.
                            </p>

                        </div>

                    </div>


                    <form
                        action="../process/processa_editar_conteudo.php"
                        method="POST"
                        enctype="multipart/form-data"
                        id="formEditarConteudo"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $conteudo['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="modulo_id"
                            value="<?= $modulo_id ?>"
                        >


                        <!-- TURMA -->

                        <div class="campo">

                            <label for="turma_id">

                                Turma
                                <span>*</span>

                            </label>

                            <select
                                name="turma_id"
                                id="turma_id"
                                required
                            >

                                <?php while ($turma = $turmas->fetch_assoc()): ?>

                                    <option
                                        value="<?= (int) $turma['id'] ?>"
                                        <?= ((int) $turma['id'] === (int) $conteudo['turma_id'])
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars($turma['nome']) ?>

                                        <?php if (!empty($turma['codigo'])): ?>

                                            (<?= htmlspecialchars($turma['codigo']) ?>)

                                        <?php endif; ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- TÍTULO -->

                        <div class="campo">

                            <label for="titulo">

                                Título
                                <span>*</span>

                            </label>

                            <input
                                type="text"
                                name="titulo"
                                id="titulo"
                                value="<?= htmlspecialchars($conteudo['titulo']) ?>"
                                maxlength="150"
                                required
                            >

                        </div>


                        <!-- TIPO -->

                        <div class="campo">

                            <label for="tipo">

                                Tipo
                                <span>*</span>

                            </label>

                            <select
                                name="tipo"
                                id="tipo"
                                onchange="alternarCampos()"
                                required
                            >

                                <option
                                    value="texto"
                                    <?= $conteudo['tipo'] === 'texto'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Texto
                                </option>

                                <option
                                    value="video"
                                    <?= $conteudo['tipo'] === 'video'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Vídeo
                                </option>

                                <option
                                    value="pdf"
                                    <?= $conteudo['tipo'] === 'pdf'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    PDF
                                </option>

                            </select>

                        </div>


                        <!-- TEXTO -->

                        <div
                            class="campo campo-dinamico"
                            id="campo-texto"
                        >

                            <label for="texto">

                                Conteúdo
                                <span>*</span>

                            </label>

                            <textarea
                                name="texto"
                                id="texto"
                                rows="7"
                                maxlength="5000"
                                placeholder="Digite o conteúdo do material..."
                            ><?= htmlspecialchars(trim($conteudo['texto'] ?? '')) ?></textarea>

                            <div class="contador">

                                <span id="contadorTexto">
                                    0
                                </span>/5000

                            </div>

                        </div>


                        <!-- VÍDEO -->

                        <div
                            class="campo campo-dinamico"
                            id="campo-video"
                        >

                            <label for="arquivo_video">

                                Link do vídeo
                                <span>*</span>

                            </label>

                            <input
                                type="url"
                                name="arquivo_video"
                                id="arquivo_video"
                                value="<?= $conteudo['tipo'] === 'video'
                                    ? htmlspecialchars($conteudo['arquivo'] ?? '')
                                    : '' ?>"
                                placeholder="https://www.youtube.com/watch?v=..."
                            >

                            <small>
                                Cole o link normal do vídeo do YouTube.
                            </small>

                        </div>


                        <!-- PDF -->

                        <div
                            class="campo campo-dinamico"
                            id="campo-pdf"
                        >

                            <label for="arquivo_pdf">

                                Arquivo PDF
                                <span>*</span>

                            </label>

                            <?php if (
                                $conteudo['tipo'] === 'pdf'
                                && !empty($conteudo['arquivo'])
                            ): ?>

                                <div class="arquivo-atual">

                                    <div>

                                        <strong>
                                            PDF atual
                                        </strong>

                                        <span>
                                            <?= htmlspecialchars(
                                                basename($conteudo['arquivo'])
                                            ) ?>
                                        </span>

                                    </div>

                                    <a
                                        href="<?= htmlspecialchars($conteudo['arquivo']) ?>"
                                        target="_blank"
                                    >
                                        Visualizar
                                    </a>

                                </div>

                            <?php endif; ?>

                            <label
                                for="arquivo_pdf"
                                class="upload-pdf"
                            >

                                <span class="upload-icon">
                                    ↑
                                </span>

                                <strong>
                                    Selecionar novo PDF
                                </strong>

                                <small>
                                    Deixe sem selecionar para manter o arquivo atual.
                                </small>

                            </label>

                            <input
                                type="file"
                                name="arquivo_pdf"
                                id="arquivo_pdf"
                                accept=".pdf,application/pdf"
                                hidden
                            >

                            <div
                                class="nome-arquivo"
                                id="nomeArquivo"
                            >
                                Nenhum novo arquivo selecionado
                            </div>

                        </div>


                        <!-- AÇÕES -->

                        <div class="acoes-form">

                            <a
                                href="../professor/gerenciar_conteudo.php?modulo=<?= $modulo_id ?>"
                                class="btn-cancelar"
                            >
                                Cancelar
                            </a>

                            <button
                                type="submit"
                                class="btn-salvar"
                            >

                                <span>▣</span>

                                Salvar Alterações

                            </button>

                        </div>

                    </form>

                </div>


                <!-- =================================================
                     DICAS
                ================================================== -->

                <aside class="dicas">

                    <div class="dicas-cabecalho">

                        <div class="dicas-icon">
                            i
                        </div>

                        <strong>
                            Dicas
                        </strong>

                    </div>

                    <ul>

                        <li>
                            Você pode alterar o tipo de material.
                        </li>

                        <li>
                            Mantenha o conteúdo claro e objetivo.
                        </li>

                        <li>
                            Para vídeos, utilize um link válido do YouTube.
                        </li>

                        <li>
                            Para PDFs, envie somente arquivos no formato PDF.
                        </li>

                        <li>
                            Após salvar, o material será atualizado para os
                            alunos da turma.
                        </li>

                    </ul>

                </aside>

            </section>

        </div>

    </main>

</div>


<script>

function alternarCampos() {

    const tipo = document.getElementById("tipo").value;

    const campoTexto = document.getElementById("campo-texto");
    const campoVideo = document.getElementById("campo-video");
    const campoPdf = document.getElementById("campo-pdf");

    const texto = document.getElementById("texto");
    const video = document.getElementById("arquivo_video");

    campoTexto.style.display = "none";
    campoVideo.style.display = "none";
    campoPdf.style.display = "none";

    texto.required = false;
    video.required = false;

    if (tipo === "texto") {

        campoTexto.style.display = "block";
        texto.required = true;

    }

    if (tipo === "video") {

        campoVideo.style.display = "block";
        video.required = true;

    }

    if (tipo === "pdf") {

        campoPdf.style.display = "block";

    }

}


/* =========================================================
   CONTADOR DE TEXTO
========================================================= */

const textarea = document.getElementById("texto");
const contador = document.getElementById("contadorTexto");

function atualizarContador() {

    contador.textContent = textarea.value.length;

}

textarea.addEventListener(
    "input",
    atualizarContador
);


/* =========================================================
   NOME DO PDF
========================================================= */

const inputPdf = document.getElementById("arquivo_pdf");
const nomeArquivo = document.getElementById("nomeArquivo");

inputPdf.addEventListener("change", function () {

    if (this.files.length > 0) {

        nomeArquivo.textContent = this.files[0].name;

    } else {

        nomeArquivo.textContent =
            "Nenhum novo arquivo selecionado";

    }

});


/* =========================================================
   INICIALIZAÇÃO
========================================================= */

document.addEventListener(
    "DOMContentLoaded",
    function () {

        alternarCampos();
        atualizarContador();

    }
);

</script>

</body>
</html>