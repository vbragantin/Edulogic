<!-- =====================================================
     MÓDULO 11 — PROJETO FINAL: SISTEMA ESCOLAR
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Seu desafio final"></span>

        <h2>Teste Final — Sistema Escolar</h2>

        <p>
            Você chegou ao último módulo da EduLogic.
        </p>

        <p>
            Durante a trilha, você aprendeu diferentes conceitos
            da lógica de programação e utilizou cada um deles
            separadamente.
        </p>

        <p>
            Agora chegou o momento de juntar esses conhecimentos
            na construção de um algoritmo completo.
        </p>

        <div class="dica">
            <strong>Seu desafio:</strong><br>
            construir um Sistema Escolar capaz de receber o nome
            e duas notas de um aluno, calcular sua média e informar
            se ele foi aprovado ou reprovado.
        </div>

    </div>
</div>


<!-- ETAPA 2 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Objetivo do projeto"></span>

        <h2>O que o Sistema Escolar deverá fazer?</h2>

        <p>
            Imagine que uma escola precisa automatizar
            uma tarefa simples.
        </p>

        <p>O sistema deverá:</p>

        <div class="resumo">
            <ol>
                <li>Receber o nome do aluno.</li>
                <li>Receber duas notas.</li>
                <li>Calcular a média das notas.</li>
                <li>Verificar a situação do aluno.</li>
                <li>Apresentar o resultado.</li>
            </ol>
        </div>

        <div class="dica">
            <strong>Regra da escola:</strong><br>
            Média maior ou igual a <strong>7</strong> → Aprovado.<br>
            Média menor que <strong>7</strong> → Reprovado.
        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Conhecimentos utilizados"></span>

        <h2>Você já possui as ferramentas necessárias</h2>

        <p>
            O Teste Final não apresenta um novo conceito.
            Ele utiliza conhecimentos estudados durante
            os módulos anteriores.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Variáveis</strong>
                <p>Armazenar nome, notas e média.</p>
            </div>

            <div class="mini-card">
                <strong>Entrada e saída</strong>
                <p>Receber dados e apresentar resultados.</p>
            </div>

            <div class="mini-card">
                <strong>Operadores</strong>
                <p>Calcular e comparar valores.</p>
            </div>

            <div class="mini-card">
                <strong>Condicional</strong>
                <p>Decidir entre aprovado e reprovado.</p>
            </div>

            <div class="mini-card">
                <strong>Função</strong>
                <p>Organizar uma tarefa do algoritmo.</p>
            </div>

        </div>

        <div class="dica">
            O objetivo agora é reconhecer como esses conceitos
            podem trabalhar juntos para resolver um problema.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Passo 1 — Preparando os Dados"></span>

        <h2>Passo 1 — Preparando os Dados</h2>

        <p>
            Primeiro precisamos definir as variáveis utilizadas
            pelo Sistema Escolar.
        </p>

        <div class="codigo">
            nome = ""<br>
            nota1 = 0<br>
            nota2 = 0<br>
            media = 0
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>nome</strong>
                <p>Armazena o nome do aluno.</p>
            </div>

            <div class="mini-card">
                <strong>nota1</strong>
                <p>Armazena a primeira nota.</p>
            </div>

            <div class="mini-card">
                <strong>nota2</strong>
                <p>Armazena a segunda nota.</p>
            </div>

            <div class="mini-card">
                <strong>media</strong>
                <p>Armazena o resultado do cálculo.</p>
            </div>

        </div>

        <div class="dica">
            Aqui estamos recuperando o conceito de
            <strong>variáveis e tipos de dados</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Passo 2 — Recebendo as Informações"></span>

        <h2>Passo 2 — Recebendo as Informações</h2>

        <p>
            As variáveis estão preparadas, mas ainda precisamos
            receber os dados do aluno.
        </p>

        <div class="codigo">
            Leia nome<br>
            Leia nota1<br>
            Leia nota2
        </div>

        <p>
            O comando <strong>Leia</strong> representa a entrada
            das informações.
        </p>

        <p>Se o usuário informar:</p>

        <div class="codigo">
            nome = "João"<br>
            nota1 = 8<br>
            nota2 = 6
        </div>

        <p>
            esses valores ficarão disponíveis para as próximas
            partes do algoritmo.
        </p>

        <div class="dica">
            Aqui estamos utilizando
            <strong>entrada de dados + variáveis</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Passo 3 — Calculando a Média"></span>

        <h2>Passo 3 — Calculando a Média</h2>

        <p>
            Depois de receber as notas, precisamos
            processá-las.
        </p>

        <div class="codigo">
            media = (nota1 + nota2) / 2
        </div>

        <p>
            Se:
        </p>

        <div class="codigo">
            nota1 = 8<br>
            nota2 = 6
        </div>

        <p>então:</p>

        <div class="codigo">
            media = (8 + 6) / 2<br>
            media = 14 / 2<br>
            media = 7
        </div>

        <div class="dica">
            Aqui utilizamos <strong>operadores aritméticos</strong>
            para processar os valores armazenados.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Passo 4 — Verificando a Situação"></span>

        <h2>Passo 4 — Verificando a Situação</h2>

        <p>
            Agora precisamos utilizar a média para decidir
            a situação do aluno.
        </p>

        <div class="codigo">
            Se media >= 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Reprovado"<br>
            FimSe
        </div>

        <p>
            A condição utilizada é:
        </p>

        <div class="codigo">
            media >= 7
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Verdadeiro</strong>
                <p>O programa apresenta "Aprovado".</p>
            </div>

            <div class="mini-card">
                <strong>Falso</strong>
                <p>O programa apresenta "Reprovado".</p>
            </div>

        </div>

        <div class="dica">
            Aqui utilizamos um <strong>operador relacional</strong>
            junto com uma <strong>estrutura condicional</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Passo 5 — Organizando o Programa"></span>

        <h2>Passo 5 — Organizando com uma Função</h2>

        <p>
            Para finalizar, vamos utilizar uma função
            para organizar a apresentação do nome do aluno.
        </p>

        <div class="codigo">
            Função MostrarAluno(nome)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            FimFunção
        </div>

        <p>
            A função possui o parâmetro
            <strong>nome</strong>.
        </p>

        <p>
            Depois podemos realizar sua chamada:
        </p>

        <div class="codigo">
            MostrarAluno(nome)
        </div>

        <div class="dica">
            Quando a função for chamada, ela apresentará
            o nome armazenado na variável.
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Montando o algoritmo"></span>

        <h2>Juntando todas as partes</h2>

        <p>
            Agora podemos juntar os cinco passos
            estudados anteriormente.
        </p>

        <div class="codigo">
            nome = ""<br>
            nota1 = 0<br>
            nota2 = 0<br>
            media = 0<br><br>

            Função MostrarAluno(nome)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            FimFunção<br><br>

            Leia nome<br>
            Leia nota1<br>
            Leia nota2<br><br>

            media = (nota1 + nota2) / 2<br><br>

            MostrarAluno(nome)<br><br>

            Se media >= 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Reprovado"<br>
            FimSe
        </div>

        <div class="dica">
            Observe que cada parte desse algoritmo corresponde
            a um conceito que você já estudou.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Executando o projeto"></span>

        <h2>Vamos acompanhar uma execução</h2>

        <p>Imagine que o usuário informe:</p>

        <div class="codigo">
            nome = "João"<br>
            nota1 = 8<br>
            nota2 = 6
        </div>

        <p>Primeiro calculamos a média:</p>

        <div class="codigo">
            media = (8 + 6) / 2<br>
            media = 7
        </div>

        <p>
            Depois a função apresenta o nome:
        </p>

        <div class="codigo">
            João
        </div>

        <p>Em seguida verificamos:</p>

        <div class="codigo">
            media >= 7<br>
            7 >= 7 → Verdadeiro
        </div>

        <p>Portanto, a saída final será:</p>

        <div class="codigo">
            João<br>
            Aprovado
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="As cinco etapas práticas"></span>

        <h2>Agora começa o desafio</h2>

        <p>
            Você já revisou todas as partes necessárias
            para construir o Sistema Escolar.
        </p>

        <p>
            Ao concluir esta introdução, serão liberadas
            cinco etapas práticas.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Etapa 1</strong>
                <p>Preparando os Dados</p>
            </div>

            <div class="mini-card">
                <strong>Etapa 2</strong>
                <p>Recebendo as Informações</p>
            </div>

            <div class="mini-card">
                <strong>Etapa 3</strong>
                <p>Calculando a Média</p>
            </div>

            <div class="mini-card">
                <strong>Etapa 4</strong>
                <p>Verificando a Situação</p>
            </div>

            <div class="mini-card">
                <strong>Etapa 5</strong>
                <p>Organizando o Programa</p>
            </div>

        </div>

        <div class="dica">
            Cada etapa possui desafios relacionados
            a uma parte do algoritmo que você acabou de revisar.
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Como concluir o projeto"></span>

        <h2>Complete uma etapa de cada vez</h2>

        <p>
            O Teste Final foi dividido em partes para que você
            possa construir a solução gradualmente.
        </p>

        <div class="resumo">
            <ol>
                <li>Comece pela Etapa 1.</li>
                <li>Resolva os desafios apresentados.</li>
                <li>Conclua a etapa para liberar a próxima.</li>
                <li>Continue até finalizar as cinco etapas.</li>
            </ol>
        </div>

        <div class="atencao">
            <strong>Importante:</strong><br>
            Não tente apenas memorizar o algoritmo completo.
            Utilize os conceitos aprendidos para entender
            por que cada instrução está presente.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que você construiu"></span>

        <h2>Do primeiro módulo até o Teste Final</h2>

        <p>
            Ao longo da EduLogic, seus algoritmos foram
            ganhando novos recursos.
        </p>

        <div class="resumo">
            <ul>
                <li>
                    Você começou entendendo como organizar
                    uma solução lógica.
                </li>

                <li>
                    Aprendeu a armazenar informações em variáveis.
                </li>

                <li>
                    Passou a realizar cálculos e comparações.
                </li>

                <li>
                    Aprendeu a receber e apresentar dados.
                </li>

                <li>
                    Criou decisões com estruturas condicionais.
                </li>

                <li>
                    Aprendeu a repetir tarefas.
                </li>

                <li>
                    Organizou conjuntos de dados com vetores e matrizes.
                </li>

                <li>
                    Aprendeu a dividir tarefas utilizando funções.
                </li>
            </ul>
        </div>

        <div class="dica">
            O Teste Final representa a aplicação integrada
            dos conceitos necessários para resolver
            um problema completo.
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Teste Final"></span>

        <h2>Você está pronto para o desafio final</h2>

        <p>
            A parte de aprendizagem da trilha chegou ao seu
            último passo.
        </p>

        <p>
            Agora utilize os conhecimentos construídos
            durante os módulos anteriores para concluir
            as cinco etapas do Sistema Escolar.
        </p>

        <div class="dica">
            <strong>Seu objetivo final:</strong><br><br>

            Receber o nome e duas notas → calcular a média →
            verificar a situação → apresentar o resultado.
        </div>

        <p>
            Depois de concluir todas as etapas práticas,
            você terá finalizado a trilha de aprendizagem
            da EduLogic.
        </p>

    </div>
</div>