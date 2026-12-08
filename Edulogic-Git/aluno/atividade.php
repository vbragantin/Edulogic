<?php
session_start();
require "../config/conexao.php";

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'aluno') {
    header("Location: ../auth/login.php");
    exit();
}

$atividade_id = $_GET['atividade_id'] ?? $_GET['id'] ?? null;

if (!$atividade_id) {
    echo "Atividade não encontrada.";
    exit();
}

$atividade_id = intval($atividade_id);

$stmtModuloAtividade = $conn->prepare("
    SELECT 
        a.modulo_id,
        a.titulo AS atividade_titulo,
        m.titulo AS modulo_titulo,
        m.ordem AS modulo_ordem
    FROM atividade a
    INNER JOIN modulo m ON m.id = a.modulo_id
    WHERE a.id = ?
");
$stmtModuloAtividade->bind_param("i", $atividade_id);
$stmtModuloAtividade->execute();

$dadosAtividade = $stmtModuloAtividade
    ->get_result()
    ->fetch_assoc();

$modulo_id = intval(
    $dadosAtividade['modulo_id'] ?? 0
);

$ehProjetoFinal = ($modulo_id === 23);

$tituloAtividade =
    $dadosAtividade['atividade_titulo'] ?? 'Atividade';

$tituloModulo =
    $dadosAtividade['modulo_titulo'] ?? 'Módulo';

$ordemModulo =
    intval($dadosAtividade['modulo_ordem'] ?? 0);

$stmtOrdemAtividade = $conn->prepare("
    SELECT COUNT(*) AS ordem_atividade
    FROM atividade
    WHERE modulo_id = ?
      AND id <= ?
");

$stmtOrdemAtividade->bind_param(
    "ii",
    $modulo_id,
    $atividade_id
);

$stmtOrdemAtividade->execute();

$dadosOrdemAtividade =
    $stmtOrdemAtividade->get_result()->fetch_assoc();

$ordemAtividade =
    intval($dadosOrdemAtividade['ordem_atividade'] ?? 1);

/*
============================================================
VERIFICAR SE O ALUNO JÁ CONCLUIU A ATIVIDADE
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
    $_SESSION['id'],
    $atividade_id
);

$stmt->execute();

$jaConcluiu = $stmt->get_result()->fetch_assoc();

if ($jaConcluiu) {
?>
    <!DOCTYPE html>
    <html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Atividade já concluída</title>
        <link rel="stylesheet" href="../css/style.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            .mensagem {
                max-width: 600px;
                margin: 80px auto;
                background: white;
                padding: 40px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            }
        </style>
    </head>

    <body>

        <div class="mensagem">

            <h2>
                <?php if ($ehProjetoFinal): ?>
                    ✅ Etapa já concluída
                <?php else: ?>
                    ✅ Atividade já concluída
                <?php endif; ?>
            </h2>

            <p>
                <?php if ($ehProjetoFinal): ?>

                    Você já concluiu esta etapa do Teste Final.
                    Não é possível respondê-la novamente.

                <?php else: ?>

                    Você já realizou esta atividade.
                    Não é possível respondê-la novamente.

                <?php endif; ?>
            </p>

            <a
                href="ver_modulo.php?id=<?php echo $modulo_id; ?>"
                class="button">
                Voltar ao módulo
            </a>

        </div>

    </body>

    </html>
<?php
    exit();
}

$stmt = $conn->prepare("
    SELECT *
    FROM exercicio
    WHERE atividade_id = ?
    ORDER BY id ASC
");

$stmt->bind_param("i", $atividade_id);
$stmt->execute();

$exercicios = $stmt->get_result();

if ($exercicios->num_rows == 0) {
    echo "Nenhum exercício encontrado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php
        echo $ehProjetoFinal
            ? 'Teste Final — Sistema Escolar'
            : 'Atividade';
        ?>
    </title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/atividade.css">
    <link rel="stylesheet" href="../css/sidebar.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>
    <style>
        .atividade-container {
            width: min(1320px, calc(100% - 60px));
            max-width: 1320px;
            margin: 0 auto;
            padding: 28px 0 45px;
        }

        .novo-atividade-header {
            width: 100%;
            min-height: 168px;
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(330px, .75fr);
            align-items: stretch;
            gap: 35px;
            padding: 24px 28px;
            margin-bottom: 22px;
            background: #ffffff;
            border: 1px solid #e7edf3;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(15, 39, 71, 0.06);
        }

        .novo-header-principal {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .novo-atividade-icone {
            width: 94px;
            height: 94px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: linear-gradient(145deg, #0876f9, #0757df);
            box-shadow: 0 8px 20px rgba(7, 87, 223, 0.18);
            font-size: 42px;
        }

        .novo-header-texto {
            min-width: 0;
        }

        .novo-modulo-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 7px;
            color: #315e9d;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .novo-separador {
            color: #8ba4c5;
        }

        .novo-nivel {
            padding: 4px 12px;
            color: #0758b8;
            background: #dff4ff;
            border-radius: 999px;
            letter-spacing: 0;
        }

        .novo-header-texto h1 {
            margin: 0;
            color: #092451;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 700;
        }

        .novo-header-texto h2 {
            margin: 5px 0 4px;
            color: #15335f;
            font-size: 19px;
            font-weight: 600;
        }

        .novo-header-texto p {
            margin: 0;
            max-width: 670px;
            color: #63789b;
            font-size: 14px;
            line-height: 1.55;
        }

        .novo-header-motivacao {
            display: flex;
            height: 100%;
            align-items: center;
            gap: 20px;
            padding: 22px 25px;
            border-left: 1px solid #e0e8f2;
            background: linear-gradient(135deg, #ecfbf5, #e3f8f1);
            border-radius: 15px;
        }

        .motivacao-icone {
            width: 58px;
            height: 58px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #08a96d;
            font-size: 44px;
            font-weight: 700;
        }

        .novo-header-motivacao strong {
            display: block;
            margin-bottom: 5px;
            color: #092451;
            font-size: 15px;
            line-height: 1.4;
        }

        .novo-header-motivacao p {
            margin: 0;
            color: #60779b;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 900px) {
            .novo-atividade-header {
                grid-template-columns: 1fr;
            }

            .novo-header-motivacao {
                border-left: 0;
            }
        }

        .novo-progresso {
            width: 100%;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 150px;
            align-items: end;
            gap: 25px;
            padding: 0 8px;
            margin: 22px 0 28px;
        }

        .novo-progresso-esquerda {
            min-width: 0;
        }

        .novo-progresso-esquerda>strong {
            display: block;
            margin-bottom: 10px;
            color: #102a52;
            font-size: 13px;
            font-weight: 600;
        }

        .novo-progresso .barra-container {
            width: 100%;
            height: 10px;
            margin: 0;
            overflow: hidden;
            background: #dfe7f0;
            border-radius: 999px;
        }

        .novo-progresso #barra-progresso {
            height: 100%;
            width: 0;
            border-radius: inherit;
            background: linear-gradient(90deg,
                    #0abf7b,
                    #18d797);
            transition: width .3s ease;
        }

        .novo-progresso-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: flex-end;
            gap: 6px;
            padding-bottom: 1px;
        }

        .novo-progresso-info strong {
            color: #102a52;
            font-size: 13px;
            font-weight: 700;
        }

        .novo-progresso-info span {
            color: #55719b;
            font-size: 13px;
            font-weight: 500;
        }

        @media (max-width: 700px) {
            .novo-progresso {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .novo-progresso-info {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                order: -1;
            }
        }

        /* ========================================
   NOVAS ALTERNATIVAS
======================================== */

        .nova-alternativa {
            position: relative;
            width: 100%;
            min-height: 72px;

            display: grid;
            grid-template-columns: 46px minmax(0, 1fr) 34px;
            align-items: center;
            gap: 15px;

            padding: 12px 18px;

            background: #ffffff;
            border: 1.5px solid #dce6f1;
            border-radius: 13px;

            cursor: pointer;

            transition:
                border-color .2s ease,
                background .2s ease,
                box-shadow .2s ease,
                transform .15s ease;
        }


        /* ESCONDE O RADIO PADRÃO */

        .nova-alternativa input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }


        /* LETRA A / B / C / D */

        .nova-letra-alternativa {
            width: 40px;
            height: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            border: 1.5px solid #d6e1ed;
            border-radius: 11px;

            background: #f4f8fc;

            color: #45658f;

            font-size: 14px;
            font-weight: 700;

            transition:
                background .2s ease,
                border-color .2s ease,
                color .2s ease;
        }


        /* TEXTO */

        .texto-alternativa {
            color: #18345c;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.5;
        }


        /* CHECK DA DIREITA */

        .check-alternativa {
            width: 28px;
            height: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #e8f8f1;
            color: #0aaf73;

            font-size: 14px;
            font-weight: 800;

            opacity: 0;
            transform: scale(.75);

            transition:
                opacity .2s ease,
                transform .2s ease;
        }


        /* HOVER */

        .nova-alternativa:hover {
            border-color: #9fc6f4;
            background: #f9fcff;
            transform: translateY(-1px);

            box-shadow:
                0 5px 15px rgba(23, 70, 120, .06);
        }

        .nova-alternativa:hover .nova-letra-alternativa {
            border-color: #8bbcf2;
        }


        /* ========================================
   ALTERNATIVA SELECIONADA
======================================== */

        .nova-alternativa:has(input[type="radio"]:checked) {
            border-color: #14b879;
            background: #f0fbf6;

            box-shadow:
                0 0 0 3px rgba(20, 184, 121, .08);
        }


        .nova-alternativa:has(input[type="radio"]:checked) .nova-letra-alternativa {
            background: #10b878;
            border-color: #10b878;
            color: #ffffff;
        }


        .nova-alternativa:has(input[type="radio"]:checked) .check-alternativa {
            opacity: 1;
            transform: scale(1);
        }


        /* ACESSIBILIDADE PELO TECLADO */

        .nova-alternativa:has(input[type="radio"]:focus-visible) {
            outline: 3px solid rgba(20, 184, 121, .18);
            outline-offset: 3px;
        }


        /* MOBILE */

        @media (max-width: 700px) {

            .nova-alternativa {
                grid-template-columns: 40px minmax(0, 1fr) 28px;
                gap: 11px;
                min-height: 66px;
                padding: 11px 13px;
            }

            .nova-letra-alternativa {
                width: 36px;
                height: 36px;
            }

            .texto-alternativa {
                font-size: 13px;
            }
        }

        /* CORREÇÃO DE CONFLITO COM O CSS ANTIGO */

        .alternativa.nova-alternativa {
            display: grid !important;
            grid-template-columns: 46px minmax(0, 1fr) 34px !important;
            align-items: center !important;
            gap: 15px !important;

            min-height: 72px;
            padding: 12px 18px !important;

            flex-direction: unset !important;
        }

        .alternativa.nova-alternativa .nova-letra-alternativa {
            grid-column: 1;
            grid-row: 1;
        }

        .alternativa.nova-alternativa .texto-alternativa {
            grid-column: 2;
            grid-row: 1;

            width: auto !important;
            margin: 0 !important;
        }

        .alternativa.nova-alternativa .check-alternativa {
            grid-column: 3;
            grid-row: 1;

            margin: 0 !important;
            justify-self: center;
        }

        .alternativa.nova-alternativa input[type="radio"] {
            position: absolute !important;
            width: 1px !important;
            height: 1px !important;
            opacity: 0 !important;
            margin: 0 !important;
        }

        /* ========================================
   NOVO CABEÇALHO DA QUESTÃO
======================================== */

        .novo-questao-cabecalho {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;

            padding-bottom: 22px;
            margin-bottom: 24px;

            border-bottom: 1px solid #e8eef5;
        }

        .novo-questao-identificacao {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .novo-questao-textos {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .novo-questao-label {
            color: #0d2c59;
            font-size: 16px;
            font-weight: 700;
        }

        .novo-questao-orientacao {
            color: #7185a4;
            font-size: 12px;
            font-weight: 400;
        }


        /* NÚMERO */

        .novo-questao-cabecalho .numero-questao {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 13px;

            background: linear-gradient(145deg,
                    #1e96ef,
                    #0872db);

            color: #ffffff;

            font-size: 17px;
            font-weight: 700;

            box-shadow:
                0 6px 15px rgba(8, 114, 219, .18);
        }


        /* TIPO DE QUESTÃO */

        .novo-tipo-questao {
            display: flex;
            align-items: center;
            gap: 7px;

            padding: 8px 13px;

            border-radius: 999px;

            background: #edf6ff;
            color: #176dc3;

            font-size: 12px;
            font-weight: 600;
        }

        .tipo-icone {
            width: 19px;
            height: 19px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #dbeeff;
            color: #0876df;

            font-size: 10px;
            font-weight: 800;
        }


        /* ========================================
   ENUNCIADO
======================================== */

        .novo-enunciado {
            margin-bottom: 22px;
        }

        .enunciado-label {
            display: block;

            margin-bottom: 7px;

            color: #6c83a4;

            font-size: 11px;
            font-weight: 700;

            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .novo-enunciado .pergunta {
            margin: 0;

            color: #102a52;

            font-size: 17px;
            font-weight: 600;
            line-height: 1.55;
        }


        /* MOBILE */

        @media (max-width: 700px) {

            .novo-questao-cabecalho {
                align-items: flex-start;
            }

            .novo-tipo-questao {
                display: none;
            }

            .novo-enunciado .pergunta {
                font-size: 15px;
            }
        }

        /* ========================================
   NOVA NAVEGAÇÃO
======================================== */

        .nova-navegacao {
            width: 100%;

            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 20px;

            padding: 22px 4px 8px;
        }

        .btn-navegacao {
            min-height: 48px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            padding: 0 20px;

            border: none;
            border-radius: 11px;

            font-family: "Poppins", sans-serif;
            font-size: 13px;
            font-weight: 600;

            cursor: pointer;

            transition:
                transform .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }


        /* ANTERIOR */

        .btn-anterior {
            justify-self: start;

            color: #31577f;
            background: #edf3f8;
        }

        .btn-anterior:hover {
            background: #e2ebf3;
            transform: translateY(-1px);
        }


        /* PRÓXIMA */

        .btn-proxima {
            justify-self: end;

            color: #ffffff;

            background: linear-gradient(135deg,
                    #0878f5,
                    #0757df);

            box-shadow:
                0 6px 16px rgba(7, 87, 223, .17);
        }

        .btn-proxima:hover {
            transform: translateY(-1px);

            box-shadow:
                0 8px 20px rgba(7, 87, 223, .23);
        }


        /* CONTADOR CENTRAL */

        .navegacao-status {
            color: #7589a7;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
        }


        /* BOTÃO FINALIZAR */

        .btn-proxima.finalizar {
            background: linear-gradient(135deg,
                    #0bb976,
                    #08a568);

            box-shadow:
                0 6px 16px rgba(11, 185, 118, .18);
        }

        .btn-proxima.finalizar:hover {
            box-shadow:
                0 8px 20px rgba(11, 185, 118, .25);
        }


        @media (max-width: 700px) {

            .nova-navegacao {
                grid-template-columns: 1fr 1fr;
            }

            .navegacao-status {
                grid-column: 1 / -1;
                grid-row: 1;
            }

            .btn-anterior {
                grid-column: 1;
                grid-row: 2;
            }

            .btn-proxima {
                grid-column: 2;
                grid-row: 2;
            }
        }

        /* ========================================
   AVISO DE RESPOSTA OBRIGATÓRIA
======================================== */

        .aviso-resposta-obrigatoria {
            display: flex;
            align-items: center;
            gap: 12px;

            margin: -5px 0 18px;
            padding: 13px 16px;

            border: 1px solid #f2d38b;
            border-radius: 11px;

            background: #fff9e9;
            color: #76520b;
        }

        .aviso-icone {
            width: 28px;
            height: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 50%;

            background: #f4b72e;
            color: #ffffff;

            font-size: 14px;
            font-weight: 800;
        }

        .aviso-resposta-obrigatoria div {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .aviso-resposta-obrigatoria strong {
            font-size: 12px;
            font-weight: 700;
        }

        .aviso-resposta-obrigatoria div span {
            font-size: 11px;
            color: #96732a;
        }

        /* ========================================
   ACABAMENTO FINAL DA ATIVIDADE
======================================== */

        .novo-enunciado .pergunta {
            margin: 0 !important;
            padding: 0 !important;
        }

        .novo-enunciado {
            margin-bottom: 20px;
        }

        .enunciado-label {
            margin-bottom: 12px;
        }

        /* Garante alinhamento entre pergunta e alternativas */
        .questao .pergunta {
            margin-left: 0 !important;
            padding-left: 0 !important;
        }

        /* =========================================
   TOPBAR EDULOGIC
========================================= */

        .topbar-edulogic {
            width: 100%;
            height: 84px;
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid #e3ebf3;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 50;
        }

        .topbar-conteudo {
            width: min(1450px, calc(100% - 80px));
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #071d45;
        }

        .topbar-logo strong {
            font-size: 25px;
            font-weight: 700;
        }

        .topbar-logo-icone {
            width: 45px;
            height: 45px;
            border-radius: 11px;
            background: linear-gradient(135deg,
                    #12d8d0,
                    #31efb4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #05294b;
            font-size: 20px;
            font-weight: 800;
            box-shadow: 0 7px 18px rgba(18, 216, 208, 0.20);
        }

        .topbar-usuario {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #071d45;
        }

        .topbar-notificacao {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-size: 20px;
        }

        .topbar-notificacao>span {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #16c784;
            border: 2px solid #fff;
        }

        .topbar-divisor {
            width: 1px;
            height: 32px;
            background: #e1e8ef;
            margin: 0 5px;
        }

        .topbar-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #071d45;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 600;
        }

        .topbar-dados {
            display: flex;
            flex-direction: column;
            line-height: 1.25;
        }

        .topbar-dados strong {
            font-size: 15px;
            font-weight: 600;
        }

        .topbar-dados span {
            margin-top: 3px;
            color: #65789a;
            font-size: 12px;
        }

        .topbar-seta {
            margin-left: 3px;
            font-size: 18px;
            color: #071d45;
        }


        /* RESPONSIVO */

        @media (max-width: 700px) {

            .topbar-edulogic {
                height: 70px;
            }

            .topbar-conteudo {
                width: calc(100% - 30px);
            }

            .topbar-logo strong {
                font-size: 20px;
            }

            .topbar-logo-icone {
                width: 40px;
                height: 40px;
            }

            .topbar-dados,
            .topbar-divisor {
                display: none;
            }
        }

        /* =========================================
   CABEÇALHO COMPACTO DA QUESTÃO
========================================= */

        .novo-cabecalho-questao {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin: 0 0 22px;
            padding: 0;

            border-bottom: none;
        }

        .identificacao-questao {
            display: inline-flex;
            align-items: center;

            border: 1px solid #d8e4f0;
            border-radius: 12px;

            background: #f7faff;
            overflow: hidden;
        }

        .identificacao-questao .numero-questao {
            width: 48px;
            height: 48px;

            border-radius: 11px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: linear-gradient(135deg,
                    #1595ed,
                    #0878df);

            color: #ffffff;

            font-size: 16px;
            font-weight: 700;

            box-shadow: none;
        }

        .identificacao-questao strong {
            padding: 0 17px;

            color: #0a2149;

            font-size: 14px;
            font-weight: 600;
        }

        .novo-cabecalho-questao .tipo-questao {
            padding: 9px 16px;

            border-radius: 10px;

            background: #eef6ff;
            color: #1767c5;

            font-size: 12px;
            font-weight: 500;
        }

        /* Enunciado */

        .questao>.pergunta {
            margin: 0 0 18px !important;
            padding: 0 !important;

            color: #081f46;

            font-size: 19px;
            font-weight: 600;
            line-height: 1.45;

            text-align: left;
        }

        /* =========================================
   CABEÇALHO COMPACTO DA QUESTÃO
========================================= */

        .novo-cabecalho-questao {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin: 0 0 22px;
            padding: 0;

            border-bottom: none;
        }

        .identificacao-questao {
            display: inline-flex;
            align-items: center;

            border: 1px solid #d8e4f0;
            border-radius: 12px;

            background: #f7faff;
            overflow: hidden;
        }

        .identificacao-questao .numero-questao {
            width: 48px;
            height: 48px;

            border-radius: 11px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: linear-gradient(135deg,
                    #1595ed,
                    #0878df);

            color: #ffffff;

            font-size: 16px;
            font-weight: 700;

            box-shadow: none;
        }

        .identificacao-questao strong {
            padding: 0 17px;

            color: #0a2149;

            font-size: 14px;
            font-weight: 600;
        }

        .novo-cabecalho-questao .tipo-questao {
            padding: 9px 16px;

            border-radius: 10px;

            background: #eef6ff;
            color: #1767c5;

            font-size: 12px;
            font-weight: 500;
        }

        /* Enunciado */

        .questao>.pergunta {
            margin: 0 0 18px !important;
            padding: 0 !important;

            color: #081f46;

            font-size: 19px;
            font-weight: 600;
            line-height: 1.45;

            text-align: left;
        }
    </style>


</head>

<body>

    <header class="topbar-edulogic">

        <div class="topbar-conteudo">

            <div class="topbar-logo">
                <div class="topbar-logo-icone">
                    { }
                </div>

                <strong>EduLogic</strong>
            </div>

            <div class="topbar-usuario">

                <div class="topbar-notificacao">
                    ♟
                    <span></span>
                </div>

                <div class="topbar-divisor"></div>

                <div class="topbar-avatar">
                    A
                </div>

                <div class="topbar-dados">
                    <strong>Aluno</strong>
                    <span>Estudante</span>
                </div>

                <div class="topbar-seta">
                    ⌄
                </div>

            </div>

        </div>

    </header>

    <div class="atividade-container">

        <header class="novo-atividade-header">

            <div class="novo-header-principal">

                <div class="novo-atividade-icone">
                    📝
                </div>

                <div class="novo-header-texto">

                    <div class="novo-modulo-info">

                        <span>
                            MÓDULO <?php echo str_pad($ordemModulo, 2, '0', STR_PAD_LEFT); ?>
                        </span>

                        <span class="novo-separador">•</span>

                        <span class="novo-nivel">
                            <?php echo $ehProjetoFinal ? 'TESTE FINAL' : 'BÁSICO'; ?>
                        </span>

                    </div>

                    <h1>
                        <?php if ($ehProjetoFinal): ?>

                            Etapa <?php echo $ordemAtividade; ?>

                        <?php else: ?>

                            Atividade <?php echo $ordemAtividade; ?>

                        <?php endif; ?>
                    </h1>

                    <h2>
                        <?php echo htmlspecialchars($tituloAtividade); ?>
                    </h2>

                    <p>
                        <?php if ($ehProjetoFinal): ?>

                            Resolva os desafios desta etapa e avance
                            na construção do Sistema Escolar.

                        <?php else: ?>

                            Responda às questões e teste seus conhecimentos
                            sobre os conteúdos deste módulo.

                        <?php endif; ?>
                    </p>

                </div>

            </div>


            <div class="novo-header-motivacao">

                <div class="motivacao-icone">
                    ◎
                </div>

                <div>
                    <strong>
                        <?php if ($ehProjetoFinal): ?>
                            Cada desafio aproxima você da conclusão do teste!
                        <?php else: ?>
                            Cada questão é um passo a mais na sua evolução!
                        <?php endif; ?>
                    </strong>

                    <p>
                        Revise com atenção e escolha
                        a melhor alternativa.
                    </p>
                </div>

            </div>

        </header>


        <div class="novo-progresso">

            <div class="novo-progresso-esquerda">

                <strong>
                    Seu progresso nesta atividade
                </strong>

                <div class="barra-container">
                    <div id="barra-progresso"></div>
                </div>

            </div>

            <div class="novo-progresso-info">

                <strong id="contadorTopo">
                    1 de 1 questões
                </strong>

                <span id="porcentagemProgresso">
                    0% concluído
                </span>

            </div>

        </div>


        <form
            action="../process/finalizar_atividade.php"
            method="POST">

            <input
                type="hidden"
                name="atividade_id"
                value="<?php echo $atividade_id; ?>">


            <?php

            $index = 0;

            while ($e = $exercicios->fetch_assoc()):

                $tipo = $e['tipo'];

            ?>

                <div class="questao">

                    <div class="questao-cabecalho novo-cabecalho-questao">

                        <div class="identificacao-questao">

                            <div class="numero-questao">
                                <?php echo $index + 1; ?>
                            </div>

                            <strong>
                                <?php if ($ehProjetoFinal): ?>

                                    Desafio <?php echo $index + 1; ?>
                                    de <?php echo $exercicios->num_rows; ?>

                                <?php else: ?>

                                    Questão <?php echo $index + 1; ?>
                                    de <?php echo $exercicios->num_rows; ?>

                                <?php endif; ?>
                            </strong>

                        </div>

                        <span class="tipo-questao">
                            Escolha uma alternativa
                        </span>

                    </div>

                    <p class="pergunta">
                        <?php echo htmlspecialchars($e['pergunta']); ?>
                    </p>



                    <?php if ($tipo === 'multipla_escolha'): ?>


                        <label class="alternativa nova-alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="A">

                            <span class="nova-letra-alternativa">
                                A
                            </span>

                            <span class="texto-alternativa">
                                <?php echo htmlspecialchars($e['alternativa_a']); ?>
                            </span>

                            <span class="check-alternativa">
                                ✓
                            </span>

                        </label>


                        <label class="alternativa nova-alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="B">

                            <span class="nova-letra-alternativa">
                                B
                            </span>

                            <span class="texto-alternativa">
                                <?php echo htmlspecialchars($e['alternativa_b']); ?>
                            </span>

                            <span class="check-alternativa">
                                ✓
                            </span>

                        </label>


                        <label class="alternativa nova-alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="C">

                            <span class="nova-letra-alternativa">
                                C
                            </span>

                            <span class="texto-alternativa">
                                <?php echo htmlspecialchars($e['alternativa_c']); ?>
                            </span>

                            <span class="check-alternativa">
                                ✓
                            </span>

                        </label>


                        <label class="alternativa nova-alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="D">

                            <span class="nova-letra-alternativa">
                                D
                            </span>

                            <span class="texto-alternativa">
                                <?php echo htmlspecialchars($e['alternativa_d']); ?>
                            </span>

                            <span class="check-alternativa">
                                ✓
                            </span>

                        </label>


                    <?php elseif ($tipo === 'verdadeiro_falso'): ?>


                        <label class="alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="V">

                            Verdadeiro

                        </label>


                        <label class="alternativa">

                            <input
                                type="radio"
                                name="resposta[<?php echo $e['id']; ?>]"
                                value="F">

                            Falso

                        </label>


                    <?php elseif ($tipo === 'resposta_curta'): ?>


                        <input
                            type="text"
                            class="resposta-texto"
                            name="resposta[<?php echo $e['id']; ?>]"
                            placeholder="Digite sua resposta...">


                    <?php elseif ($tipo === 'saida_codigo'): ?>


                        <textarea
                            class="codigo-resposta"
                            name="resposta[<?php echo $e['id']; ?>]"
                            placeholder="Digite a saída esperada..."></textarea>


                    <?php elseif ($tipo === 'complete_codigo'): ?>


                        <textarea
                            class="codigo-resposta"
                            name="resposta[<?php echo $e['id']; ?>]"
                            placeholder="Complete o código..."></textarea>


                    <?php elseif ($tipo === 'ordene'): ?>


                        <input
                            type="text"
                            class="resposta-texto"
                            name="resposta[<?php echo $e['id']; ?>]"
                            placeholder="Digite a ordem. Exemplo: 2,1,4,3">


                    <?php else: ?>

                        <p>
                            Tipo de exercício não reconhecido.
                        </p>

                    <?php endif; ?>


                </div>

            <?php

                $index++;

            endwhile;

            ?>


            <div class="nova-navegacao">

                <button
                    type="button"
                    id="btnAnterior"
                    class="btn-navegacao btn-anterior"
                    onclick="anterior()">

                    <span>←</span>

                    <span id="textoAnterior">
                        Questão anterior
                    </span>

                </button>


                <div class="navegacao-status">

                    <span id="statusNavegacao">
                        Questão 1 de <?php echo $exercicios->num_rows; ?>
                    </span>

                </div>


                <button
                    type="button"
                    id="btnProxima"
                    class="btn-navegacao btn-proxima"
                    onclick="acaoProxima()">

                    <span id="textoProxima">
                        Próxima questão
                    </span>

                    <span id="iconeProxima">→</span>

                </button>

            </div>




        </form>

    </div>


    <script>
        const ehProjetoFinalJS =
            <?php echo $ehProjetoFinal ? 'true' : 'false'; ?>;

        let atual = 0;

        const questoes =
            document.querySelectorAll('.questao');

        const total =
            questoes.length;


        /* =====================================
           INICIALIZAÇÃO
        ===================================== */

        function init() {

            if (total === 0) {
                return;
            }

            mostrarQuestao();
        }


        /* =====================================
           MOSTRAR QUESTÃO
        ===================================== */

        function mostrarQuestao() {

            questoes.forEach((questao, index) => {

                questao.classList.toggle(
                    'ativa',
                    index === atual
                );

            });

            atualizarUI();

            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        }


        /* =====================================
           PRÓXIMA
        ===================================== */

        function proxima() {

            if (atual < total - 1) {

                atual++;

                mostrarQuestao();

            }

        }


        /* =====================================
           ANTERIOR
        ===================================== */

        function anterior() {

            if (atual > 0) {

                atual--;

                mostrarQuestao();

            }

        }


        /* =====================================
           AÇÃO DO BOTÃO DA DIREITA
        ===================================== */

        function acaoProxima() {

    /* Ainda existem questões pela frente */
    if (atual < total - 1) {
        proxima();
        return;
    }

    /* Estamos na última questão */
    const formulario = document.querySelector("form");

    if (!formulario) {
        return;
    }

    /* Procura a primeira questão sem resposta */
    const primeiraNaoRespondida =
        encontrarQuestaoSemResposta();

    /* Existe questão sem resposta */
    if (primeiraNaoRespondida !== -1) {

        atual = primeiraNaoRespondida;

        mostrarQuestao();

        mostrarAvisoResposta();

        return;
    }

    /* Tudo respondido */
    limparRespostas();

    formulario.submit();
}


        /* =====================================
           ATUALIZA TODA A INTERFACE
        ===================================== */

        function atualizarUI() {

            const atualNumero = atual + 1;

            const progresso =
                (atualNumero / total) * 100;


            /* ---------- TOPO ---------- */

            const contadorTopo =
                document.getElementById(
                    'contadorTopo'
                );

            if (contadorTopo) {

                contadorTopo.innerText =
                    atualNumero +
                    " de " +
                    total +
                    (
                        ehProjetoFinalJS ?
                        " desafios" :
                        " questões"
                    );

            }


            const porcentagem =
                document.getElementById(
                    'porcentagemProgresso'
                );

            if (porcentagem) {

                porcentagem.innerText =
                    Math.round(progresso) +
                    "% concluído";

            }


            const barra =
                document.getElementById(
                    'barra-progresso'
                );

            if (barra) {

                barra.style.width =
                    progresso + "%";

            }


            /* ---------- NAVEGAÇÃO ---------- */

            const btnAnterior =
                document.getElementById(
                    "btnAnterior"
                );

            const btnProxima =
                document.getElementById(
                    "btnProxima"
                );

            const textoAnterior =
                document.getElementById(
                    "textoAnterior"
                );

            const textoProxima =
                document.getElementById(
                    "textoProxima"
                );

            const iconeProxima =
                document.getElementById(
                    "iconeProxima"
                );

            const statusNavegacao =
                document.getElementById(
                    "statusNavegacao"
                );


            /* ---------- TEXTO CENTRAL ---------- */

            if (statusNavegacao) {

                statusNavegacao.innerText =
                    (
                        ehProjetoFinalJS ?
                        "Desafio " :
                        "Questão "
                    ) +
                    atualNumero +
                    " de " +
                    total;

            }


            /* ---------- BOTÃO ANTERIOR ---------- */

            if (textoAnterior) {

                textoAnterior.innerText =
                    ehProjetoFinalJS ?
                    "Desafio anterior" :
                    "Questão anterior";

            }


            if (btnAnterior) {

                btnAnterior.style.visibility =
                    atual === 0 ?
                    "hidden" :
                    "visible";

            }


            /* ---------- BOTÃO PRÓXIMA ---------- */

            const ultimaQuestao =
                atual === total - 1;


            if (ultimaQuestao) {

                if (textoProxima) {

                    textoProxima.innerText =
                        ehProjetoFinalJS ?
                        "Concluir etapa" :
                        "Finalizar atividade";

                }

                if (iconeProxima) {

                    iconeProxima.innerText =
                        "✓";

                }

                if (btnProxima) {

                    btnProxima.classList.add(
                        "finalizar"
                    );

                }

            } else {

                if (textoProxima) {

                    textoProxima.innerText =
                        ehProjetoFinalJS ?
                        "Próximo desafio" :
                        "Próxima questão";

                }

                if (iconeProxima) {

                    iconeProxima.innerText =
                        "→";

                }

                if (btnProxima) {

                    btnProxima.classList.remove(
                        "finalizar"
                    );

                }

            }

        }

        function encontrarQuestaoSemResposta() {

            for (let i = 0; i < questoes.length; i++) {

                const resposta =
                    questoes[i].querySelector(
                        'input[type="radio"]:checked'
                    );

                if (!resposta) {
                    return i;
                }
            }

            return -1;
        }


        function mostrarAvisoResposta() {

            const questaoAtual = questoes[atual];

            if (!questaoAtual) {
                return;
            }

            const avisoAntigo =
                questaoAtual.querySelector(
                    '.aviso-resposta-obrigatoria'
                );

            if (avisoAntigo) {
                avisoAntigo.remove();
            }


            const aviso =
                document.createElement('div');

            aviso.className =
                'aviso-resposta-obrigatoria';

            aviso.innerHTML = `
        <span class="aviso-icone">!</span>

        <div>
            <strong>
                Responda esta ${
                    ehProjetoFinalJS
                        ? 'questão do desafio'
                        : 'questão'
                } antes de finalizar.
            </strong>

            <span>
                Escolha uma das alternativas para continuar.
            </span>
        </div>
    `;


            const pergunta =
    questaoAtual.querySelector('.pergunta');

if (pergunta) {

    pergunta.insertAdjacentElement(
        'beforebegin',
        aviso
    );

}


            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        /* =====================================
           LIMPAR RESPOSTAS SALVAS
        ===================================== */

        function limparRespostas() {

            localStorage.removeItem(
                'atividade_respostas'
            );

        }


        init();
    </script>

</body>

</html>