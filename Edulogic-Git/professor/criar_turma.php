<?php

session_start();

if (!isset($_SESSION['id']) || $_SESSION['tipo'] != "professor") {
    header("Location: ../auth/login.php");
    exit();
}

require "../config/conexao.php";

$professor_id = $_SESSION['id'];


// =========================================
// DADOS DO PROFESSOR
// =========================================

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

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Criar Nova Turma | EduLogic</title>

    <link
        rel="stylesheet"
        href="../css/style.css">

    <link
        rel="stylesheet"
        href="../css/criar-turma.css">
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

    <main class="main-criar-turma">


        <!-- =================================
             CABEÇALHO
        ================================== -->

        <header class="topbar-criar-turma">

            <div class="titulo-pagina">

                <div class="titulo-icone">

                    <i class="fa-solid fa-users"></i>

                </div>


                <div>

                    <h1>Criar Nova Turma</h1>

                    <p>
                        Cadastre uma nova turma para organizar seus alunos.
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
             VOLTAR
        ================================== -->

        <div class="area-voltar">

            <a
                href="turmas.php"
                class="btn-voltar">

                <i class="fa-solid fa-arrow-left"></i>

                Voltar para Minhas Turmas

            </a>

        </div>



        <!-- =================================
             CONTEÚDO
        ================================== -->

        <section class="conteudo-criar-turma">


            <!-- =================================
                 FORMULÁRIO
            ================================== -->

            <div class="card-formulario">

                <div class="cabecalho-formulario">

                    <div class="icone-formulario">

                        <i class="fa-solid fa-users"></i>

                    </div>


                    <div>

                        <h2>
                            Informações da Turma
                        </h2>

                        <p>
                            Defina um nome para identificar sua nova turma.
                        </p>

                    </div>

                </div>



                <form
                    action="../process/processa_turma.php"
                    method="POST"
                    class="form-turma">


                    <div class="campo-formulario">

                        <label for="nome">

                            Nome da turma

                            <span>*</span>

                        </label>


                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Ex.: Turma A, 1º Ano - Manhã, etc."
                            maxlength="100"
                            autocomplete="off"
                            required>

                    </div>



                    <!-- AVISO -->

                    <div class="aviso-codigo">

                        <div class="aviso-icone">

                            <i class="fa-solid fa-info"></i>

                        </div>


                        <div>

                            <strong>
                                O código de acesso será gerado automaticamente
                            </strong>

                            <p>
                                Após a criação da turma, a plataforma irá gerar
                                um código único de acesso, que você poderá copiar
                                e compartilhar com seus alunos.
                            </p>

                        </div>

                    </div>



                    <!-- BOTÕES -->

                    <div class="acoes-formulario">

                        <a
                            href="turmas.php"
                            class="btn-cancelar">

                            Cancelar

                        </a>


                        <button
                            type="submit"
                            class="btn-criar">

                            <i class="fa-solid fa-plus"></i>

                            Criar Turma

                        </button>

                    </div>

                </form>

            </div>



            <!-- =================================
                 COMO FUNCIONA
            ================================== -->

            <aside class="card-como-funciona">


                <div class="cabecalho-como">

                    <div class="icone-como">

                        <i class="fa-regular fa-lightbulb"></i>

                    </div>


                    <div>

                        <h2>
                            Como funciona?
                        </h2>

                        <p>
                            É muito simples criar uma nova turma!
                        </p>

                    </div>

                </div>



                <div class="passos">


                    <!-- PASSO 1 -->

                    <div class="passo">

                        <div class="passo-linha">

                            <div class="passo-numero">
                                1
                            </div>

                            <div class="linha-vertical"></div>

                        </div>


                        <div class="passo-conteudo">

                            <h3>
                                Crie a turma
                            </h3>

                            <p>
                                Digite um nome para sua turma
                                e clique em "Criar Turma".
                            </p>

                        </div>

                    </div>



                    <!-- PASSO 2 -->

                    <div class="passo">

                        <div class="passo-linha">

                            <div class="passo-numero claro">
                                2
                            </div>

                            <div class="linha-vertical"></div>

                        </div>


                        <div class="passo-conteudo">

                            <h3>
                                Receba o código
                            </h3>

                            <p>
                                A plataforma irá gerar um código
                                único de acesso automaticamente.
                            </p>

                        </div>

                    </div>



                    <!-- PASSO 3 -->

                    <div class="passo">

                        <div class="passo-linha">

                            <div class="passo-numero claro">
                                3
                            </div>

                            <div class="linha-vertical"></div>

                        </div>


                        <div class="passo-conteudo">

                            <h3>
                                Compartilhe com os alunos
                            </h3>

                            <p>
                                Envie o código para seus alunos
                                para que eles possam entrar na turma.
                            </p>

                        </div>

                    </div>



                    <!-- PASSO 4 -->

                    <div class="passo ultimo">

                        <div class="passo-linha">

                            <div class="passo-numero claro">
                                4
                            </div>

                        </div>


                        <div class="passo-conteudo">

                            <h3>
                                Acompanhe o progresso
                            </h3>

                            <p>
                                Depois que os alunos entrarem,
                                você poderá acompanhar o desempenho
                                deles pela plataforma.
                            </p>

                        </div>

                    </div>

                </div>



                <div class="mensagem-final">

                    <i class="fa-solid fa-users"></i>

                    <div>

                        <span>
                            Mais organização para suas aulas.
                        </span>

                        <strong>
                            Mais aprendizado para seus alunos.
                        </strong>

                    </div>

                </div>

            </aside>


        </section>

    </main>

</div>

</body>

</html>