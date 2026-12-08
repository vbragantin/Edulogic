<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Entrar | EduLogic</title>

  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --azul-escuro: #071426;
    --azul-medio: #0d3158;
    --azul: #1478e8;
    --azul-claro: #2997ff;
    --verde: #00e6a8;

    --texto: #172b4d;
    --texto-secundario: #64748b;

    --borda: #dce5ef;
    --fundo: #f4f7fb;
}

/* =====================================================
   PÁGINA
===================================================== */

body {
    min-height: 100vh;
    margin: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 40px 30px;

    font-family: 'Poppins', sans-serif;

    background-color: #06101f;

    background-image:

        /* brilho verde no canto superior esquerdo */
        radial-gradient(
            circle at 12% 15%,
            rgba(0, 230, 168, 0.13) 0%,
            transparent 30%
        ),

        /* brilho azul no canto inferior direito */
        radial-gradient(
            circle at 88% 85%,
            rgba(41, 151, 255, 0.18) 0%,
            transparent 32%
        ),

        /* brilho azul central */
        radial-gradient(
            circle at 55% 45%,
            rgba(20, 120, 232, 0.08) 0%,
            transparent 38%
        ),

        /* linhas verticais */
        linear-gradient(
            rgba(255,255,255,0.025) 1px,
            transparent 1px
        ),

        /* linhas horizontais */
        linear-gradient(
            90deg,
            rgba(255,255,255,0.025) 1px,
            transparent 1px
        ),

        /* fundo principal */
        linear-gradient(
            135deg,
            #050b14 0%,
            #071426 45%,
            #09203b 100%
        );

    background-size:
        auto,
        auto,
        auto,
        55px 55px,
        55px 55px,
        auto;

    background-position: center;

    overflow-x: hidden;
}

/* =====================================================
   CONTAINER PRINCIPAL
===================================================== */

.auth-container {
    position: relative;

    width: min(1240px, 94vw);
    height: 760px;
    max-height: calc(100vh - 60px);

    background: #ffffff;

    border-radius: 26px;
    overflow: hidden;

    box-shadow:
    0 35px 90px rgba(0, 0, 0, 0.42),
    0 0 0 1px rgba(255, 255, 255, 0.05),
    0 0 60px rgba(20, 120, 232, 0.08);

    transition: 0.7s cubic-bezier(.77, 0, .18, 1);
}

/* =====================================================
   PAINEL ESCURO
===================================================== */

.painel-info {
    position: absolute;

    left: 0;
    top: 0;

    width: 50%;
    height: 100%;

    padding: 58px 60px 48px;

    display: flex;
    flex-direction: column;
    justify-content: space-between;

    color: white;

    background:
        linear-gradient(
            145deg,
            #071426 0%,
            #0a2343 52%,
            #0d3763 100%
        );

    z-index: 10;
    overflow: hidden;

    transform: translateX(0);

    transition:
        transform 0.7s cubic-bezier(.77, 0, .18, 1);
}

/* painel vai para a direita no cadastro */

.auth-container.modo-cadastro .painel-info {
    transform: translateX(100%);
}

/* círculos decorativos */

.painel-info::before {
    content: "";

    position: absolute;

    width: 430px;
    height: 430px;

    border-radius: 50%;

    background: rgba(0, 230, 168, 0.065);

    right: -190px;
    top: -170px;
}

.painel-info::after {
    content: "";

    position: absolute;

    width: 330px;
    height: 330px;

    border-radius: 50%;

    background: rgba(41, 151, 255, 0.075);

    left: -170px;
    bottom: -155px;
}

/* =====================================================
   LOGO
===================================================== */

.logo {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;

    gap: 14px;

    font-size: 25px;
    font-weight: 700;
}

.logo-icone {
    width: 44px;
    height: 44px;

    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: var(--verde);
    color: #071426;

    font-weight: 700;
    font-size: 18px;

    box-shadow:
        0 8px 25px rgba(0, 230, 168, 0.15);
}

/* =====================================================
   CONTEÚDO DO PAINEL
===================================================== */

