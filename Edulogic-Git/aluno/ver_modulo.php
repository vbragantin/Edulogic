<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard-aluno-v2.php");
    exit();
}

$usuario_id = $_SESSION['id'];
$modulo_id = intval($_GET['id']);

/* =========================================================
   DADOS DO MÓDULO
========================================================= */

$stmt = $conn->prepare("
    SELECT id, titulo, descricao, ordem
    FROM modulo
    WHERE id = ?
");

$stmt->bind_param("i", $modulo_id);
$stmt->execute();

$modulo = $stmt->get_result()->fetch_assoc();

if (!$modulo) {
    header("Location: dashboard-aluno-v2.php");
    exit();
}

/* =========================================================
   DADOS DO ALUNO
========================================================= */

$nomeAluno = $_SESSION['nome'] ?? 'Aluno';
$primeiroNome = explode(' ', trim($nomeAluno))[0];

$stmt_turma = $conn->prepare("
    SELECT turma_id
    FROM usuario
    WHERE id = ?
");

$stmt_turma->bind_param("i", $usuario_id);
$stmt_turma->execute();

$dados_turma = $stmt_turma->get_result()->fetch_assoc();

$turma_id_aluno = isset($dados_turma['turma_id'])
    ? (int)$dados_turma['turma_id']
    : 0;

$stmt_turma->close();

/* =========================================================
   CONTEÚDOS EXTRAS DO MÓDULO
========================================================= */

$stmt = $conn->prepare("
    SELECT
        id,
        titulo,
        tipo,
        arquivo,
        texto
    FROM conteudo_modulo
    WHERE modulo_id = ?
      AND (turma_id IS NULL OR turma_id = ?)
    ORDER BY ordem ASC
");

$stmt->bind_param("ii", $modulo_id, $turma_id_aluno);
$stmt->execute();

$conteudos_result = $stmt->get_result();
$total_conteudos = $conteudos_result->num_rows;

$conteudos = [];

while ($row = $conteudos_result->fetch_assoc()) {
    $conteudos[] = $row;
}

/* =========================================================
   CONTEÚDOS EXTRAS CONCLUÍDOS
========================================================= */

$stmt_prog = $conn->prepare("
    SELECT conteudo_id
    FROM progresso_conteudo
    WHERE usuario_id = ?
      AND concluido = 1
");

$stmt_prog->bind_param("i", $usuario_id);
$stmt_prog->execute();

$res_prog = $stmt_prog->get_result();

$concluidos = [];

while ($p = $res_prog->fetch_assoc()) {
    $concluidos[] = $p['conteudo_id'];
}

/* =========================================================
   TOTAL DE ATIVIDADES
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM atividade
    WHERE modulo_id = ?
");

$stmt->bind_param("i", $modulo_id);
$stmt->execute();

$total_atividades =
    $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* =========================================================
   ATIVIDADES CONCLUÍDAS
========================================================= */

$stmt = $conn->prepare("
    SELECT COUNT(*) AS concluidas
    FROM progresso_atividade pa
    INNER JOIN atividade a
        ON a.id = pa.atividade_id
    WHERE pa.usuario_id = ?
      AND a.modulo_id = ?
      AND pa.concluido = 1
");

$stmt->bind_param(
    "ii",
    $usuario_id,
    $modulo_id
);

$stmt->execute();

$concluidas =
    $stmt->get_result()->fetch_assoc()['concluidas'] ?? 0;

/* =========================================================
   PROGRESSO DO MÓDULO
========================================================= */

if ($total_atividades > 0) {
    $percentual_modulo =
        round(($concluidas / $total_atividades) * 100);
} else {
    $percentual_modulo = 0;
}

/* =========================================================
   VERIFICAR AULA CONCLUÍDA
========================================================= */

$stmtAula = $conn->prepare("
    SELECT concluido
    FROM progresso_aula
    WHERE usuario_id = ?
      AND modulo_id = ?
      AND concluido = 1
    LIMIT 1
");

$stmtAula->bind_param(
    "ii",
    $usuario_id,
    $modulo_id
);

$stmtAula->execute();

$aulaConcluida =
    $stmtAula->get_result()->num_rows > 0;

/* =========================================================
   ATIVIDADES DO MÓDULO
========================================================= */

$stmtAtv = $conn->prepare("
    SELECT *
    FROM atividade
    WHERE modulo_id = ?
    ORDER BY id ASC
");

$stmtAtv->bind_param("i", $modulo_id);
$stmtAtv->execute();

$resultadoAtividades = $stmtAtv->get_result();

$atividades = [];

while ($atividade = $resultadoAtividades->fetch_assoc()) {
    $atividades[] = $atividade;
}

/* =========================================================
   IDS DAS ATIVIDADES CONCLUÍDAS
========================================================= */

$atividadesConcluidas = [];

$stmt = $conn->prepare("
    SELECT atividade_id
    FROM progresso_atividade
    WHERE usuario_id = ?
      AND concluido = 1
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $atividadesConcluidas[] = $row['atividade_id'];
}

/* =========================================================
   MÓDULO ANTERIOR
========================================================= */

$stmtAnterior = $conn->prepare("
    SELECT id, titulo
    FROM modulo
    WHERE ordem < ?
    ORDER BY ordem DESC
    LIMIT 1
");

$stmtAnterior->bind_param("i", $modulo['ordem']);
$stmtAnterior->execute();

$moduloAnterior =
    $stmtAnterior->get_result()->fetch_assoc();

/* =========================================================
   PRÓXIMO MÓDULO
========================================================= */

$stmtProximo = $conn->prepare("
    SELECT id, titulo
    FROM modulo
    WHERE ordem > ?
    ORDER BY ordem ASC
    LIMIT 1
");

$stmtProximo->bind_param("i", $modulo['ordem']);
$stmtProximo->execute();

$proximoModulo =
    $stmtProximo->get_result()->fetch_assoc();

/* =========================================================
   STATUS
========================================================= */

$moduloConcluido =
    $total_atividades > 0 &&
    $concluidas == $total_atividades;

$ehProjetoFinal = ($modulo_id == 23);

/* Nível visual baseado na ordem da trilha */
if ($modulo['ordem'] <= 4) {
    $nivelModulo = "Básico";
} elseif ($modulo['ordem'] <= 7) {
    $nivelModulo = "Intermediário";
} else {
    $nivelModulo = "Avançado";
}

$numeroModulo =
    str_pad($modulo['ordem'], 2, "0", STR_PAD_LEFT);

function converterYoutubeEmbed($url)
{
    $url = trim($url);

    // youtu.be/VIDEO_ID
    if (preg_match(
        '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
        $url,
        $matches
    )) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    // youtube.com/watch?v=VIDEO_ID
    if (preg_match(
        '/[?&]v=([a-zA-Z0-9_-]{11})/',
        $url,
        $matches
    )) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    // youtube.com/shorts/VIDEO_ID
    if (preg_match(
        '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
        $url,
        $matches
    )) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    // youtube.com/embed/VIDEO_ID
    if (preg_match(
        '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
        $url,
        $matches
    )) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }

    return '';
}

?>



<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($modulo['titulo']); ?> | EduLogic
    </title>
    
    <link
        rel="stylesheet"
        href="../css/style.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<link rel="stylesheet" href="../css/sidebar.css">
        

    <link
        rel="stylesheet"
        href="../css/conteudo-fixo.css">
    

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

</head>

<body class="pagina-modulo">

    <!-- =====================================================
     SIDEBAR
===================================================== -->

   <?php
$paginaAtiva = 'trilha';
include "../includes/sidebar_aluno.php";
?>

    <!-- =====================================================
     CONTEÚDO PRINCIPAL
===================================================== -->

    <main class="modulo-main">

        <!-- TOPO -->

        <header class="topbar-modulo">

            <a
                href="dashboard-aluno-v2.php#trilha"
                class="voltar-trilha">
                ← Voltar para Minha Trilha
            </a>

            <div class="perfil-aluno">

                <div class="avatar-aluno">
                    <?php
                    echo strtoupper(
                        substr($primeiroNome, 0, 1)
                    );
                    ?>
                </div>

                <div>
                    <strong>
                        <?php echo htmlspecialchars($primeiroNome); ?>
                    </strong>

                    <span>Estudante</span>
                </div>

            </div>

        </header>

        <!-- =================================================
         HERO DO MÓDULO
    ================================================== -->

        <section class="modulo-hero">

            <div class="modulo-hero-conteudo">

                <div class="modulo-identificacao">

                    <div class="modulo-icone">
                        &lt;/&gt;
                    </div>

                    <div>

                        <div class="modulo-meta">

                            <span>
                                MÓDULO <?php echo $numeroModulo; ?>
                            </span>

                            <span
                                class="badge-nivel <?php echo strtolower($nivelModulo); ?>">
                                <?php echo $nivelModulo; ?>
                            </span>

                        </div>

                        <h1>
                            <?php
                            echo htmlspecialchars(
                                $modulo['titulo']
                            );
                            ?>
                        </h1>

                        <p>
                            <?php
                            echo htmlspecialchars(
                                $modulo['descricao']
                            );
                            ?>
                        </p>

                    </div>

                </div>

                <div class="progresso-modulo">

                    <div class="progresso-label">

                        <strong>
                            Progresso do Módulo
                        </strong>

                        <strong>
                            <?php echo $percentual_modulo; ?>%
                        </strong>

                    </div>

                    <div class="progresso-track">

                        <div
                            class="progresso-fill"
                            style="width: <?php echo $percentual_modulo; ?>%;"></div>

                    </div>

                </div>

            </div>

            <div class="modulo-hero-mensagem">

                <?php if ($moduloConcluido): ?>

                    <div class="trofeu-grande">
                        🏆
                    </div>

                    <strong>
                        Você concluiu<br>
                        este módulo!
                    </strong>

                <?php else: ?>

                    <div class="ideia-grande">
                        💡
                    </div>

                    <strong>
                        Organize ideias e<br>
                        transforme em soluções!
                    </strong>

                <?php endif; ?>

            </div>

        </section>

        <!-- =================================================
         AULA
    ================================================== -->

        <section class="secao-aula">

            <?php if (!$aulaConcluida): ?>

                <!-- ========================================= -->
                <!-- CARD PARA ENTRAR NO MODO AULA -->
                <!-- ========================================= -->

                <div id="entradaAula" class="entrada-aula">

                    <div class="entrada-aula-icone">
                        📖
                    </div>

                    <div class="entrada-aula-info">
                        <span class="entrada-aula-label">
                            CONTEÚDO DO MÓDULO
                        </span>

                        <h2>Aprenda antes de praticar</h2>

                        <p>
                            Estude o conteúdo deste módulo para aprender os
                            conceitos necessários antes de iniciar as atividades.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="botao-iniciar-aula"
                        onclick="abrirModoAula()">
                        Começar Aula →
                    </button>

                </div>


                <!-- ========================================= -->
                <!-- AMBIENTE DA AULA -->
                <!-- ========================================= -->

                <div id="modoAula" class="modo-aula">

                    <div class="aula-layout">

                        <!-- MENU LATERAL DA AULA -->

                        <aside class="aula-sidebar">

                            <button
                                type="button"
                                class="voltar-modulo"
                                onclick="fecharModoAula()">
                                ← Voltar ao módulo
                            </button>

                            <div class="aula-modulo-info">

                                <span>
                                    MÓDULO <?php echo str_pad($modulo['ordem'], 2, '0', STR_PAD_LEFT); ?>
                                </span>

                                <h2>
                                    <?php echo htmlspecialchars($modulo['titulo']); ?>
                                </h2>

                                <p>
                                    Conteúdo didático
                                </p>

                            </div>

                            <div class="aula-progresso-lateral">
                                <div id="barraLateralAula"></div>
                            </div>

                            <!-- Etapas serão criadas pelo JavaScript -->
                            <div
                                id="listaEtapasAula"
                                class="lista-etapas-aula">
                            </div>

                        </aside>


                        <!-- CONTEÚDO PRINCIPAL -->

                        <main class="aula-principal">

                            <div class="aula-topbar">

                                <div>
                                    <span class="aula-breadcrumb">
                                        Módulo <?php echo str_pad($modulo['ordem'], 2, '0', STR_PAD_LEFT); ?>
                                        ›
                                        <span id="numeroAulaAtual">
                                            Aula 01
                                        </span>
                                    </span>
                                </div>

                                <div class="aula-progresso-topo">

                                    <span>Seu progresso</span>

                                    <div class="aula-progresso-mini">
                                        <div id="barraTopoAula"></div>
                                    </div>

                                    <strong id="porcentagemAula">
                                        0%
                                    </strong>

                                </div>

                            </div>


                            <div class="aula-conteudo">

                                <div class="topo-aula">

                                    <div>
                                        <span class="aula-label">
                                            CONTEÚDO
                                        </span>

                                        <h2>
                                            <?php echo htmlspecialchars($modulo['titulo']); ?>
                                        </h2>
                                    </div>

                                    <span id="contadorEtapa"></span>

                                </div>


                                <div class="etapas">

                                    <?php

                                    $arquivo =
                                        "conteudos_fixos/modulo" .
                                        $modulo['ordem'] .
                                        ".php";

                                    if (file_exists($arquivo)) {
                                        include $arquivo;
                                    }

                                    ?>

                                </div>


                                <div class="navegacao-aula">

                                    <button
                                        id="btnAnterior"
                                        type="button"
                                        class="botao-aula-secundario"
                                        onclick="anteriorEtapa()">
                                        ← Etapa anterior
                                    </button>

                                    <button
                                        id="btnProximo"
                                        type="button"
                                        class="botao-aula-principal"
                                        onclick="proximaEtapa()">
                                        Próxima etapa →
                                    </button>

                                </div>

                            </div>

                        </main>

                    </div>

                </div>

                <!-- AVISO BLOQUEIO -->

                <div class="aviso-atividades">

                    <div class="aviso-icone">
                        🔒
                    </div>

                    <div>

                        <strong>
                            <?php if ($ehProjetoFinal): ?>

                                Conclua a apresentação para liberar
                                as etapas do teste.

                            <?php else: ?>

                                Conclua o conteúdo da aula para
                                liberar as atividades.

                            <?php endif; ?>
                        </strong>

                        <p>
                            Após finalizar a aula, os exercícios serão
                            liberados automaticamente.
                        </p>

                    </div>

                </div>

            <?php else: ?>

                <div class="aula-concluida-card">

                    <div class="aula-concluida-icone">
                        ✓
                    </div>

                    <div>

                        <span class="status-label">
                            AULA CONCLUÍDA
                        </span>

                        <h2>
                            🎉 Muito bem!
                        </h2>

                        <p>
                            Você concluiu o conteúdo deste módulo.
                            Agora pratique o que aprendeu nas
                            atividades abaixo.
                        </p>

                    </div>

                    <a
                        href="#atividades"
                        class="btn-principal-modulo">
                        Ir para as Atividades ↓
                    </a>

                </div>

            <?php endif; ?>

        </section>

        <!-- =================================================
         CONTEÚDOS EXTRAS
    ================================================== -->

        <?php if ($total_conteudos > 0): ?>

            <section class="conteudos-extras">

                <div class="titulo-secao">

                    <div>
                        <h2>📚 Materiais do Módulo</h2>

                        <p>
                            Conteúdos complementares para seus estudos.
                        </p>
                    </div>

                </div>

                <div class="grid-conteudos">

                    <?php foreach ($conteudos as $c): ?>

                        <div class="conteudo-extra-card">

                            <div class="conteudo-extra-topo">

                                <h3>
                                    <?php
                                    echo htmlspecialchars(
                                        $c['titulo']
                                    );
                                    ?>
                                </h3>

                                <?php if (in_array($c['id'], $concluidos)): ?>

                                    <span class="check-concluido">
                                        ✓
                                    </span>

                                <?php endif; ?>

                            </div>

                            <?php if ($c['tipo'] == 'pdf'): ?>

                                <a
                                    href="../<?php echo htmlspecialchars($c['arquivo']); ?>"
                                    target="_blank"
                                    class="btn-principal-modulo">
                                    📄 Abrir PDF
                                </a>

                            <?php elseif ($c['tipo'] == 'video'): ?>

                                <?php
                                $urlVideo = converterYoutubeEmbed($c['arquivo']);
                                ?>

                                <?php if (!empty($urlVideo)): ?>

                                    <div class="video-container">

                                        <iframe
                                            src="<?= htmlspecialchars($urlVideo) ?>"
                                            title="<?= htmlspecialchars($c['titulo'] ?? 'Vídeo da aula') ?>"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            referrerpolicy="strict-origin-when-cross-origin"
                                            allowfullscreen>
                                        </iframe>

                                    </div>

                                <?php else: ?>

                                    <div class="video-erro">
                                        Não foi possível carregar este vídeo.
                                    </div>

                                <?php endif; ?>

                            <?php elseif ($c['tipo'] == 'texto'): ?>

                                <div class="texto-extra">

                                    <?php
                                    echo nl2br(
                                        htmlspecialchars($c['texto'])
                                    );
                                    ?>

                                </div>

                            <?php endif; ?>

                            <div class="conteudo-extra-status">

                                <?php if (in_array($c['id'], $concluidos)): ?>

                                    <span class="badge-concluido">
                                        ✓ Concluído
                                    </span>

                                <?php else: ?>

                                    <a
                                        href="../process/marcar_concluido.php?conteudo_id=<?php echo $c['id']; ?>&modulo_id=<?php echo $modulo_id; ?>"
                                        class="btn-principal-modulo">
                                        Marcar como concluído
                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endif; ?>

        <!-- =================================================
         ATIVIDADES
    ================================================== -->

        <section
            class="secao-atividades"
            id="atividades">

            <div class="titulo-secao atividades-header">

                <div>

                    <h2>

                        <?php if ($ehProjetoFinal): ?>

                            🏆 Etapas do Teste Final

                        <?php else: ?>

                            ☑ Atividades do Módulo

                        <?php endif; ?>

                    </h2>

                    <p>
                        <?php if ($ehProjetoFinal): ?>

                            Conclua cada etapa para finalizar
                            seu teste final.

                        <?php else: ?>

                            Conclua as atividades para fixar o
                            conteúdo e avançar na sua jornada.

                        <?php endif; ?>
                    </p>

                </div>

                <span class="contador-atividades">

                    <?php echo $concluidas; ?>
                    de
                    <?php echo $total_atividades; ?>
                    concluídas

                </span>

            </div>

            <div class="grid-atividades">

                <?php

                $numeroEtapa = 1;
                $etapaAnteriorConcluida = true;

                ?>

                <?php foreach ($atividades as $a): ?>

                    <?php

                    $concluida =
                        in_array(
                            $a['id'],
                            $atividadesConcluidas
                        );

                    if ($ehProjetoFinal) {

                        $liberada =
                            $aulaConcluida &&
                            (
                                $numeroEtapa == 1 ||
                                $etapaAnteriorConcluida
                            );
                    } else {

                        $liberada = $aulaConcluida;
                    }

                    ?>

                    <article
                        class="
                        atividade-card
                        <?php echo $concluida ? 'atividade-concluida' : ''; ?>
                        <?php echo !$liberada ? 'atividade-bloqueada' : ''; ?>
                    ">

                        <div class="atividade-numero">

                            <?php
                            echo str_pad(
                                $numeroEtapa,
                                2,
                                "0",
                                STR_PAD_LEFT
                            );
                            ?>

                        </div>

                        <div class="atividade-conteudo">

                            <div class="atividade-topo">

                                <div>

                                    <?php if ($ehProjetoFinal): ?>

                                        <span class="atividade-etapa-label">
                                            ETAPA <?php echo $numeroEtapa; ?>
                                        </span>

                                    <?php endif; ?>

                                    <h3>
                                        <?php
                                        echo htmlspecialchars(
                                            $a['titulo']
                                        );
                                        ?>
                                    </h3>

                                </div>

                                <?php if ($concluida): ?>

                                    <span class="atividade-status-icone concluida">
                                        ✓
                                    </span>

                                <?php elseif (!$liberada): ?>

                                    <span class="atividade-status-icone bloqueada">
                                        🔒
                                    </span>

                                <?php else: ?>

                                    <span class="atividade-status-icone disponivel">
                                        ▶
                                    </span>

                                <?php endif; ?>

                            </div>

                            <p>
                                <?php
                                echo htmlspecialchars(
                                    $a['descricao']
                                );
                                ?>
                            </p>

                            <div class="atividade-rodape">

                                <?php if ($concluida): ?>

                                    <span class="badge-concluido">
                                        ✓
                                        <?php
                                        echo $ehProjetoFinal
                                            ? "Etapa concluída"
                                            : "Concluída";
                                        ?>
                                    </span>

                                <?php elseif (!$aulaConcluida): ?>

                                    <span class="badge-bloqueado">
                                        🔒 Conclua a aula primeiro
                                    </span>

                                <?php elseif ($ehProjetoFinal && !$liberada): ?>

                                    <span class="badge-bloqueado">
                                        🔒 Complete a etapa anterior
                                    </span>

                                <?php else: ?>

                                    <a
                                        href="atividade.php?id=<?php echo $a['id']; ?>&modulo=<?php echo $modulo_id; ?>"
                                        class="btn-principal-modulo">

                                        <?php if ($ehProjetoFinal): ?>

                                            Iniciar Etapa →

                                        <?php else: ?>

                                            Iniciar Atividade →

                                        <?php endif; ?>

                                    </a>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                    <?php

                    if ($ehProjetoFinal) {
                        $etapaAnteriorConcluida = $concluida;
                    }

                    $numeroEtapa++;

                    ?>

                <?php endforeach; ?>

            </div>

            <?php if (count($atividades) == 0): ?>

                <div class="sem-atividades">
                    Nenhuma atividade disponível ainda.
                </div>

            <?php endif; ?>

        </section>

        <!-- =================================================
         CONCLUSÃO
    ================================================== -->

        <?php if ($moduloConcluido): ?>

            <section class="modulo-finalizado">

                <?php if ($ehProjetoFinal): ?>

                    <div class="finalizado-icone">
                        🏆
                    </div>

                    <div>

                        <span>TRILHA CONCLUÍDA</span>

                        <h2>
                            Teste Final Concluído!
                        </h2>

                        <p>
                            Parabéns! Você concluiu o Sistema Escolar
                            e aplicou na prática os principais conceitos
                            estudados durante a trilha.
                        </p>

                        <strong>
                            🎓 Você concluiu o EduLogic!
                        </strong>

                    </div>

                <?php else: ?>

                    <div class="finalizado-icone">
                        ✓
                    </div>

                    <div>

                        <span>MÓDULO CONCLUÍDO</span>

                        <h2>
                            Excelente trabalho!
                        </h2>

                        <p>
                            Você concluiu todas as atividades deste módulo.
                        </p>

                    </div>

                <?php endif; ?>

            </section>

        <?php endif; ?>

        <!-- =================================================
         NAVEGAÇÃO ENTRE MÓDULOS
    ================================================== -->

        <footer class="navegacao-modulos">

            <div>

                <?php if ($moduloAnterior): ?>

                    <a
                        href="ver_modulo.php?id=<?php echo $moduloAnterior['id']; ?>"
                        class="btn-modulo-anterior">
                        ← Módulo Anterior
                    </a>

                <?php else: ?>

                    <a
                        href="dashboard-aluno-v2.php#trilha"
                        class="btn-modulo-anterior">
                        ← Minha Trilha
                    </a>

                <?php endif; ?>

            </div>

            <div>

                <?php if ($proximoModulo && $moduloConcluido): ?>

                    <a
                        href="ver_modulo.php?id=<?php echo $proximoModulo['id']; ?>"
                        class="btn-proximo-modulo">
                        Próximo Módulo →
                    </a>

                <?php elseif (!$moduloConcluido): ?>

                    <span class="proximo-bloqueado">
                        🔒 Conclua o módulo para avançar
                    </span>

                <?php else: ?>

                    <a
                        href="dashboard-aluno-v2.php"
                        class="btn-proximo-modulo">
                        Voltar ao Dashboard →
                    </a>

                <?php endif; ?>

            </div>

        </footer>

    </main>

    <!-- =====================================================
     JAVASCRIPT DA AULA
===================================================== -->

    <?php if (!$aulaConcluida): ?>

        <script>
            function abrirModoAula() {

                const entrada = document.getElementById("entradaAula");
                const aula = document.getElementById("modoAula");

                if (entrada) {
                    entrada.style.display = "none";
                }

                if (aula) {
                    aula.classList.add("ativo");
                }

                document.body.classList.add("aula-aberta");

                mostrarEtapa();

                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }


            function fecharModoAula() {

                const entrada = document.getElementById("entradaAula");
                const aula = document.getElementById("modoAula");

                if (aula) {
                    aula.classList.remove("ativo");
                }

                if (entrada) {
                    entrada.style.display = "flex";
                }

                document.body.classList.remove("aula-aberta");

                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }


            /* ==========================================
               ETAPAS DA AULA
            ========================================== */

            const etapas = document.querySelectorAll(".etapa");

            let etapaAtual = 0;


            /* ==========================================
               PEGAR TÍTULO DE CADA ETAPA
            ========================================== */

            function pegarTituloEtapa(etapa, index) {

                /*
                 Procura primeiro um título marcado
                 especificamente para a navegação.
                */
                const tituloPersonalizado =
                    etapa.querySelector("[data-titulo-etapa]");

                if (tituloPersonalizado) {
                    return tituloPersonalizado
                        .getAttribute("data-titulo-etapa");
                }

                /*
                 Caso não exista, procura o primeiro
                 H2 ou H3 dentro da etapa.
                */
                const titulo =
                    etapa.querySelector("h2, h3");

                if (titulo) {

                    let texto = titulo.textContent.trim();

                    /*
                     Remove alguns emojis comuns do início
                     para deixar a lateral mais limpa.
                    */
                    texto = texto.replace(
                        /^[^\p{L}\p{N}]+/u,
                        ""
                    );

                    return texto;
                }

                return "Conteúdo " + (index + 1);
            }


            /* ==========================================
               CRIAR MENU LATERAL
            ========================================== */

            function criarMenuEtapas() {

                const lista =
                    document.getElementById("listaEtapasAula");

                if (!lista || etapas.length === 0) {
                    return;
                }

                lista.innerHTML = "";

                etapas.forEach((etapa, index) => {

                    const item =
                        document.createElement("button");

                    item.type = "button";
                    item.className = "item-etapa-aula";

                    const titulo =
                        pegarTituloEtapa(etapa, index);

                    item.innerHTML = `
            <span class="numero-item-etapa">
                ${index + 1}
            </span>

            <span class="texto-item-etapa">
                ${titulo}
            </span>

            <span class="status-item-etapa"></span>
        `;

                    /*
                     Permite voltar para etapas já vistas
                     e também clicar na etapa atual.
                    */
                    item.addEventListener("click", function() {

                        if (index <= etapaAtual) {

                            etapaAtual = index;

                            mostrarEtapa();

                            window.scrollTo({
                                top: 0,
                                behavior: "smooth"
                            });
                        }

                    });

                    lista.appendChild(item);

                });
            }


            /* ==========================================
               ATUALIZAR MENU LATERAL
            ========================================== */

            function atualizarMenuEtapas() {

                const itens =
                    document.querySelectorAll(".item-etapa-aula");

                itens.forEach((item, index) => {

                    item.classList.remove(
                        "ativa",
                        "concluida",
                        "bloqueada"
                    );

                    const numero =
                        item.querySelector(".numero-item-etapa");

                    const status =
                        item.querySelector(".status-item-etapa");


                    /* ETAPAS ANTERIORES */

                    if (index < etapaAtual) {

                        item.classList.add("concluida");

                        if (numero) {
                            numero.innerHTML = "✓";
                        }

                        if (status) {
                            status.innerHTML = "";
                        }

                    }


                    /* ETAPA ATUAL */
                    else if (index === etapaAtual) {

                        item.classList.add("ativa");

                        if (numero) {
                            numero.innerHTML = index + 1;
                        }

                        if (status) {
                            status.innerHTML = "›";
                        }

                    }


                    /* PRÓXIMAS ETAPAS */
                    else {

                        item.classList.add("bloqueada");

                        if (numero) {
                            numero.innerHTML = index + 1;
                        }

                        if (status) {
                            status.innerHTML = "";
                        }

                    }

                });

            }


            /* ==========================================
               MOSTRAR ETAPA
            ========================================== */

            function mostrarEtapa() {

                if (etapas.length === 0) {
                    return;
                }
                const areaConteudo =
                    document.querySelector(".aula-conteudo .etapas");

                if (areaConteudo) {
                    areaConteudo.scrollTop = 0;
                }


                /* Mostrar somente etapa atual */

                etapas.forEach((etapa, index) => {

                    etapa.style.display =
                        index === etapaAtual ?
                        "block" :
                        "none";

                });


                /* ======================================
                   CÁLCULO DO PROGRESSO
                ====================================== */

                const etapaNumero =
                    etapaAtual + 1;

                const porcentagem =
                    Math.round(
                        (etapaAtual / etapas.length) * 100
                    );


                /* ======================================
                   CONTADOR DA ETAPA
                ====================================== */

                const contador =
                    document.getElementById("contadorEtapa");

                if (contador) {

                    contador.innerHTML =
                        "Etapa " +
                        etapaNumero +
                        " de " +
                        etapas.length;

                }


                /* ======================================
                   BARRA DENTRO DO CONTEÚDO
                ====================================== */

                const barra =
                    document.getElementById("barraEtapa");

                if (barra) {

                    barra.style.width =
                        porcentagem + "%";

                }


                /* ======================================
                   BARRA DO TOPO
                ====================================== */

                const barraTopo =
                    document.getElementById("barraTopoAula");

                if (barraTopo) {

                    barraTopo.style.width =
                        porcentagem + "%";

                }


                /* ======================================
                   PORCENTAGEM DO TOPO
                ====================================== */

                const porcentagemTopo =
                    document.getElementById("porcentagemAula");

                if (porcentagemTopo) {

                    porcentagemTopo.innerHTML =
                        porcentagem + "%";

                }


                /* ======================================
                   BARRA DA LATERAL
                ====================================== */

                const barraLateral =
                    document.getElementById("barraLateralAula");

                if (barraLateral) {

                    barraLateral.style.width =
                        porcentagem + "%";

                }


                /* ======================================
                   BOTÃO ANTERIOR
                ====================================== */

                const anterior =
                    document.getElementById("btnAnterior");

                if (anterior) {

                    anterior.style.display =
                        etapaAtual === 0 ?
                        "none" :
                        "inline-flex";

                }


                /* ======================================
                   BOTÃO PRÓXIMO
                ====================================== */

                const proximo =
                    document.getElementById("btnProximo");

                if (proximo) {

                    if (etapaAtual === etapas.length - 1) {

                        proximo.innerHTML =
                            "Concluir Aula ✓";

                        proximo.classList.add(
                            "botao-finalizar-aula"
                        );

                    } else {
                        proximo.innerHTML =
                            "Próxima etapa →";
                        proximo.classList.remove(
                            "botao-finalizar-aula"
                        );

                    }

                }


                /* Atualizar menu lateral */

                atualizarMenuEtapas();

            }


            /* ==========================================
               PRÓXIMA ETAPA
            ========================================== */

            function proximaEtapa() {

                if (etapaAtual < etapas.length - 1) {

                    etapaAtual++;

                    mostrarEtapa();

                    window.scrollTo({
                        top: 0,
                        behavior: "smooth"
                    });

                } else {

                    /*
                     Última etapa:
                     registrar aula como concluída.
                    */

                    window.location.href =
                        "../process/finalizar_aula.php?modulo=<?php echo $modulo_id; ?>";

                }

            }


            /* ==========================================
               ETAPA ANTERIOR
            ========================================== */

            function anteriorEtapa() {

                if (etapaAtual > 0) {

                    etapaAtual--;

                    mostrarEtapa();

                    window.scrollTo({
                        top: 0,
                        behavior: "smooth"
                    });

                }

            }


            /* ==========================================
               INICIALIZAÇÃO
            ========================================== */

            criarMenuEtapas();

            mostrarEtapa();
        </script>

    <?php endif; ?>

</body>

</html>