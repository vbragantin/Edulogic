<!-- =====================================================
     MÓDULO 3 — VARIÁVEIS E TIPOS DE DADOS
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Armazenando informações"></span>

        <h2>Como um programa guarda informações?</h2>

        <p>
            Até aqui você aprendeu a organizar soluções utilizando
            algoritmos e sequências de instruções.
        </p>

        <p>
            Agora surge uma nova necessidade: durante a execução
            de um algoritmo, muitas vezes precisamos guardar informações
            para utilizá-las posteriormente.
        </p>

        <div class="dica">
            <strong>Exemplo:</strong><br>
            Em um sistema escolar podemos precisar guardar o nome,
            a idade e a nota de um aluno.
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
                <li>Entender o conceito de variável.</li>
                <li>Identificar o nome e o valor de uma variável.</li>
                <li>Compreender como informações são armazenadas.</li>
                <li>Reconhecer os principais tipos de dados.</li>
                <li>Escolher um tipo adequado para uma informação.</li>
                <li>Utilizar variáveis em algoritmos simples.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que é uma variável?"></span>

        <h2>O que é uma variável?</h2>

        <p>
            Uma variável é um espaço utilizado para armazenar
            uma informação que pode ser utilizada pelo algoritmo.
        </p>

        <p>
            Uma maneira simples de entender uma variável é imaginá-la
            como uma caixa identificada por uma etiqueta.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Etiqueta da caixa</strong>
                <p>Representa o nome da variável.</p>
            </div>

            <div class="mini-card">
                <strong>Conteúdo da caixa</strong>
                <p>Representa o valor armazenado.</p>
            </div>

        </div>

        <div class="dica">
            <strong>Guarde esta ideia:</strong><br>
            A variável possui um <strong>nome</strong> e armazena
            um <strong>valor</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Nome e valor"></span>

        <h2>Nome da variável e valor armazenado</h2>

        <p>
            Imagine uma variável chamada <strong>nome</strong>.
        </p>

        <div class="codigo">
            nome = "Maria"
        </div>

        <p>Nesse exemplo temos duas informações diferentes:</p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>nome</strong>
                <p>É o nome utilizado para identificar a variável.</p>
            </div>

            <div class="mini-card">
                <strong>"Maria"</strong>
                <p>É o valor armazenado nessa variável.</p>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Mais exemplos"></span>

        <h2>Um programa pode guardar várias informações</h2>

        <p>
            Cada variável pode representar uma informação necessária
            para o funcionamento do algoritmo.
        </p>

        <div class="codigo">
            nome = "Maria"<br>
            idade = 20<br>
            altura = 1.65<br>
            aprovado = verdadeiro
        </div>

        <p>
            Observe que os valores armazenados não são todos iguais.
            Alguns representam textos, outros números e outro representa
            uma condição verdadeira ou falsa.
        </p>

        <div class="dica">
            É por isso que precisamos conhecer os
            <strong>tipos de dados</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Tipos de dados"></span>

        <h2>O que são tipos de dados?</h2>

        <p>
            O tipo de dado indica qual espécie de informação
            está sendo armazenada.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Texto</strong>
                <p>"EduLogic", "Maria", "Brasil"</p>
            </div>

            <div class="mini-card">
                <strong>Inteiro</strong>
                <p>10, 25, 100</p>
            </div>

            <div class="mini-card">
                <strong>Decimal</strong>
                <p>1.75, 8.5, 19.90</p>
            </div>

            <div class="mini-card">
                <strong>Booleano</strong>
                <p>Verdadeiro ou Falso</p>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Texto"></span>

        <h2>Tipo Texto</h2>

        <p>
            O tipo texto é utilizado para armazenar palavras,
            nomes, frases e outras sequências de caracteres.
        </p>

        <div class="codigo">
            nome = "Carlos"<br>
            cidade = "Ribeirão Preto"<br>
            curso = "Engenharia"
        </div>

        <div class="dica">
            Nos nossos exemplos, utilizaremos aspas para deixar
            claro quando um valor representa um texto.
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Inteiro e decimal"></span>

        <h2>Números inteiros e decimais</h2>

        <p>
            Nem toda informação numérica possui as mesmas características.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Inteiro</strong>
                <p>
                    Representa números sem parte decimal.
                </p>
                <div class="codigo">
                    idade = 20<br>
                    quantidade = 5
                </div>
            </div>

            <div class="mini-card">
                <strong>Decimal</strong>
                <p>
                    Representa valores que podem possuir parte decimal.
                </p>
                <div class="codigo">
                    altura = 1.75<br>
                    nota = 8.5
                </div>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Booleano"></span>

        <h2>Tipo Booleano</h2>

        <p>
            Um valor booleano representa apenas duas possibilidades:
            <strong>Verdadeiro</strong> ou <strong>Falso</strong>.
        </p>

        <div class="codigo">
            aprovado = verdadeiro<br>
            possuiCadastro = falso<br>
            jogoFinalizado = falso
        </div>

        <p>
            Esse tipo será especialmente útil quando começarmos
            a trabalhar com comparações e decisões.
        </p>

        <div class="dica">
            Pense no booleano como uma resposta para uma pergunta
            que só pode ser <strong>sim ou não</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Escolhendo o tipo"></span>

        <h2>Qual tipo devemos utilizar?</h2>

        <p>
            O tipo escolhido deve representar corretamente
            a informação que queremos armazenar.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Nome do aluno</strong>
                <p>Texto</p>
            </div>

            <div class="mini-card">
                <strong>Idade</strong>
                <p>Inteiro</p>
            </div>

            <div class="mini-card">
                <strong>Nota</strong>
                <p>Decimal</p>
            </div>

            <div class="mini-card">
                <strong>Aprovado?</strong>
                <p>Booleano</p>
            </div>

        </div>

        <div class="atencao">
            <strong>Atenção:</strong><br>
            O valor <strong>18</strong> é numérico, enquanto
            <strong>"dezoito"</strong> é um texto.
            Ambos podem ser armazenados, mas representam tipos
            diferentes de informação.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Atribuindo valores"></span>

        <h2>Atribuindo um valor a uma variável</h2>

        <p>
            Quando colocamos uma informação em uma variável,
            estamos realizando uma <strong>atribuição</strong>.
        </p>

        <div class="codigo">
            idade = 20
        </div>

        <p>
            Podemos interpretar essa instrução como:
        </p>

        <div class="dica">
            “Armazene o valor <strong>20</strong>
            na variável chamada <strong>idade</strong>.”
        </div>

        <p>
            O símbolo <strong>=</strong>, nos exemplos didáticos desta aula,
            será utilizado para indicar essa atribuição.
        </p>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Valores podem mudar"></span>

        <h2>O valor de uma variável pode mudar</h2>

        <p>
            Como o próprio nome sugere, o valor armazenado em uma
            variável pode ser alterado durante a execução do algoritmo.
        </p>

        <div class="codigo">
            pontos = 10<br><br>

            pontos = 20
        </div>

        <p>
            Primeiro, a variável <strong>pontos</strong> armazenava
            o valor 10. Depois, recebeu um novo valor.
        </p>

        <div class="dica">
            Após a segunda atribuição, o valor atual de
            <strong>pontos</strong> é <strong>20</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Variáveis no algoritmo"></span>

        <h2>Utilizando variáveis em um algoritmo</h2>

        <p>
            Agora podemos juntar o conceito de algoritmo
            com o conceito de variável.
        </p>

        <p>
            Imagine que queremos guardar algumas informações
            sobre um aluno:
        </p>

        <div class="codigo">
            nome = "Ana"<br>
            idade = 19<br>
            nota = 8.5
        </div>

        <p>Depois dessas instruções:</p>

        <div class="resumo">
            <ul>
                <li><strong>nome</strong> armazena "Ana".</li>
                <li><strong>idade</strong> armazena 19.</li>
                <li><strong>nota</strong> armazena 8.5.</li>
            </ul>
        </div>

        <div class="dica">
            Nas próximas aulas, aprenderemos a utilizar esses valores
            para realizar cálculos e tomar decisões.
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu Variáveis e Tipos de Dados!</h2>

        <p>
            Agora você já entende como podemos representar
            e armazenar informações dentro de um algoritmo.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Variável:</strong>
                    espaço utilizado para armazenar uma informação.
                </li>

                <li>
                    <strong>Nome:</strong>
                    identifica a variável.
                </li>

                <li>
                    <strong>Valor:</strong>
                    informação armazenada.
                </li>

                <li>
                    <strong>Texto:</strong>
                    representa palavras e sequências de caracteres.
                </li>

                <li>
                    <strong>Inteiro:</strong>
                    representa números sem parte decimal.
                </li>

                <li>
                    <strong>Decimal:</strong>
                    representa valores que podem possuir parte decimal.
                </li>

                <li>
                    <strong>Booleano:</strong>
                    representa Verdadeiro ou Falso.
                </li>

                <li>
                    <strong>Atribuição:</strong>
                    armazena um valor em uma variável.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades, você irá identificar variáveis,
            valores e tipos de dados e interpretar seu uso
            em pequenos algoritmos.
        </div>

    </div>
</div>