.painel-conteudo {
    position: relative;
    z-index: 2;
}

.painel-tag {
    margin-bottom: 20px;

    color: var(--verde);

    font-size: 13px;
    font-weight: 600;

    letter-spacing: 1.6px;

    text-transform: uppercase;
}

.painel-conteudo h1 {
    max-width: 470px;

    margin-bottom: 24px;

    font-size: 42px;
    line-height: 1.16;

    letter-spacing: -0.7px;
}

.painel-conteudo h1 span {
    color: var(--verde);
}

.painel-descricao {
    max-width: 460px;

    margin-bottom: 38px;

    color: #b8c7d9;

    font-size: 15px;
    line-height: 1.85;
}

/* =====================================================
   BENEFÍCIOS
===================================================== */

.beneficios {
    display: flex;
    flex-direction: column;

    gap: 18px;
}

.beneficio {
    display: flex;
    align-items: center;

    gap: 14px;

    color: #e1eaf4;

    font-size: 14px;
    line-height: 1.5;
}

.beneficio-icone {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: rgba(0, 230, 168, 0.12);

    color: var(--verde);
}

.painel-rodape {
    position: relative;
    z-index: 2;

    color: #8296ad;

    font-size: 12px;
}

/* =====================================================
   BOTÃO VOLTAR AO LOGIN
===================================================== */

.btn-voltar-login {
    display: none;

    width: fit-content;

    margin-top: 28px;
    padding: 11px 20px;

    border: 1px solid rgba(0, 230, 168, 0.38);
    border-radius: 10px;

    background: rgba(0, 230, 168, 0.08);

    color: var(--verde);

    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;

    cursor: pointer;

    transition: 0.25s ease;
}

.btn-voltar-login:hover {
    background: var(--verde);

    color: #071426;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(0, 230, 168, 0.18);
}

.auth-container.modo-cadastro .btn-voltar-login {
    display: inline-flex;

    align-items: center;
    justify-content: center;
}

/* =====================================================
   ÁREA LOGIN
===================================================== */

.area-login {
    position: absolute;

    width: 50%;
    height: 100%;

    right: 0;
    top: 0;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 65px 70px;

    opacity: 1;

    transform: translateX(0);

    transition:
        opacity 0.32s ease,
        transform 0.7s cubic-bezier(.77, 0, .18, 1);
}

.auth-container.modo-cadastro .area-login {
    transform: translateX(-100%);

    opacity: 0;

    pointer-events: none;
}

/* =====================================================
   ÁREA CADASTRO
===================================================== */

.area-cadastro {
    position: absolute;

    width: 50%;
    height: 100%;

    right: 0;
    top: 0;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 42px 70px;

    opacity: 0;

    pointer-events: none;

    transform: translateX(0);

    transition:
        opacity 0.32s ease,
        transform 0.7s cubic-bezier(.77, 0, .18, 1);
}

.auth-container.modo-cadastro .area-cadastro {
    transform: translateX(-100%);

    opacity: 1;

    pointer-events: auto;
}

/* =====================================================
   FORMULÁRIOS
===================================================== */

.form-box {
    width: 100%;
    max-width: 460px;
}

.form-header {
    margin-bottom: 30px;
}

.area-cadastro .form-header {
    margin-bottom: 24px;
}

.form-tag {
    margin-bottom: 9px;

    color: var(--azul);

    font-size: 12px;
    font-weight: 700;

    letter-spacing: 1.2px;

    text-transform: uppercase;
}

.form-header h2 {
    margin-bottom: 10px;

    color: var(--texto);

    font-size: 31px;
    line-height: 1.25;

    letter-spacing: -0.4px;
}

.form-header p {
    color: var(--texto-secundario);

    font-size: 14px;
    line-height: 1.7;
}

/* =====================================================
   CAMPOS
===================================================== */

.campo {
    margin-bottom: 17px;
}

.area-cadastro .campo {
    margin-bottom: 14px;
}

