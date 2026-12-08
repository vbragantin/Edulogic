<!-- =====================================================
     MÓDULO 9 — MATRIZES
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="De vetores para matrizes"></span>

        <h2>De uma dimensão para duas dimensões</h2>

        <p>
            No módulo anterior aprendemos que um vetor permite
            organizar vários valores em uma sequência.
        </p>

        <div class="codigo">
            notas = [8, 7, 10]
        </div>

        <p>
            Mas imagine que precisamos guardar as notas
            de vários alunos em várias disciplinas.
        </p>

        <p>
            Nesse caso, uma única sequência pode não ser
            a forma mais clara de organizar os dados.
        </p>

        <div class="dica">
            <strong>Para situações organizadas em linhas e colunas,
            podemos utilizar matrizes.</strong>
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
                <li>Entender o conceito de matriz.</li>
                <li>Diferenciar um vetor de uma matriz.</li>
                <li>Identificar linhas e colunas.</li>
                <li>Compreender os dois índices de uma matriz.</li>
                <li>Acessar uma posição específica.</li>
                <li>Alterar valores armazenados.</li>
                <li>Percorrer uma matriz utilizando repetições.</li>
                <li>Interpretar algoritmos simples com matrizes.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que é uma matriz?"></span>

        <h2>O que é uma matriz?</h2>

        <p>
            Uma matriz é uma estrutura utilizada para organizar
            valores em <strong>linhas e colunas</strong>.
        </p>

        <p>
            Podemos imaginá-la como uma tabela.
        </p>

        <table class="tabela-edulogic">
            <tr>
                <td>8</td>
                <td>7</td>
                <td>9</td>
            </tr>

            <tr>
                <td>6</td>
                <td>10</td>
                <td>8</td>
            </tr>
        </table>

        <p>
            Essa estrutura possui:
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>2 linhas</strong>
                <p>Duas sequências horizontais.</p>
            </div>

            <div class="mini-card">
                <strong>3 colunas</strong>
                <p>Três posições verticais.</p>
            </div>

        </div>

        <div class="dica">
            Uma matriz organiza informações em
            <strong>duas dimensões: linhas e colunas.</strong>
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Vetor ou matriz?"></span>

        <h2>Qual é a diferença entre vetor e matriz?</h2>

        <div class="grid-exemplos">

            <div class="mini-card">

                <strong>Vetor</strong>

                <p>
                    Organiza valores em uma sequência.
                </p>

                <div class="codigo">
                    [8, 7, 10]
                </div>

                <p>
                    Utilizamos um índice para acessar
                    uma posição.
                </p>

            </div>

            <div class="mini-card">

                <strong>Matriz</strong>

                <p>
                    Organiza valores em linhas e colunas.
                </p>

                <div class="codigo">
                    [8, 7, 10]<br>
                    [6, 9, 8]
                </div>

                <p>
                    Utilizamos dois índices para localizar
                    uma posição.
                </p>

            </div>

        </div>

        <div class="dica">
            <strong>Vetor:</strong> uma dimensão.<br>
            <strong>Matriz:</strong> duas dimensões.
        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Matriz no cotidiano"></span>

        <h2>Exemplo: boletim escolar</h2>

        <p>
            Imagine que queremos organizar as notas de três
            alunos em duas disciplinas.
        </p>

        <table class="tabela-edulogic">
            <tr>
                <th></th>
                <th>Matemática</th>
                <th>Português</th>
            </tr>

            <tr>
                <th>Aluno 1</th>
                <td>8</td>
                <td>7</td>
            </tr>

            <tr>
                <th>Aluno 2</th>
                <td>9</td>
                <td>10</td>
            </tr>

            <tr>
                <th>Aluno 3</th>
                <td>6</td>
                <td>8</td>
            </tr>
        </table>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Linhas</strong>
                <p>Representam os alunos.</p>
            </div>

            <div class="mini-card">
                <strong>Colunas</strong>
                <p>Representam as disciplinas.</p>
            </div>

        </div>

        <div class="dica">
            Matrizes são úteis quando os dados possuem
            uma organização semelhante a uma tabela.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Representando uma matriz"></span>

        <h2>Representando a matriz no algoritmo</h2>

        <p>
            Podemos representar as notas anteriores assim:
        </p>

        <div class="codigo">
            notas = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[8, 7],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[9, 10],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[6, 8]<br>
            ]
        </div>

        <p>
            Cada conjunto representa uma linha.
        </p>

        <div class="resumo">
            <ul>
                <li>Primeira linha: <strong>[8, 7]</strong></li>
                <li>Segunda linha: <strong>[9, 10]</strong></li>
                <li>Terceira linha: <strong>[6, 8]</strong></li>
            </ul>
        </div>

        <div class="dica">
            Temos uma matriz com
            <strong>3 linhas e 2 colunas</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Linha e coluna"></span>

        <h2>Entendendo os dois índices</h2>

        <p>
            Para acessar uma posição da matriz,
            precisamos informar a linha e a coluna.
        </p>

        <div class="codigo">
            notas[linha][coluna]
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Primeiro índice</strong>
                <p>Indica a linha.</p>
            </div>

            <div class="mini-card">
                <strong>Segundo índice</strong>
                <p>Indica a coluna.</p>
            </div>

        </div>

        <p>
            Como estamos utilizando indexação iniciada em zero,
            considere:
        </p>

        <div class="codigo">
            notas[0][0] = 8<br>
            notas[0][1] = 7<br><br>

            notas[1][0] = 9<br>
            notas[1][1] = 10<br><br>

            notas[2][0] = 6<br>
            notas[2][1] = 8
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Acessando uma posição"></span>

        <h2>Localizando um valor na matriz</h2>

        <p>Considere:</p>

        <div class="codigo">
            notas = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[8, 7],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[9, 10],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[6, 8]<br>
            ]
        </div>

        <p>Agora queremos acessar:</p>

        <div class="codigo">
            notas[1][0]
        </div>

        <p>
            Primeiro localizamos a linha de índice
            <strong>1</strong>:
        </p>

        <div class="codigo">
            [9, 10]
        </div>

        <p>
            Depois localizamos a coluna de índice
            <strong>0</strong>.
        </p>

        <div class="dica">
            O valor encontrado é <strong>9</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Alterando uma posição"></span>

        <h2>Alterando um valor da matriz</h2>

        <p>
            Assim como acontece com vetores,
            uma posição da matriz pode receber um novo valor.
        </p>

        <div class="codigo">
            notas = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[8, 7],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[9, 10],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[6, 8]<br>
            ]
        </div>

        <p>Executamos:</p>

        <div class="codigo">
            notas[2][0] = 7
        </div>

        <p>
            O valor da linha 2, coluna 0,
            que era 6, passa a ser 7.
        </p>

        <div class="codigo">
            notas = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[8, 7],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[9, 10],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[7, 8]<br>
            ]
        </div>

        <div class="dica">
            Apenas a posição indicada pelos dois índices foi alterada.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Percorrendo uma matriz"></span>

        <h2>Como percorrer todas as posições?</h2>

        <p>
            No vetor utilizávamos uma repetição para percorrer
            suas posições.
        </p>

        <p>
            Como uma matriz possui linhas e colunas,
            podemos utilizar <strong>duas repetições</strong>.
        </p>

        <div class="codigo">
            Para linha de 0 até 2<br><br>

            &nbsp;&nbsp;&nbsp;&nbsp;Para coluna de 0 até 1<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Escreva notas[linha][coluna]<br>
            &nbsp;&nbsp;&nbsp;&nbsp;FimPara<br><br>

            FimPara
        </div>

        <div class="dica">
            A primeira repetição percorre as
            <strong>linhas</strong>.<br>
            A segunda percorre as
            <strong>colunas</strong> de cada linha.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Acompanhando o percurso"></span>

        <h2>Vamos acompanhar as repetições</h2>

        <p>Considere uma matriz menor:</p>

        <div class="codigo">
            numeros = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[10, 20],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[30, 40]<br>
            ]
        </div>

        <p>O algoritmo:</p>

        <div class="codigo">
            Para linha de 0 até 1<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Para coluna de 0 até 1<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Escreva numeros[linha][coluna]<br>
            &nbsp;&nbsp;&nbsp;&nbsp;FimPara<br>
            FimPara
        </div>

        <table class="tabela-edulogic">
            <tr>
                <th>Linha</th>
                <th>Coluna</th>
                <th>Posição</th>
                <th>Valor</th>
            </tr>

            <tr>
                <td>0</td>
                <td>0</td>
                <td>numeros[0][0]</td>
                <td>10</td>
            </tr>

            <tr>
                <td>0</td>
                <td>1</td>
                <td>numeros[0][1]</td>
                <td>20</td>
            </tr>

            <tr>
                <td>1</td>
                <td>0</td>
                <td>numeros[1][0]</td>
                <td>30</td>
            </tr>

            <tr>
                <td>1</td>
                <td>1</td>
                <td>numeros[1][1]</td>
                <td>40</td>
            </tr>
        </table>

        <div class="dica">
            Saída:
            <strong>10, 20, 30, 40</strong>
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Posições inválidas"></span>

        <h2>Cuidado com linhas e colunas inexistentes</h2>

        <p>Considere novamente:</p>

        <div class="codigo">
            numeros = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[10, 20],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;[30, 40]<br>
            ]
        </div>

        <p>
            Temos duas linhas e duas colunas.
            Utilizando índices iniciados em zero,
            os índices válidos são:
        </p>

        <div class="codigo">
            linhas: 0 e 1<br>
            colunas: 0 e 1
        </div>

        <p>Portanto:</p>

        <div class="codigo">
            numeros[2][0]
        </div>

        <div class="atencao">
            <strong>Essa posição não existe.</strong><br>
            A linha de índice 2 está fora dos limites
            da matriz.
        </div>

        <div class="dica">
            Ao acessar uma matriz, precisamos verificar
            tanto o índice da linha quanto o índice da coluna.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Aplicações das matrizes"></span>

        <h2>Onde podemos utilizar matrizes?</h2>

        <p>
            Matrizes são úteis quando as informações possuem
            uma organização em duas dimensões.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Boletim escolar</strong>
                <p>Alunos × disciplinas.</p>
            </div>

            <div class="mini-card">
                <strong>Mapa de assentos</strong>
                <p>Fileiras × assentos.</p>
            </div>

            <div class="mini-card">
                <strong>Tabuleiro</strong>
                <p>Linhas × colunas.</p>
            </div>

            <div class="mini-card">
                <strong>Planilha</strong>
                <p>Células organizadas em linhas e colunas.</p>
            </div>

        </div>

        <div class="dica">
            Antes de utilizar uma matriz, pergunte:
            <strong>meus dados fazem sentido quando organizados
            em linhas e colunas?</strong>
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu o módulo de Matrizes!</h2>

        <p>
            Agora você já consegue organizar e acessar
            informações distribuídas em linhas e colunas.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Matriz:</strong>
                    estrutura que organiza valores em linhas e colunas.
                </li>

                <li>
                    <strong>Linha:</strong>
                    representa uma dimensão da matriz.
                </li>

                <li>
                    <strong>Coluna:</strong>
                    representa a segunda dimensão.
                </li>

                <li>
                    <strong>Dois índices:</strong>
                    utilizamos um para a linha e outro para a coluna.
                </li>

                <li>
                    <strong>Acesso:</strong>
                    matriz[linha][coluna] identifica uma posição.
                </li>

                <li>
                    <strong>Alteração:</strong>
                    uma posição específica pode receber um novo valor.
                </li>

                <li>
                    <strong>Repetições aninhadas:</strong>
                    permitem percorrer linhas e colunas.
                </li>

                <li>
                    <strong>Limites:</strong>
                    linha e coluna precisam representar posições existentes.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você irá identificar posições,
            interpretar matrizes, prever resultados e encontrar
            erros em seus acessos. Depois avançaremos para
            <strong>Funções</strong>, aprendendo a organizar
            e reutilizar partes de um algoritmo.
        </div>

    </div>
</div>