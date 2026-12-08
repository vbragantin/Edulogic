<?php

session_start();

require "../config/conexao.php";

/*
============================================================
VERIFICAR LOGIN
============================================================
*/

if (
    !isset($_SESSION['id']) ||
    $_SESSION['tipo'] !== 'aluno'
) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario_id = $_SESSION['id'];


/*
============================================================
RECEBER DADOS DA ATIVIDADE
============================================================
*/

$atividade_id = intval($_POST['atividade_id'] ?? 0);

/*
============================================================
BLOQUEAR NOVAS TENTATIVAS
============================================================
*/

$stmt = $conn->prepare("
    SELECT concluido
    FROM progresso_atividade
    WHERE usuario_id = ?
      AND atividade_id = ?
      AND concluido = 1
");

$stmt->bind_param(
    "ii",
    $usuario_id,
    $atividade_id
);

$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    die("
        <div style='
            max-width:600px;
            margin:80px auto;
            background:white;
            padding:40px;
            border-radius:15px;
            text-align:center;
            font-family:Poppins,sans-serif;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
        '>

            <h2>Atividade já concluída</h2>

            <p>
                Esta atividade já foi enviada anteriormente.
            </p>

            <a
                href='../aluno/dashboard-aluno-v2.php'
                style='
                    display:inline-block;
                    margin-top:20px;
                    padding:12px 24px;
                    background:#1e88e5;
                    color:white;
                    text-decoration:none;
                    border-radius:8px;
                '
            >
                Voltar ao Dashboard
            </a>

        </div>
    ");
}

$respostas = $_POST['resposta'] ?? [];


/*
============================================================
VALIDAR ATIVIDADE
============================================================
*/

if ($atividade_id <= 0) {

    die("Atividade inválida.");
}


/*
============================================================
VERIFICAR SE EXISTEM RESPOSTAS
============================================================
*/

if (empty($respostas)) {

    die("Nenhuma resposta foi enviada.");
}

// ============================================================
// VERIFICAR TODAS AS QUESTÕES DA ATIVIDADE
// ============================================================

$stmtTodasQuestoes = $conn->prepare("
    SELECT
        id,
        pergunta,
        tipo,
        correta,
        alternativa_a,
        alternativa_b,
        alternativa_c,
        alternativa_d
    FROM exercicio
    WHERE atividade_id = ?
    ORDER BY id ASC
");
$stmtTodasQuestoes->bind_param(
    "i",
    $atividade_id
);

$stmtTodasQuestoes->execute();

$resultadoTodasQuestoes = $stmtTodasQuestoes->get_result();

$todasQuestoes = [];

while ($questao = $resultadoTodasQuestoes->fetch_assoc()) {
    $todasQuestoes[$questao['id']] = $questao;
}

$totalQuestoes = count($todasQuestoes);

// ============================================================
// VERIFICAR SE TODAS AS QUESTÕES FORAM RESPONDIDAS
// ============================================================

$questoesNaoRespondidas = [];

foreach ($todasQuestoes as $idQuestao => $questao) {

    if (
        !isset($respostas[$idQuestao]) ||
        trim((string)$respostas[$idQuestao]) === ''
    ) {
        $questoesNaoRespondidas[] = $idQuestao;
    }
}

if (!empty($questoesNaoRespondidas)) {

    echo "
    <div style='
        max-width:600px;
        margin:80px auto;
        background:white;
        padding:40px;
        border-radius:15px;
        text-align:center;
        font-family:Poppins,sans-serif;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
    '>

        <h2>⚠️ Existem questões não respondidas</h2>

        <p>
            Você precisa responder todas as questões antes
            de enviar a atividade.
        </p>

        <p>
            Questões não respondidas:
            <strong>" . count($questoesNaoRespondidas) . "</strong>
        </p>

        <button
            onclick='history.back()'
            style='
                margin-top:20px;
                padding:12px 24px;
                background:#1e88e5;
                color:white;
                border:none;
                border-radius:8px;
                cursor:pointer;
                font-size:16px;
            '
        >
            Voltar para a atividade
        </button>

    </div>
    ";

    exit();
}


/*
============================================================
VARIÁVEIS DO RESULTADO
============================================================
*/
$acertos = 0;
$totalQuestoes = 0;


/*
============================================================
PREPARAR CONSULTA DOS EXERCÍCIOS
============================================================
*/

$stmtExercicio = $conn->prepare("
    SELECT
        id,
        pergunta,
        tipo,
        correta
    FROM exercicio
    WHERE id = ?
      AND atividade_id = ?
");


if (!$stmtExercicio) {

    die("Erro ao preparar consulta dos exercícios: "
        . $conn->error);
}


/*
============================================================
PREPARAR INSERT DO RESULTADO
============================================================
*/

$stmtResultado = $conn->prepare("
    INSERT INTO resultado
    (
        usuario_id,
        exercicio_id,
        acertou
    )
    VALUES (?, ?, ?)
    ON DUPLICATE KEY UPDATE
        acertou = VALUES(acertou)
");


if (!$stmtResultado) {

    die("Erro ao preparar gravação do resultado: "
        . $conn->error);
}

/*
============================================================
FEEDBACK DAS QUESTÕES
============================================================
*/

$feedbackQuestoes = [];

/*
============================================================
PROCESSAR CADA RESPOSTA
============================================================
*/

foreach ($todasQuestoes as $exercicio_id => $exercicio) {

    $exercicio_id = intval($exercicio_id);


    /*
    --------------------------------------------------------
    BUSCAR EXERCÍCIO
    --------------------------------------------------------
    */

    $resposta = $respostas[$exercicio_id] ?? '';

    $tipo = $exercicio['tipo'];
    $correta = $exercicio['correta'];

    $respostaAluno = trim((string)$resposta);
    $respostaCorreta = trim((string)$correta);

    $acertou = 0;

    $tipo = $exercicio['tipo'];

    $correta = $exercicio['correta'];


    /*
    --------------------------------------------------------
    NORMALIZAR RESPOSTA DO ALUNO
    --------------------------------------------------------
    */

    $respostaAluno = trim((string)$resposta);

    $respostaCorreta = trim((string)$correta);


    $acertou = 0;


    /*
    ========================================================
    1. MÚLTIPLA ESCOLHA
    ========================================================
    */

    if ($tipo === 'multipla_escolha') {

        $respostaAluno =
            strtoupper($respostaAluno);

        $respostaCorreta =
            strtoupper($respostaCorreta);


        if ($respostaAluno === $respostaCorreta) {

            $acertou = 1;
        }
    }


    /*
    ========================================================
    2. VERDADEIRO / FALSO
    ========================================================
    */ elseif ($tipo === 'verdadeiro_falso') {

        $respostaAluno =
            strtoupper($respostaAluno);

        $respostaCorreta =
            strtoupper($respostaCorreta);


        if ($respostaAluno === $respostaCorreta) {

            $acertou = 1;
        }
    }


    /*
    ========================================================
    3. RESPOSTA CURTA
    ========================================================
    */ elseif ($tipo === 'resposta_curta') {

        // Normaliza a resposta do aluno
        $respostaAluno = mb_strtolower(
            preg_replace('/\s+/', ' ', trim($respostaAluno)),
            'UTF-8'
        );

        // Divide as respostas corretas cadastradas no banco
        $respostasAceitas = explode('|', $respostaCorreta);

        foreach ($respostasAceitas as $opcao) {

            $opcao = mb_strtolower(
                preg_replace('/\s+/', ' ', trim($opcao)),
                'UTF-8'
            );

            if ($respostaAluno === $opcao) {
                $acertou = 1;
                break;
            }
        }
    }


    /*
    ========================================================
    4. SAÍDA DE CÓDIGO
    ========================================================
    */ elseif ($tipo === 'saida_codigo') {

        /*
        Remove espaços no início/fim
        e normaliza quebras de linha.
        */

        $respostaAluno =
            trim(
                preg_replace(
                    "/\r\n|\r/",
                    "\n",
                    $respostaAluno
                )
            );


        $respostaCorreta =
            trim(
                preg_replace(
                    "/\r\n|\r/",
                    "\n",
                    $respostaCorreta
                )
            );


        /*
        Remove espaços duplicados.
        */

        $respostaAluno =
            preg_replace(
                '/[ \t]+/',
                ' ',
                $respostaAluno
            );


        $respostaCorreta =
            preg_replace(
                '/[ \t]+/',
                ' ',
                $respostaCorreta
            );


        if ($respostaAluno === $respostaCorreta) {

            $acertou = 1;
        }
    }


    /*
    ========================================================
    5. COMPLETAR CÓDIGO
    ========================================================
    */ elseif ($tipo === 'complete_codigo') {

        /*
        Para código, vamos comparar ignorando:
        - espaços extras
        - quebras de linha
        - diferença entre maiúsculas/minúsculas
        */

        $respostaAluno =
            strtolower(
                trim($respostaAluno)
            );


        $respostaCorreta =
            strtolower(
                trim($respostaCorreta)
            );


        /*
        Remove espaços e quebras de linha
        para evitar erros apenas de formatação.
        */

        $respostaAluno =
            preg_replace(
                '/\s+/',
                '',
                $respostaAluno
            );


        $respostaCorreta =
            preg_replace(
                '/\s+/',
                '',
                $respostaCorreta
            );


        if ($respostaAluno === $respostaCorreta) {

            $acertou = 1;
        }
    }


    /*
    ========================================================
    6. ORDENE
    ========================================================
    */ elseif ($tipo === 'ordene') {

        /*
        Exemplo:

        correta:
        2,1,4,3

        aluno:
        2, 1, 4, 3

        Os dois devem ser considerados iguais.
        */


        $respostaAluno =
            str_replace(
                ' ',
                '',
                $respostaAluno
            );


        $respostaCorreta =
            str_replace(
                ' ',
                '',
                $respostaCorreta
            );


        if ($respostaAluno === $respostaCorreta) {

            $acertou = 1;
        }
    }


    /*
    ========================================================
    TIPO DESCONHECIDO
    ========================================================
    */ else {

        $acertou = 0;
    }


    /*
    ========================================================
    CONTADORES
    ========================================================
    */
    $totalQuestoes++;

    if ($acertou) {
        $acertos++;
    }

    /*
    ========================================================
    SALVAR RESULTADO
    ========================================================
    */

    $stmtResultado->bind_param(
        "iii",
        $usuario_id,
        $exercicio_id,
        $acertou
    );


    if (!$stmtResultado->execute()) {

        die("Erro ao salvar resultado: "
            . $stmtResultado->error);
    }

    $feedbackQuestoes[] = [
    'pergunta' => $exercicio['pergunta'] ?? '',
    'tipo' => $tipo,

    'resposta_aluno' => $respostaAluno ?? '',
    'resposta_correta' => $respostaCorreta ?? '',

    'alternativa_a' => $exercicio['alternativa_a'] ?? '',
    'alternativa_b' => $exercicio['alternativa_b'] ?? '',
    'alternativa_c' => $exercicio['alternativa_c'] ?? '',
    'alternativa_d' => $exercicio['alternativa_d'] ?? '',

    'acertou' => $acertou
];
}


/*
============================================================
GUARDAR FEEDBACK DA QUESTÃO
============================================================
*/


/*
============================================================
CALCULAR NOTA
============================================================
*/

$nota =
    ($totalQuestoes > 0)
    ? ($acertos / $totalQuestoes) * 100
    : 0;


/*
============================================================
ARREDONDAR NOTA
============================================================
*/

$nota = round($nota, 2);


/*
============================================================
DEFINIR COR DA BARRA
============================================================
*/

$cor = "#e74c3c";


if ($nota >= 70) {

    $cor = "#2ecc71";
} elseif ($nota >= 50) {

    $cor = "#f1c40f";
}


/*
============================================================
MENSAGEM
============================================================
*/

if ($nota >= 70) {

    $mensagem =
        "Excelente desempenho! Continue assim 🚀";
} elseif ($nota >= 50) {

    $mensagem =
        "Bom trabalho! Você está evoluindo 📚";
} else {

    $mensagem =
        "Continue praticando para melhorar 💪";
}

/*
============================================================
REGISTRAR CONCLUSÃO DA ATIVIDADE
============================================================
*/

// Marca a atividade como concluída
$stmtAtividade = $conn->prepare("
    INSERT INTO progresso_atividade
    (usuario_id, atividade_id, concluido, data_conclusao)
    VALUES (?, ?, 1, NOW())
    ON DUPLICATE KEY UPDATE
        concluido = 1,
        data_conclusao = NOW()
");

$stmtAtividade->bind_param(
    "ii",
    $usuario_id,
    $atividade_id
);

$stmtAtividade->execute();

$modulo_id = 0;
$ehProjetoFinal = false;
$projetoFinalConcluido = false;

/*
============================================================
DESCOBRIR O MÓDULO DA ATIVIDADE
============================================================
*/

$stmtModulo = $conn->prepare("
    SELECT modulo_id
    FROM atividade
    WHERE id = ?
");

$stmtModulo->bind_param(
    "i",
    $atividade_id
);

$stmtModulo->execute();

$modulo = $stmtModulo->get_result()->fetch_assoc();


if ($modulo) {

    $modulo_id = $modulo['modulo_id'];

    $modulo_id = intval($modulo_id);

    $ehProjetoFinal = ($modulo_id === 23);

    /*
    ========================================================
    CONTAR ATIVIDADES DO MÓDULO
    ========================================================
    */

    $stmtTotal = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM atividade
    WHERE modulo_id = ?
");

    $stmtTotal->bind_param(
        "i",
        $modulo_id
    );

    $stmtTotal->execute();

    $totalAtividadesModulo =
        $stmtTotal
            ->get_result()
            ->fetch_assoc()['total'];


    /*
    ========================================================
    CONTAR ATIVIDADES CONCLUÍDAS PELO ALUNO
    ========================================================
    */

    $stmtConcluidas = $conn->prepare("
        SELECT COUNT(*) AS concluidas
        FROM progresso_atividade pa
        INNER JOIN atividade a
            ON a.id = pa.atividade_id
        WHERE
            pa.usuario_id = ?
            AND a.modulo_id = ?
            AND pa.concluido = 1
    ");

    $stmtConcluidas->bind_param(
        "ii",
        $usuario_id,
        $modulo_id
    );

    $stmtConcluidas->execute();

    $concluidas =
        $stmtConcluidas
            ->get_result()
            ->fetch_assoc()['concluidas'];


    /*
    ========================================================
    SE TODAS AS ATIVIDADES FORAM CONCLUÍDAS,
    CONCLUI O MÓDULO
    ========================================================
    */

    if (
        $totalAtividadesModulo > 0 &&
        $totalAtividadesModulo == $concluidas
    ) {
        if ($ehProjetoFinal) {
            $projetoFinalConcluido = true;
        }

        $stmtProgresso = $conn->prepare("
            INSERT INTO progresso_aula
            (usuario_id, modulo_id, concluido)
            VALUES (?, ?, 1)
            ON DUPLICATE KEY UPDATE
                concluido = 1,
                data_conclusao = NOW()
        ");

        $stmtProgresso->bind_param(
            "ii",
            $usuario_id,
            $modulo_id
        );

        $stmtProgresso->execute();
    }
}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?php
        echo $ehProjetoFinal
            ? 'Resultado da Etapa'
            : 'Resultado da Atividade';
        ?>
    </title>

    <link
        rel="stylesheet"
        href="../css/style.css">

    <style>
        .resultado-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .resultado-card {
            width: 100%;
            max-width: 650px;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .resultado-card h1 {
            margin-bottom: 20px;
            color: #1e3a5f;
        }

        .resultado-card p {
            font-size: 16px;
            margin-bottom: 12px;
            color: #555;
        }

        .barra-resultado {
            width: 100%;
            height: 28px;
            background: #eee;
            border-radius: 20px;
            overflow: hidden;
            margin-top: 25px;
            margin-bottom: 25px;
        }

        .barra-fill {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            transition: width 0.5s ease;
        }

        .resultado-msg {
            width: 100%;
            max-width: 650px;
            margin-top: 15px;
            margin-bottom: 25px;
            font-size: 15px;
            color: #666;
            text-align: center;
        }

        .resultado-container>h2 {
            width: 100%;
            max-width: 650px;
        }

        .resultado-container>hr {
            width: 100%;
            max-width: 650px;
        }

        .resultado-container>div:not(.resultado-card) {
            width: 100%;
            max-width: 650px;
        }

        body {
            margin: 0;
            background: #f5f8fc;
            color: #08234d;
        }

        .resultado-header {
            width: 100%;
            height: 78px;
            background: #ffffff;
            border-bottom: 1px solid #e4ebf3;
            display: flex;
            align-items: center;
        }

        .resultado-header-conteudo {
            width: min(1320px, calc(100% - 60px));
            margin: 0 auto;

            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .resultado-logo {
            display: flex;
            align-items: center;
            gap: 12px;

            font-size: 24px;
            font-weight: 700;
            color: #08234d;
        }

        .resultado-logo-icone {
            width: 44px;
            height: 44px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #2de0c2;
            border-radius: 10px;

            color: #08234d;
            font-weight: 700;

            box-shadow: 0 6px 18px rgba(45, 224, 194, .18);
        }

        .resultado-usuario {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .resultado-avatar {
            width: 42px;
            height: 42px;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #08234d;
            color: white;

            font-weight: 600;
        }

        .resultado-usuario-info {
            display: flex;
            flex-direction: column;
        }

        .resultado-usuario-info strong {
            font-size: 14px;
            color: #08234d;
        }

        .resultado-usuario-info span {
            font-size: 12px;
            color: #6d7f9d;
        }

        .resultado-container {
            justify-content: flex-start;
            min-height: calc(100vh - 78px);
            padding: 42px 20px 60px;
        }

        .resultado-card-novo {
            max-width: 900px;
            padding: 34px 38px;

            display: grid;
            grid-template-columns: 72px 1fr 130px;
            align-items: center;
            gap: 28px;

            text-align: left;

            border: 1px solid #e3eaf2;
            box-shadow: 0 12px 35px rgba(8, 35, 77, .07);
        }

        .resultado-icone {
            width: 66px;
            height: 66px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 18px;

            background: #e9faf4;
            color: #0bb875;

            font-size: 30px;
            font-weight: 700;
        }

        .resultado-conteudo {
            min-width: 0;
        }

        .resultado-label {
            display: block;

            margin-bottom: 5px;

            color: #0bb875;

            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .resultado-card-novo h1 {
            margin: 0 0 6px;

            color: #08234d;

            font-size: 28px;
            line-height: 1.2;
        }

        .resultado-card-novo .resultado-descricao {
            margin: 0 0 20px;

            color: #657797;

            font-size: 14px;
        }

        .resultado-progresso {
            width: 100%;
        }

        .resultado-progresso-info {
            display: flex;
            justify-content: space-between;
            align-items: center;

            margin-bottom: 7px;

            font-size: 12px;
            color: #536887;
        }

        .resultado-progresso-info strong {
            color: #08234d;
        }

        .resultado-card-novo .barra-resultado {
            height: 9px;

            margin: 0;

            background: #e6edf4;
            border-radius: 20px;
        }

        .resultado-card-novo .barra-fill {
            height: 100%;

            background: #10bc7a;

            border-radius: 20px;

            min-width: 4px;
        }

        .resultado-nota {
            min-height: 115px;

            padding: 18px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            border-left: 1px solid #e2e8f0;
        }

        .resultado-nota span {
            color: #71819a;

            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .resultado-nota strong {
            margin: 4px 0;

            color: #08234d;

            font-size: 32px;
            line-height: 1;
        }

        .resultado-nota small {
            color: #7b8ca6;
            font-size: 12px;
        }

        @media (max-width: 700px) {

            .resultado-card-novo {
                grid-template-columns: 55px 1fr;
                padding: 25px;
            }

            .resultado-icone {
                width: 52px;
                height: 52px;
            }

            .resultado-nota {
                grid-column: 1 / -1;

                min-height: auto;

                border-left: none;
                border-top: 1px solid #e2e8f0;
            }
        }
        /* =========================================
   REVISÃO DA ATIVIDADE
========================================= */

.revisao-cabecalho {
    width: 100%;
    margin: 45px 0 22px;

    display: flex;
    align-items: center;
    gap: 14px;

    text-align: left;
}

.revisao-icone {
    width: 46px;
    height: 46px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: #e8f8f2;
    color: #0bb875;

    font-size: 21px;
    font-weight: 700;
}

.revisao-cabecalho h2 {
    margin: 0 0 3px;

    color: #08234d;

    font-size: 22px;
    font-weight: 700;
}

.revisao-cabecalho p {
    margin: 0;

    color: #70819d;

    font-size: 13px;
}


/* LISTA */

.lista-revisao {
    width: 100%;

    display: flex;
    flex-direction: column;
    gap: 16px;
}


/* CARD */

.revisao-card {
    width: 100%;

    padding: 22px 24px;

    background: #ffffff;

    border: 1px solid #e1e8f0;
    border-left: 4px solid #dbe4ed;

    border-radius: 14px;

    box-shadow: 0 5px 18px rgba(8, 35, 77, .035);

    text-align: left;
}

.revisao-card.correta {
    border-left-color: #0bb875;
}

.revisao-card.incorreta {
    border-left-color: #ef5b55;
}


/* TOPO DO CARD */

.revisao-card-topo {
    display: flex;
    align-items: center;
    gap: 12px;

    padding-bottom: 16px;
    margin-bottom: 18px;

    border-bottom: 1px solid #edf1f5;
}

.revisao-numero {
    width: 38px;
    height: 38px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: #edf5ff;
    color: #0878e8;

    font-size: 15px;
    font-weight: 700;
}

.revisao-identificacao {
    flex: 1;
}

.revisao-identificacao span {
    color: #08234d;

    font-size: 13px;
    font-weight: 700;

    letter-spacing: .3px;
}


/* STATUS */

.revisao-status {
    display: flex;
    align-items: center;
    gap: 7px;

    padding: 7px 11px;

    border-radius: 30px;

    font-size: 11px;
    font-weight: 600;
}

.revisao-card.correta .revisao-status {
    background: #e9faf3;
    color: #07965f;
}

.revisao-card.incorreta .revisao-status {
    background: #fff0ef;
    color: #d94a45;
}

.status-icone {
    width: 18px;
    height: 18px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    font-size: 11px;
    font-weight: 700;
}

.revisao-card.correta .status-icone {
    background: #c9f4e3;
}

.revisao-card.incorreta .status-icone {
    background: #ffd9d6;
}


/* PERGUNTA */

.revisao-pergunta {
    margin-bottom: 20px;
}

.revisao-label {
    display: block;

    margin-bottom: 7px;

    color: #7a8ba5;

    font-size: 10px;
    font-weight: 700;

    letter-spacing: .8px;
}

.revisao-pergunta p {
    margin: 0;

    color: #08234d;

    font-size: 15px;
    font-weight: 600;

    line-height: 1.55;
}


/* RESPOSTAS */

.revisao-respostas {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.resposta-aluno,
.resposta-correta {
    padding: 13px 15px;

    border: 1px solid #e2e9f0;
    border-radius: 10px;

    background: #f8fafc;
}

.revisao-card.correta .resposta-aluno {
    background: #f0fbf7;
    border-color: #ccefe1;
}

.revisao-card.incorreta .resposta-aluno {
    background: #fff5f4;
    border-color: #f3d1ce;
}

.resposta-correta {
    background: #f0fbf7;
    border-color: #ccefe1;
}


/* CONTEÚDO DA RESPOSTA */

.resposta-conteudo {
    display: flex;
    align-items: center;
    gap: 10px;

    color: #344a68;

    font-size: 12px;
    font-weight: 500;
}

.resposta-letra {
    width: 30px;
    height: 30px;
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 8px;

    background: #e7eef7;
    color: #244c78;

    font-size: 12px;
    font-weight: 700;
}

.revisao-card.correta .resposta-letra,
.resposta-correta .resposta-letra {
    background: #d7f5e8;
    color: #07965f;
}

.revisao-card.incorreta .resposta-aluno .resposta-letra {
    background: #ffe0de;
    color: #d94a45;
}


/* RESPONSIVO */

@media (max-width: 700px) {

    .revisao-card {
        padding: 18px;
    }

    .revisao-card-topo {
        flex-wrap: wrap;
    }

    .revisao-status {
        margin-left: 50px;
    }

    .revisao-respostas {
        grid-template-columns: 1fr;
    }
}
    </style>

</head>


<body>

    <header class="resultado-header">

        <div class="resultado-header-conteudo">

            <div class="resultado-logo">
                <div class="resultado-logo-icone">
                    { }
                </div>

                <span>EduLogic</span>
            </div>

            <div class="resultado-usuario">

                <div class="resultado-avatar">
                    A
                </div>

                <div class="resultado-usuario-info">
                    <strong>Aluno</strong>
                    <span>Estudante</span>
                </div>

            </div>

        </div>

    </header>

    <div class="resultado-container">


        <div class="resultado-card resultado-card-novo">

            <div class="resultado-icone">
                <?php echo $nota >= 70 ? '✓' : '↗'; ?>
            </div>

            <div class="resultado-conteudo">

                <span class="resultado-label">
                    <?php if ($ehProjetoFinal): ?>
                        ETAPA CONCLUÍDA
                    <?php else: ?>
                        ATIVIDADE CONCLUÍDA
                    <?php endif; ?>
                </span>

                <h1>
                    <?php if ($nota >= 70): ?>
                        Muito bem!
                    <?php elseif ($nota >= 50): ?>
                        Bom trabalho!
                    <?php else: ?>
                        Continue praticando!
                    <?php endif; ?>
                </h1>

                <p class="resultado-descricao">
                    Você acertou
                    <strong>
                        <?php echo $acertos; ?> de <?php echo $totalQuestoes; ?>
                    </strong>
                    <?php echo $ehProjetoFinal ? 'desafios.' : 'questões.'; ?>
                </p>

                <div class="resultado-progresso">

                    <div class="resultado-progresso-info">
                        <span>Seu desempenho</span>

                        <strong>
                            <?php echo round($nota); ?>%
                        </strong>
                    </div>

                    <div class="barra-resultado">
                        <div
                            class="barra-fill"
                            style="width: <?php echo $nota; ?>%;">
                        </div>
                    </div>

                </div>

            </div>

            <div class="resultado-nota">

                <span>NOTA</span>

                <strong>
                    <?php echo round($nota); ?>%
                </strong>

                <small>
                    <?php echo $acertos; ?>/<?php echo $totalQuestoes; ?>
                </small>

            </div>

        </div>


        <div class="resultado-msg">

            <?php echo $mensagem; ?>

        </div>

        <hr style="margin:30px 0;">

       <div class="revisao-cabecalho">

    <div class="revisao-icone">
        ✓
    </div>

    <div>
        <h2>
            <?php if ($ehProjetoFinal): ?>
                Revisão dos Desafios
            <?php else: ?>
                Revisão da Atividade
            <?php endif; ?>
        </h2>

        <p>
            Confira suas respostas e revise os pontos que precisam de atenção.
        </p>
    </div>

</div>


<div class="lista-revisao">

    <?php foreach ($feedbackQuestoes as $indice => $q): ?>

        <div class="revisao-card <?php echo $q['acertou'] ? 'correta' : 'incorreta'; ?>">

            <div class="revisao-card-topo">

                <div class="revisao-numero">
                    <?php echo $indice + 1; ?>
                </div>

                <div class="revisao-identificacao">

                    <span>
                        <?php if ($ehProjetoFinal): ?>
                            DESAFIO <?php echo $indice + 1; ?>
                        <?php else: ?>
                            QUESTÃO <?php echo $indice + 1; ?>
                        <?php endif; ?>
                    </span>

                </div>

                <div class="revisao-status">

                    <?php if ($q['acertou']): ?>

                        <span class="status-icone">
                            ✓
                        </span>

                        <span>Resposta correta</span>

                    <?php else: ?>

                        <span class="status-icone">
                            ✕
                        </span>

                        <span>Resposta incorreta</span>

                    <?php endif; ?>

                </div>

            </div>


            <div class="revisao-pergunta">

                <span class="revisao-label">
                    PERGUNTA
                </span>

                <p>
                    <?php echo nl2br(
                        htmlspecialchars($q['pergunta'])
                    ); ?>
                </p>

            </div>


            <?php
    // Descobre o texto da alternativa escolhida pelo aluno
    $letraAluno = strtolower($q['resposta_aluno'] ?? '');
    $chaveAluno = 'alternativa_' . $letraAluno;
    $textoRespostaAluno = $q[$chaveAluno] ?? '';

    // Descobre o texto da alternativa correta
    $letraCorreta = strtolower($q['resposta_correta'] ?? '');
    $chaveCorreta = 'alternativa_' . $letraCorreta;
    $textoRespostaCorreta = $q[$chaveCorreta] ?? '';
?>

<div class="revisao-respostas">

    <div class="resposta-aluno">
        <span class="revisao-label">
            SUA RESPOSTA
        </span>

        <div class="resposta-conteudo">
            <span class="resposta-letra">
                <?php echo htmlspecialchars(
                    $q['resposta_aluno']
                ); ?>
            </span>

            <span>
                <?php echo htmlspecialchars(
                    $textoRespostaAluno
                ); ?>
            </span>
        </div>
    </div>

    <?php if (!$q['acertou']): ?>

        <div class="resposta-correta">
            <span class="revisao-label">
                RESPOSTA CORRETA
            </span>

            <div class="resposta-conteudo">
                <span class="resposta-letra">
                    <?php echo htmlspecialchars(
                        $q['resposta_correta']
                    ); ?>
                </span>

                <span>
                    <?php echo htmlspecialchars(
                        $textoRespostaCorreta
                    ); ?>
                </span>
            </div>
        </div>

    <?php endif; ?>

</div>

        </div>

    <?php endforeach; ?>

</div>

        <?php if ($ehProjetoFinal): ?>

            <?php if ($projetoFinalConcluido): ?>

                <div
                    style="
                width:100%;
                max-width:650px;
                margin:20px 0 30px 0;
                padding:30px;
                background:#f3fff5;
                border:1px solid #2ecc71;
                border-radius:15px;
                text-align:center;
            ">

                    <h2 style="color:#2e7d32;">
                        🏆 Teste Final Concluído!
                    </h2>

                    <p>
                        Parabéns! Você concluiu todas as etapas
                        do Sistema Escolar.
                    </p>

                    <p>
                        Você aplicou na prática os principais conceitos
                        estudados durante a trilha EduLogic.
                    </p>

                    <p style="font-weight:600;">
                        Variáveis ✔
                        Entrada e Saída ✔
                        Operadores ✔
                        Condicionais ✔
                        Funções ✔
                    </p>

                    <h3>
                        🎓 Você concluiu o EduLogic!
                    </h3>

                </div>

                <a
                    href="../aluno/ver_modulo.php?id=<?php echo $modulo_id; ?>#atividades"
                    class="button">
                    Ver Teste Concluído →
                </a>

            <?php else: ?>

                <a
                    href="../aluno/ver_modulo.php?id=<?php echo $modulo_id; ?>#atividades"
                    class="button">
                    Continuar Teste →
                </a>

            <?php endif; ?>


        <?php else: ?>
            <br>
            <a
                href="../aluno/ver_modulo.php?id=<?php echo $modulo_id; ?>#atividades"
                class="button">
                Voltar ao Módulo
            </a>

        <?php endif; ?>


    </div>

</body>

</html>