.campo label {
    display: block;

    margin-bottom: 8px;

    color: #334155;

    font-size: 13px;
    font-weight: 500;
}

.campo input,
.campo select {
    width: 100%;
    height: 52px;

    padding: 0 16px;

    border: 1px solid var(--borda);
    border-radius: 11px;

    outline: none;

    background: #f8fafc;

    color: var(--texto);

    font-family: 'Poppins', sans-serif;
    font-size: 14px;

    transition:
        border-color 0.25s ease,
        box-shadow 0.25s ease,
        background 0.25s ease;
}

.campo input:hover,
.campo select:hover {
    border-color: #c6d4e3;
}

.campo input:focus,
.campo select:focus {
    background: #ffffff;

    border-color: var(--azul);

    box-shadow:
        0 0 0 4px rgba(20, 120, 232, 0.10);
}

.campo input::placeholder {
    color: #94a3b8;
}

/* =====================================================
   SENHAS LADO A LADO
===================================================== */

.linha-campos {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 14px;
}

/* =====================================================
   SENHA
===================================================== */

.senha-box {
    position: relative;
}

.senha-box input {
    padding-right: 46px;
}

.mostrar-senha {
    position: absolute;

    right: 15px;
    top: 50%;

    transform: translateY(-50%);

    border: none;
    background: transparent;

    cursor: pointer;

    color: #64748b;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 3px;

    opacity: 0.65;

    transition: opacity 0.2s ease;
}

.mostrar-senha:hover {
    opacity: 1;
}

.mostrar-senha svg {
    width: 18px;
    height: 18px;

    fill: none;

    stroke: currentColor;

    stroke-width: 1.8;

    stroke-linecap: round;
    stroke-linejoin: round;
}

/* =====================================================
   LEMBRAR USUÁRIO
===================================================== */

.lembrar {
    display: flex;
    align-items: center;

    gap: 8px;

    margin: 5px 0 23px;

    color: var(--texto-secundario);

    font-size: 13px;

    cursor: pointer;
}

.lembrar input {
    accent-color: var(--azul);

    width: 15px;
    height: 15px;
}

/* =====================================================
   BOTÃO PRINCIPAL
===================================================== */

.btn-principal {
    width: 100%;
    height: 53px;

    border: none;
    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            #1478e8,
            #2997ff
        );

    color: white;

    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 600;

    cursor: pointer;

    box-shadow:
        0 9px 22px rgba(20, 120, 232, 0.23);

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
}

.btn-principal:hover {
    transform: translateY(-2px);

    box-shadow:
        0 13px 28px rgba(20, 120, 232, 0.30);
}

.btn-principal:active {
    transform: translateY(0);
}

/* =====================================================
   TROCAR LOGIN / CADASTRO
===================================================== */

.trocar-form {
    margin-top: 25px;

    text-align: center;

    color: var(--texto-secundario);

    font-size: 13px;
}

.trocar-form button {
    margin-left: 4px;

    border: none;

    background: transparent;

    color: var(--azul);

    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;

    cursor: pointer;
}

.trocar-form button:hover {
    text-decoration: underline;
}

/* =====================================================
   PÁGINA INICIAL
===================================================== */

.voltar-inicio {
    position: absolute;

    top: 28px;
    right: 32px;

    z-index: 5;

    color: var(--texto-secundario);

    font-size: 13px;

    text-decoration: none;

    transition:
        color 0.2s ease,
        opacity 0.3s ease,
        visibility 0.3s ease;
}

.voltar-inicio:hover {
    color: var(--azul);
}

/* esconde no cadastro */

.auth-container.modo-cadastro .voltar-inicio {
    opacity: 0;

    visibility: hidden;

    pointer-events: none;
}

/* =====================================================
   CÓDIGO DA TURMA
===================================================== */

#codigo-box.oculto {
    display: none;
}

/* =====================================================
   AJUSTES PARA NOTEBOOKS / TELAS MAIS BAIXAS
===================================================== */

