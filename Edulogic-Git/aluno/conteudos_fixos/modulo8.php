<!-- =====================================================
     MÓDULO 8 — VETORES
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Armazenando vários valores"></span>

        <h2>Como armazenar vários valores?</h2>

        <p>
            Até agora utilizamos uma variável para armazenar
            uma informação.
        </p>

        <div class="codigo">
            nota = 8
        </div>

        <p>
            Mas imagine que precisamos guardar as notas
            de cinco alunos.
        </p>

        <div class="codigo">
            nota1 = 8<br>
            nota2 = 7<br>
            nota3 = 10<br>
            nota4 = 6<br>
            nota5 = 9
        </div>

        <p>
            Para poucos valores isso funciona, mas conforme
            a quantidade aumenta, essa organização se torna
            pouco prática.
        </p>

        <div class="dica">
            <strong>Para resolver esse problema podemos utilizar vetores.</strong><br>
            Um vetor permite organizar vários valores
            dentro de uma mesma estrutura.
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
                <li>Entender o conceito de vetor.</li>
                <li>Armazenar vários valores em uma estrutura.</li>
                <li>Entender o conceito de índice.</li>
                <li>Acessar uma posição específica.</li>
                <li>Alterar valores armazenados.</li>
                <li>Percorrer um vetor utilizando repetição.</li>
                <li>Interpretar algoritmos simples com vetores.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que é um vetor?"></span>

        <h2>O que é um vetor?</h2>

        <p>
            Um vetor é uma estrutura que permite armazenar
            vários valores organizados em posições.
        </p>

        <p>
            Em nossos exemplos, utilizaremos vetores para
            reunir informações relacionadas.
        </p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]
        </div>

        <p>
            Em vez de criar cinco variáveis diferentes,
            reunimos as cinco notas no vetor
            <strong>notas</strong>.
        </p>

        <div class="dica">
            <strong>Guarde esta ideia:</strong><br>
            Uma variável guarda um valor.<br>
            Um vetor pode organizar vários valores.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Visualizando um vetor"></span>

        <h2>Pense em uma sequência de compartimentos</h2>

        <p>
            Podemos imaginar um vetor como uma estante
            dividida em vários espaços.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Posição 0</strong>
                <p>Livro A</p>
            </div>

            <div class="mini-card">
                <strong>Posição 1</strong>
                <p>Livro B</p>
            </div>

            <div class="mini-card">
                <strong>Posição 2</strong>
                <p>Livro C</p>
            </div>

            <div class="mini-card">
                <strong>Posição 3</strong>
                <p>Livro D</p>
            </div>

        </div>

        <p>
            Cada espaço possui uma posição e pode armazenar
            um valor.
        </p>

        <div class="dica">
            Em programação, a posição utilizada para acessar
            um elemento é chamada de <strong>índice</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entendendo os índices"></span>

        <h2>As posições possuem índices</h2>

        <p>
            Em muitas linguagens de programação,
            a primeira posição de um vetor possui índice
            <strong>0</strong>.
        </p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]
        </div>

        <table class="tabela-edulogic">
            <tr>
                <th>Índice</th>
                <th>Valor</th>
            </tr>

            <tr>
                <td>0</td>
                <td>8</td>
            </tr>

            <tr>
                <td>1</td>
                <td>7</td>
            </tr>

            <tr>
                <td>2</td>
                <td>10</td>
            </tr>

            <tr>
                <td>3</td>
                <td>6</td>
            </tr>

            <tr>
                <td>4</td>
                <td>9</td>
            </tr>
        </table>

        <div class="atencao">
            <strong>Atenção:</strong><br>
            Um vetor com 5 elementos pode possuir índices
            de <strong>0 até 4</strong> quando utilizamos
            indexação iniciada em zero.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Acessando valores"></span>

        <h2>Acessando uma posição do vetor</h2>

        <p>
            Podemos utilizar o índice para acessar
            um valor específico.
        </p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]<br><br>

            Escreva notas[0]
        </div>

        <p>
            O índice <strong>0</strong> representa
            a primeira posição.
        </p>

        <div class="dica">
            Saída: <strong>8</strong>
        </div>

        <p>Se utilizarmos:</p>

        <div class="codigo">
            Escreva notas[2]
        </div>

        <p>
            acessaremos a terceira posição.
        </p>

        <div class="dica">
            Saída: <strong>10</strong>
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Alterando valores"></span>

        <h2>Podemos alterar uma posição</h2>

        <p>
            Assim como uma variável, um elemento do vetor
            também pode receber um novo valor.
        </p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]
        </div>

        <p>Agora executamos:</p>

        <div class="codigo">
            notas[1] = 9
        </div>

        <p>
            A posição de índice 1, que armazenava 7,
            passa a armazenar 9.
        </p>

        <div class="codigo">
            notas = [8, 9, 10, 6, 9]
        </div>

        <div class="dica">
            Alteramos apenas uma posição.
            Os demais valores permaneceram iguais.
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Lendo valores"></span>

        <h2>Preenchendo um vetor</h2>

        <p>
            Os valores de um vetor também podem ser
            recebidos durante a execução do algoritmo.
        </p>

        <div class="codigo">
            Leia notas[0]<br>
            Leia notas[1]<br>
            Leia notas[2]
        </div>

        <p>
            Se o usuário informar:
        </p>

        <div class="codigo">
            7<br>
            8<br>
            9
        </div>

        <p>teremos:</p>

        <div class="codigo">
            notas = [7, 8, 9]
        </div>

        <div class="dica">
            Cada entrada é armazenada em uma posição
            específica do vetor.
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Percorrendo um vetor"></span>

        <h2>Vetores e estruturas de repetição</h2>

        <p>
            No módulo anterior aprendemos a repetir instruções.
            Agora podemos utilizar uma repetição para acessar
            várias posições de um vetor.
        </p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]<br><br>

            Para i de 0 até 4<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva notas[i]<br>
            FimPara
        </div>

        <p>
            A variável <strong>i</strong> assume os valores:
        </p>

        <div class="codigo">
            0 → 1 → 2 → 3 → 4
        </div>

        <p>
            Dessa forma, todas as posições são acessadas.
        </p>

        <div class="dica">
            Saída:
            <strong>8, 7, 10, 6, 9</strong>
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Acompanhando o percurso"></span>

        <h2>Como o vetor é percorrido?</h2>

        <p>Observe:</p>

        <div class="codigo">
            notas = [8, 7, 10]<br><br>

            Para i de 0 até 2<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva notas[i]<br>
            FimPara
        </div>

        <table class="tabela-edulogic">
            <tr>
                <th>Repetição</th>
                <th>i</th>
                <th>Posição acessada</th>
                <th>Saída</th>
            </tr>

            <tr>
                <td>1</td>
                <td>0</td>
                <td>notas[0]</td>
                <td>8</td>
            </tr>

            <tr>
                <td>2</td>
                <td>1</td>
                <td>notas[1]</td>
                <td>7</td>
            </tr>

            <tr>
                <td>3</td>
                <td>2</td>
                <td>notas[2]</td>
                <td>10</td>
            </tr>
        </table>

        <div class="dica">
            O contador da repetição também pode funcionar
            como índice para acessar o vetor.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Processando um vetor"></span>

        <h2>Podemos utilizar os valores do vetor</h2>

        <p>
            Percorrer um vetor não serve apenas para mostrar
            seus elementos. Também podemos realizar operações.
        </p>

        <div class="codigo">
            notas = [8, 7, 9]<br>
            soma = 0<br><br>

            Para i de 0 até 2<br>
            &nbsp;&nbsp;&nbsp;&nbsp;soma = soma + notas[i]<br>
            FimPara<br><br>

            Escreva soma
        </div>

        <p>Vamos acompanhar:</p>

        <div class="resumo">
            <ul>
                <li>Inicialmente: <strong>soma = 0</strong></li>
                <li>Primeira posição: 0 + 8 = <strong>8</strong></li>
                <li>Segunda posição: 8 + 7 = <strong>15</strong></li>
                <li>Terceira posição: 15 + 9 = <strong>24</strong></li>
            </ul>
        </div>

        <div class="dica">
            Saída final: <strong>24</strong>
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Posições inválidas"></span>

        <h2>Cuidado com posições que não existem</h2>

        <p>Considere:</p>

        <div class="codigo">
            notas = [8, 7, 10, 6, 9]
        </div>

        <p>
            Esse vetor possui cinco elementos,
            com índices de 0 até 4.
        </p>

        <p>Agora observe:</p>

        <div class="codigo">
            Escreva notas[5]
        </div>

        <div class="atencao">
            <strong>Problema:</strong><br>
            O índice 5 está fora das posições existentes
            nesse vetor.
        </div>

        <p>
            As posições válidas são:
        </p>

        <div class="codigo">
            notas[0]<br>
            notas[1]<br>
            notas[2]<br>
            notas[3]<br>
            notas[4]
        </div>

        <div class="dica">
            Sempre observe o tamanho do vetor e os índices
            utilizados pelo algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Quando usar vetores"></span>

        <h2>Quando um vetor pode ser útil?</h2>

        <p>
            Vetores são úteis quando precisamos organizar
            vários valores relacionados e acessá-los por posição.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Notas</strong>
                <p>[7, 8, 9, 6]</p>
            </div>

            <div class="mini-card">
                <strong>Nomes</strong>
                <p>["Ana", "Carlos", "Maria"]</p>
            </div>

            <div class="mini-card">
                <strong>Preços</strong>
                <p>[10.50, 20.00, 8.90]</p>
            </div>

            <div class="mini-card">
                <strong>Pontuações</strong>
                <p>[100, 250, 180, 300]</p>
            </div>

        </div>

        <div class="dica">
            Vetores e estruturas de repetição trabalham muito bem juntos:
            o vetor organiza os valores e a repetição permite
            percorrê-los.
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu o módulo de Vetores!</h2>

        <p>
            Agora você já consegue organizar vários valores
            em uma mesma estrutura e acessar cada um deles
            através de sua posição.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Vetor:</strong>
                    estrutura que organiza vários valores.
                </li>

                <li>
                    <strong>Elemento:</strong>
                    cada valor armazenado no vetor.
                </li>

                <li>
                    <strong>Índice:</strong>
                    identifica a posição de um elemento.
                </li>

                <li>
                    <strong>Primeiro índice:</strong>
                    em muitos contextos de programação começa em 0.
                </li>

                <li>
                    <strong>Acesso:</strong>
                    utilizamos o índice para obter uma posição específica.
                </li>

                <li>
                    <strong>Alteração:</strong>
                    uma posição pode receber um novo valor.
                </li>

                <li>
                    <strong>Repetição:</strong>
                    permite percorrer várias posições automaticamente.
                </li>

                <li>
                    <strong>Limites:</strong>
                    não devemos acessar índices fora das posições existentes.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você irá identificar posições,
            interpretar acessos, prever resultados e encontrar
            erros em algoritmos com vetores. Depois avançaremos
            para <strong>matrizes</strong>, que organizam valores
            utilizando linhas e colunas.
        </div>

    </div>
</div>