<!-- =====================================================
     MÓDULO 10 — FUNÇÕES
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Organizando algoritmos"></span>

        <h2>Como organizar melhor nossos algoritmos?</h2>

        <p>
            Durante os módulos anteriores construímos algoritmos
            cada vez maiores.
        </p>

        <p>
            Conforme um programa cresce, algumas tarefas podem
            aparecer várias vezes.
        </p>

        <div class="codigo">
            Escreva "Bem-vindo ao sistema"<br><br>

            ...<br><br>

            Escreva "Bem-vindo ao sistema"
        </div>

        <p>
            Repetir as mesmas instruções em vários lugares pode
            dificultar a organização do algoritmo.
        </p>

        <div class="dica">
            <strong>Uma solução é utilizar funções.</strong><br>
            Elas permitem separar uma tarefa em um bloco
            que pode ser utilizado quando necessário.
        </div>

    </div>
</div>


<!-- ETAPA 2 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que você vai aprender"></span>

        <h2>O que você vai aprender?</h2>

        <div class="objetivos">

            <h3>Ao final desta aula você deverá ser capaz de:</h3>

            <ul>
                <li>Entender o conceito de função.</li>
                <li>Criar uma função simples.</li>
                <li>Realizar a chamada de uma função.</li>
                <li>Utilizar parâmetros e argumentos.</li>
                <li>Compreender funções que retornam valores.</li>
                <li>Reutilizar uma função.</li>
                <li>Organizar algoritmos em partes menores.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que é uma função?"></span>

        <h2>O que é uma função?</h2>

        <p>
            Uma função é um conjunto de instruções criado
            para realizar uma tarefa específica.
        </p>

        <p>
            Depois de definir a função, podemos solicitar
            sua execução sempre que precisarmos daquela tarefa.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Sem função</strong>
                <p>
                    Podemos acabar repetindo as mesmas
                    instruções em diferentes lugares.
                </p>
            </div>

            <div class="mini-card">
                <strong>Com função</strong>
                <p>
                    A tarefa é definida uma vez e pode
                    ser chamada quando necessário.
                </p>
            </div>

        </div>

        <div class="dica">
            Funções ajudam a dividir um problema maior
            em tarefas menores e mais organizadas.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Funções no cotidiano"></span>

        <h2>Pense em uma tarefa conhecida</h2>

        <p>
            Imagine uma cafeteira automática.
        </p>

        <p>
            Ao apertar o botão de preparar café,
            a máquina executa uma sequência de ações.
        </p>

        <div class="codigo">
            Preparar café:<br><br>

            &nbsp;&nbsp;&nbsp;&nbsp;Aquecer água<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Passar pelo café<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Servir
        </div>

        <p>
            Não precisamos informar novamente todas as etapas
            toda vez que queremos preparar um café.
        </p>

        <div class="dica">
            Podemos pensar na função da mesma forma:
            damos um nome para uma tarefa e executamos
            essa tarefa quando necessário.
        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Criando uma função"></span>

        <h2>Criando nossa primeira função</h2>

        <p>
            Em nosso pseudocódigo, podemos definir uma função assim:
        </p>

        <div class="codigo">
            Função Saudacao()<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Bem-vindo!"<br>
            FimFunção
        </div>

        <p>
            Temos três partes importantes:
        </p>

        <div class="resumo">
            <ul>
                <li>
                    <strong>Função:</strong>
                    indica o início da definição.
                </li>

                <li>
                    <strong>Saudacao:</strong>
                    é o nome escolhido para a função.
                </li>

                <li>
                    <strong>FimFunção:</strong>
                    indica o final da função.
                </li>
            </ul>
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Chamando uma função"></span>

        <h2>Criar não significa executar</h2>

        <p>
            Quando definimos uma função, estamos descrevendo
            o que ela deverá fazer.
        </p>

        <p>
            Para executar suas instruções, precisamos
            <strong>chamar a função</strong>.
        </p>

        <div class="codigo">
            Função Saudacao()<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Bem-vindo!"<br>
            FimFunção<br><br>

            Saudacao()
        </div>

        <p>
            Ao encontrar:
        </p>

        <div class="codigo">
            Saudacao()
        </div>

        <p>
            o algoritmo executa as instruções definidas
            dentro da função.
        </p>

        <div class="dica">
            Saída: <strong>Bem-vindo!</strong>
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Reutilizando funções"></span>

        <h2>Uma função pode ser chamada várias vezes</h2>

        <p>
            Depois de criada, uma função pode ser reutilizada.
        </p>

        <div class="codigo">
            Função Saudacao()<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Olá!"<br>
            FimFunção<br><br>

            Saudacao()<br>
            Saudacao()<br>
            Saudacao()
        </div>

        <p>
            A função foi definida apenas uma vez,
            mas foi chamada três vezes.
        </p>

        <div class="dica">
            Saída:<br>
            <strong>Olá!</strong><br>
            <strong>Olá!</strong><br>
            <strong>Olá!</strong>
        </div>

        <p>
            Essa possibilidade de reutilização é uma das
            principais vantagens das funções.
        </p>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Parâmetros"></span>

        <h2>Funções podem receber informações</h2>

        <p>
            Nem sempre queremos que uma função faça exatamente
            a mesma coisa com os mesmos valores.
        </p>

        <p>
            Podemos utilizar <strong>parâmetros</strong> para
            permitir que a função receba informações.
        </p>

        <div class="codigo">
            Função MostrarNome(nome)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            FimFunção
        </div>

        <p>
            Nesse exemplo, <strong>nome</strong> é um parâmetro.
        </p>

        <div class="dica">
            O parâmetro representa uma informação que a função
            espera receber quando for chamada.
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Argumentos"></span>

        <h2>Enviando um valor para a função</h2>

        <p>
            Agora podemos chamar a mesma função utilizando
            valores diferentes.
        </p>

        <div class="codigo">
            Função MostrarNome(nome)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            FimFunção<br><br>

            MostrarNome("Ana")<br>
            MostrarNome("Carlos")
        </div>

        <p>
            Nas chamadas acima, <strong>"Ana"</strong> e
            <strong>"Carlos"</strong> são os valores enviados
            para a função.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Parâmetro</strong>
                <p>
                    nome
                </p>
            </div>

            <div class="mini-card">
                <strong>Argumento</strong>
                <p>
                    "Ana"
                </p>
            </div>

        </div>

        <div class="dica">
            Saída:<br>
            <strong>Ana</strong><br>
            <strong>Carlos</strong>
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Mais de um parâmetro"></span>

        <h2>Uma função pode receber vários valores</h2>

        <p>
            Também podemos criar funções que recebem
            mais de uma informação.
        </p>

        <div class="codigo">
            Função MostrarAluno(nome, nota)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nota<br>
            FimFunção<br><br>

            MostrarAluno("Maria", 8)
        </div>

        <p>
            Nessa chamada:
        </p>

        <div class="resumo">
            <ul>
                <li>
                    <strong>nome</strong> recebe "Maria".
                </li>

                <li>
                    <strong>nota</strong> recebe 8.
                </li>
            </ul>
        </div>

        <div class="dica">
            Os argumentos fornecem os valores utilizados
            pelos parâmetros da função.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Retornando valores"></span>

        <h2>Uma função também pode produzir um resultado</h2>

        <p>
            Algumas funções não apenas executam instruções.
            Elas também podem calcular um valor e
            <strong>retorná-lo</strong>.
        </p>

        <div class="codigo">
            Função CalcularMedia(nota1, nota2)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;media = (nota1 + nota2) / 2<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Retorne media<br>
            FimFunção
        </div>

        <p>
            Agora podemos utilizar o resultado da função:
        </p>

        <div class="codigo">
            resultado = CalcularMedia(8, 6)
        </div>

        <p>
            A função calcula:
        </p>

        <div class="codigo">
            (8 + 6) / 2 = 7
        </div>

        <p>Portanto:</p>

        <div class="codigo">
            resultado = 7
        </div>

        <div class="dica">
            <strong>Retorne</strong> envia um resultado
            da função para o local onde ela foi chamada.
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Função e procedimento"></span>

        <h2>Nem toda função precisa retornar um valor</h2>

        <p>
            Nos exemplos desta plataforma, utilizaremos o termo
            <strong>função</strong> de forma didática para representar
            blocos reutilizáveis de instruções.
        </p>

        <p>
            Alguns desses blocos apenas executam uma ação:
        </p>

        <div class="codigo">
            Função MostrarMensagem()<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Olá!"<br>
            FimFunção
        </div>

        <p>
            Outros produzem um valor:
        </p>

        <div class="codigo">
            Função Dobro(numero)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Retorne numero * 2<br>
            FimFunção
        </div>

        <div class="dica">
            O mais importante neste momento é compreender
            que uma função representa uma tarefa organizada
            que pode ser chamada pelo algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Juntando os conhecimentos"></span>

        <h2>Funções dentro de um algoritmo completo</h2>

        <p>
            Vamos juntar vários conceitos que aprendemos
            durante a plataforma.
        </p>

        <div class="codigo">
            Função MostrarAluno(nome)<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome<br>
            FimFunção<br><br>

            Leia nome<br>
            Leia nota1<br>
            Leia nota2<br><br>

            media = (nota1 + nota2) / 2<br><br>

            Se media >= 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Reprovado"<br>
            FimSe<br><br>

            MostrarAluno(nome)
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Entrada</strong>
                <p>Recebe nome e notas.</p>
            </div>

            <div class="mini-card">
                <strong>Operadores</strong>
                <p>Calculam a média.</p>
            </div>

            <div class="mini-card">
                <strong>Condicional</strong>
                <p>Decide entre aprovado e reprovado.</p>
            </div>

            <div class="mini-card">
                <strong>Função</strong>
                <p>Organiza uma tarefa específica.</p>
            </div>

        </div>

        <div class="dica">
            Os conceitos estudados em módulos diferentes
            podem trabalhar juntos dentro do mesmo algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu o módulo de Funções!</h2>

        <p>
            Agora você conhece os principais conceitos
            apresentados na trilha de lógica de programação
            e já consegue organizar algoritmos em partes menores.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Função:</strong>
                    conjunto de instruções criado para realizar
                    uma tarefa específica.
                </li>

                <li>
                    <strong>Definição:</strong>
                    descreve quais instruções pertencem à função.
                </li>

                <li>
                    <strong>Chamada:</strong>
                    solicita a execução da função.
                </li>

                <li>
                    <strong>Parâmetro:</strong>
                    representa uma informação que a função
                    pode receber.
                </li>

                <li>
                    <strong>Argumento:</strong>
                    é o valor fornecido na chamada da função.
                </li>

                <li>
                    <strong>Retorno:</strong>
                    permite que uma função produza um resultado.
                </li>

                <li>
                    <strong>Reutilização:</strong>
                    uma função pode ser chamada várias vezes.
                </li>

                <li>
                    <strong>Organização:</strong>
                    funções ajudam a dividir algoritmos
                    em tarefas menores.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo: Teste Final.</strong><br>
            No próximo módulo você utilizará os conhecimentos
            construídos durante a trilha para completar
            um algoritmo de sistema escolar.
        </div>

    </div>
</div>