@media (max-height: 850px) and (min-width: 851px) {

    body {
        padding: 25px;
    }

    .auth-container {
        height: 700px;
        max-height: calc(100vh - 40px);
    }

    .painel-info {
        padding: 42px 50px 35px;
    }

    .painel-conteudo h1 {
        font-size: 36px;
        margin-bottom: 17px;
    }

    .painel-descricao {
        margin-bottom: 25px;
        line-height: 1.65;
    }

    .beneficios {
        gap: 13px;
    }

    .area-login {
        padding: 45px 60px;
    }

    .area-cadastro {
        padding: 28px 60px;
    }

    .area-cadastro .form-header {
        margin-bottom: 17px;
    }

    .area-cadastro .campo {
        margin-bottom: 10px;
    }

    .area-cadastro .campo input,
    .area-cadastro .campo select {
        height: 47px;
    }

    .area-cadastro .btn-principal {
        height: 49px;
    }
}

/* =====================================================
   TABLET / CELULAR
===================================================== */

@media (max-width: 850px) {

    body {
        display: block;

        padding: 0;

        background: #f4f8fd;
    }

    .auth-container {
        width: 100%;
        height: auto;
        min-height: 100vh;
        max-height: none;

        display: flex;
        flex-direction: column;

        border-radius: 0;

        overflow: visible;
    }

    .painel-info {
        position: relative;

        width: 100%;
        height: auto;
        min-height: 300px;

        padding: 38px 35px;

        transform: none !important;

        order: 1;
    }

    .painel-conteudo {
        margin-top: 35px;
    }

    .painel-conteudo h1 {
        font-size: 31px;

        max-width: 500px;
    }

    .painel-descricao {
        margin-bottom: 0;
    }

    .beneficios,
    .painel-rodape {
        display: none;
    }

    .area-login,
    .area-cadastro {
        position: relative;

        width: 100%;
        height: auto;

        right: auto;
        top: auto;

        padding: 50px 30px;

        transform: none !important;

        order: 2;
    }

    .area-login {
        display: flex;

        opacity: 1;
    }

    .area-cadastro {
        display: none;
    }

    .auth-container.modo-cadastro .area-login {
        display: none;
    }

    .auth-container.modo-cadastro .area-cadastro {
        display: flex;

        opacity: 1;

        pointer-events: auto;
    }

    .auth-container.modo-cadastro .painel-info {
        transform: none;
    }

    .btn-voltar-login {
        margin-top: 24px;
    }

    .voltar-inicio {
        display: none;
    }
}

/* =====================================================
   CELULARES PEQUENOS
===================================================== */

@media (max-width: 500px) {

    .painel-info {
        min-height: 270px;

        padding: 30px 24px;
    }

    .logo {
        font-size: 22px;
    }

    .logo-icone {
        width: 40px;
        height: 40px;
    }

    .painel-conteudo {
        margin-top: 30px;
    }

    .painel-conteudo h1 {
        font-size: 27px;
    }

    .painel-descricao {
        font-size: 14px;
    }

    .area-login,
    .area-cadastro {
        padding: 40px 22px;
    }

    .linha-campos {
        grid-template-columns: 1fr;

        gap: 0;
    }

    .form-header h2 {
        font-size: 27px;
    }

    .form-box {
        max-width: 100%;
    }
}
</style>
</head>


<body>


  <div
    class="auth-container"
    id="authContainer">


    <!-- =====================================================
         PAINEL ESCURO
    ====================================================== -->

    <section class="painel-info">


      <div class="logo">

        <div class="logo-icone">
          { }
        </div>

        EduLogic

      </div>


      <div class="painel-conteudo">

        <div class="painel-tag">
          // Aprenda praticando
        </div>


        <h1>
          Desenvolva sua
          <span>
            lógica de programação.
          </span>
        </h1>


        <p class="painel-descricao">

          Uma plataforma educacional criada para tornar
          o aprendizado de lógica mais simples,
          progressivo e interativo.

        </p>


        <div class="beneficios">


          <div class="beneficio">

            <div class="beneficio-icone">
              ✓
            </div>

            Conteúdo organizado em módulos progressivos

          </div>


          <div class="beneficio">

            <div class="beneficio-icone">
              ✓
            </div>

            Exercícios com correção automática

          </div>


          <div class="beneficio">

            <div class="beneficio-icone">
              ✓
            </div>

            Acompanhamento do seu desempenho

          </div>


        </div>

      </div>


      <div class="painel-rodape">

        <button
          type="button"
          class="btn-voltar-login"
          onclick="abrirLogin()">

          ← Fazer login

        </button>

        <p>
          Plataforma desenvolvida como
          Trabalho de Conclusão de Curso.
        </p>

      </div>


    </section>


    <!-- =====================================================
         VOLTAR
    ====================================================== -->

    <a
      href="../index.html"
      class="voltar-inicio">

      ← Página inicial

    </a>


    <!-- =====================================================
         LOGIN
    ====================================================== -->

    <section class="area-login">


      <div class="form-box">


        <div class="form-header">

          <div class="form-tag">
            Bem-vindo
          </div>

          <h2>
            Entre na sua conta
          </h2>

          <p>
            Continue sua jornada de aprendizagem
            na EduLogic.
          </p>

        </div>


        <form
          action="../process/processa_login.php"
          method="POST">


          <div class="campo">

            <label for="loginEmail">
              E-mail
            </label>

            <input
              type="email"
              id="loginEmail"
              name="email"
              placeholder="seuemail@exemplo.com"
              required>

          </div>


          <div class="campo">

            <label for="loginSenha">
              Senha
            </label>


            <div class="senha-box">

              <input
                type="password"
                id="loginSenha"
                name="senha"
                placeholder="Digite sua senha"
                required>


              <button
                type="button"
                class="mostrar-senha"
                onclick="toggleSenha('loginSenha', this)"
                aria-label="Mostrar senha">

                <svg viewBox="0 0 24 24">

                  <path
                    d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12">
                  </path>

                  <circle
                    cx="12"
                    cy="12"
                    r="3">
                  </circle>

                </svg>

              </button>

            </div>

          </div>


          <label class="lembrar">

            <input
              type="checkbox"
              name="lembrar">

            Lembrar usuário

          </label>


          <button
            type="submit"
            class="btn-principal">

            Entrar

          </button>


        </form>


        <div class="trocar-form">

          Ainda não possui uma conta?

          <button
            type="button"
            onclick="abrirCadastro()">

            Criar conta

          </button>

        </div>


      </div>


    </section>


    <!-- =====================================================
         CADASTRO
    ====================================================== -->

    <section class="area-cadastro">


      <div class="form-box">


        <div class="form-header">

          <div class="form-tag">
            Comece agora
          </div>

          <h2>
            Crie sua conta
          </h2>

          <p>
            Preencha seus dados para começar
            a utilizar a EduLogic.
          </p>

        </div>


        <form
          id="cadastroForm"
          action="../process/processa_cadastro.php"
          method="POST">


          <!-- NOME -->

          <div class="campo">

            <label for="nome">
              Nome completo
            </label>

            <input
              type="text"
              id="nome"
              name="nome"
              placeholder="Digite seu nome"
              required>

          </div>


          <!-- EMAIL -->

          <div class="campo">

            <label for="cadastroEmail">
              E-mail
            </label>

            <input
              type="email"
              id="cadastroEmail"
              name="email"
              placeholder="seuemail@exemplo.com"
              required>

          </div>


          <!-- SENHAS -->

          <div class="linha-campos">


            <div class="campo">

              <label for="cadastroSenha">
                Senha
              </label>


              <div class="senha-box">

                <input
                  type="password"
                  id="cadastroSenha"
                  name="senha"
                  placeholder="Senha"
                  required>


                <button
                  type="button"
                  class="mostrar-senha"
                  onclick="toggleSenha('cadastroSenha', this)"
                  aria-label="Mostrar senha">

                  <svg viewBox="0 0 24 24">

                    <path
                      d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12">
                    </path>

                    <circle
                      cx="12"
                      cy="12"
                      r="3">
                    </circle>

                  </svg>

                </button>

              </div>

            </div>


            <div class="campo">

              <label for="confirmarSenha">
                Confirmar senha
              </label>


              <div class="senha-box">

                <input
                  type="password"
                  id="confirmarSenha"
                  placeholder="Repita a senha"
                  required>


                <button
                  type="button"
                  class="mostrar-senha"
                  onclick="toggleSenha('confirmarSenha', this)"
                  aria-label="Mostrar senha">

                  <svg viewBox="0 0 24 24">

                    <path
                      d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12">
                    </path>

                    <circle
                      cx="12"
                      cy="12"
                      r="3">
                    </circle>

                  </svg>

                </button>

              </div>

            </div>


          </div>


          <!-- TIPO -->

          <div class="campo">

            <label for="tipo">
              Tipo de usuário
            </label>

            <select
              id="tipo"
              name="tipo"
              required>

              <option value="aluno">
                Aluno
              </option>

              <option value="professor">
                Professor
              </option>

            </select>

          </div>


          <!-- CÓDIGO -->

          <div
            class="campo"
            id="codigo-box">

            <label for="codigoTurma">
              Código da turma
            </label>

            <input
              type="text"
              id="codigoTurma"
              name="codigo_turma"
              placeholder="Ex.: A82BFD"
              style="text-transform: uppercase;">

          </div>


          <button
            type="submit"
            class="btn-principal">

            Criar conta

          </button>


        </form>



      </div>


    </section>


  </div>


  <script>
    /* =========================================================
       ELEMENTOS
    ========================================================= */

    const authContainer =
      document.getElementById("authContainer");


    /* =========================================================
       ABRIR CADASTRO
    ========================================================= */

    function abrirCadastro() {

      authContainer.classList.add(
        "modo-cadastro"
      );

      document.title =
        "Cadastro | EduLogic";

    }


    /* =========================================================
       VOLTAR AO LOGIN
    ========================================================= */

    function abrirLogin() {

      authContainer.classList.remove(
        "modo-cadastro"
      );

      document.title =
        "Entrar | EduLogic";

    }


    /* =========================================================
       MOSTRAR / ESCONDER SENHA
    ========================================================= */

    function toggleSenha(id, botao) {

      const input =
        document.getElementById(id);


      if (input.type === "password") {

        input.type = "text";

        botao.setAttribute(
          "aria-label",
          "Ocultar senha"
        );

      } else {

        input.type = "password";

        botao.setAttribute(
          "aria-label",
          "Mostrar senha"
        );

      }

    }


    /* =========================================================
       ALUNO / PROFESSOR
    ========================================================= */

    const tipo =
      document.getElementById("tipo");

    const codigoBox =
      document.getElementById("codigo-box");

    const codigoTurma =
      document.getElementById("codigoTurma");


    function atualizarTipoUsuario() {

      if (tipo.value === "professor") {

        codigoBox.classList.add(
          "oculto"
        );

        codigoTurma.required = false;

        codigoTurma.value = "";

      } else {

        codigoBox.classList.remove(
          "oculto"
        );

        /*
         * Mantive obrigatório para aluno.
         * Se seu sistema aceitar aluno sem turma,
         * troque true por false.
         */

        codigoTurma.required = true;

      }

    }


    tipo.addEventListener(
      "change",
      atualizarTipoUsuario
    );


    atualizarTipoUsuario();


    /* =========================================================
       VALIDAR CONFIRMAÇÃO DE SENHA
    ========================================================= */

    document
      .getElementById("cadastroForm")
      .addEventListener(
        "submit",
        function(event) {

          const senha =
            document
            .getElementById(
              "cadastroSenha"
            )
            .value;


          const confirmar =
            document
            .getElementById(
              "confirmarSenha"
            )
            .value;


          if (senha !== confirmar) {

            event.preventDefault();

            alert(
              "As senhas não coincidem."
            );

            document
              .getElementById(
                "confirmarSenha"
              )
              .focus();

          }

        }
      );
  </script>


</body>

</html>