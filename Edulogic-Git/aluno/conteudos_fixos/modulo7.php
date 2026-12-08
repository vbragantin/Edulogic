<!-- =====================================================
     MÓDULO 7 — ESTRUTURAS DE REPETIÇÃO
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Repetindo ações"></span>

        <h2>Como repetir uma ação automaticamente?</h2>

        <p>
            No módulo anterior aprendemos que um algoritmo pode
            escolher diferentes caminhos utilizando condições.
        </p>

        <p>
            Agora imagine que precisamos executar a mesma ação
            várias vezes.
        </p>

        <div class="codigo">
            Escreva 1<br>
            Escreva 2<br>
            Escreva 3<br>
            Escreva 4<br>
            Escreva 5
        </div>

        <p>
            Para poucas repetições isso parece simples.
            Mas imagine repetir uma ação 100, 1.000 ou
            10.000 vezes.
        </p>

        <div class="dica">
            <strong>É aí que entram as estruturas de repetição.</strong><br>
            Elas permitem executar um conjunto de instruções
            várias vezes sem precisar escrevê-lo repetidamente.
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
                <li>Entender o que é uma estrutura de repetição.</li>
                <li>Reconhecer situações em que uma repetição é útil.</li>
                <li>Compreender o funcionamento de um contador.</li>
                <li>Utilizar a estrutura ENQUANTO.</li>
                <li>Utilizar a estrutura PARA.</li>
                <li>Interpretar algoritmos com repetições.</li>
                <li>Identificar um possível laço infinito.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que é repetição?"></span>

        <h2>O que é uma estrutura de repetição?</h2>

        <p>
            Uma estrutura de repetição permite executar
            uma instrução ou um conjunto de instruções
            várias vezes.
        </p>

        <p>
            Também podemos chamar uma repetição de
            <strong>laço</strong>.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Sem repetição</strong>
                <p>
                    Precisamos escrever novamente cada
                    instrução que desejamos executar.
                </p>
            </div>

            <div class="mini-card">
                <strong>Com repetição</strong>
                <p>
                    Definimos quais instruções serão repetidas
                    e quando a repetição deve terminar.
                </p>
            </div>

        </div>

        <div class="dica">
            Repetições ajudam a evitar código desnecessariamente
            repetido e facilitam a organização do algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Repetições no cotidiano"></span>

        <h2>Repetições também existem no cotidiano</h2>

        <p>
            Imagine um professor realizando a chamada
            de uma turma com 30 alunos.
        </p>

        <div class="codigo">
            Para cada aluno da turma:<br><br>

            &nbsp;&nbsp;&nbsp;&nbsp;Chamar o nome<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Registrar presença
        </div>

        <p>
            O procedimento é semelhante para cada aluno:
            chamar o nome e registrar a presença.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Lista de alunos</strong>
                <p>Repetir uma ação para cada aluno.</p>
            </div>

            <div class="mini-card">
                <strong>Lista de produtos</strong>
                <p>Exibir cada produto cadastrado.</p>
            </div>

            <div class="mini-card">
                <strong>Mensagens</strong>
                <p>Exibir várias mensagens de uma conversa.</p>
            </div>

            <div class="mini-card">
                <strong>Contagem</strong>
                <p>Repetir uma ação determinada quantidade de vezes.</p>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Variável de controle"></span>

        <h2>Controlando uma repetição</h2>

        <p>
            Muitas repetições utilizam uma variável para
            acompanhar quantas vezes o processo já aconteceu.
        </p>

        <p>
            Essa variável pode ser chamada de
            <strong>contador</strong>.
        </p>

        <div class="codigo">
            contador = 1
        </div>

        <p>
            Depois de uma repetição, podemos aumentar seu valor:
        </p>

        <div class="codigo">
            contador = contador + 1
        </div>

        <p>
            Se o contador possuía o valor 1, agora passa a
            armazenar 2.
        </p>

        <div class="dica">
            <strong>Guarde esta ideia:</strong><br>
            O contador ajuda o algoritmo a acompanhar
            o avanço da repetição.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Estrutura ENQUANTO"></span>

        <h2>Repetição com ENQUANTO</h2>

        <p>
            A estrutura <strong>ENQUANTO</strong> repete
            suas instruções enquanto uma condição for verdadeira.
        </p>

        <div class="codigo">
            contador = 1<br><br>

            Enquanto contador <= 5<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva contador<br>
            &nbsp;&nbsp;&nbsp;&nbsp;contador = contador + 1<br>
            FimEnquanto
        </div>

        <p>
            A condição utilizada para controlar a repetição é:
        </p>

        <div class="codigo">
            contador <= 5
        </div>

        <div class="dica">
            Enquanto essa condição for verdadeira,
            as instruções dentro do ENQUANTO serão executadas novamente.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Executando o ENQUANTO"></span>

        <h2>Vamos acompanhar a repetição</h2>

        <p>
            Observe novamente:
        </p>

        <div class="codigo">
            contador = 1<br><br>

            Enquanto contador <= 5<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva contador<br>
            &nbsp;&nbsp;&nbsp;&nbsp;contador = contador + 1<br>
            FimEnquanto
        </div>

        <table class="tabela-edulogic">
            <tr>
                <th>Repetição</th>
                <th>contador</th>
                <th>contador <= 5</th>
                <th>Saída</th>
            </tr>

            <tr>
                <td>1</td>
                <td>1</td>
                <td>Verdadeiro</td>
                <td>1</td>
            </tr>

            <tr>
                <td>2</td>
                <td>2</td>
                <td>Verdadeiro</td>
                <td>2</td>
            </tr>

            <tr>
                <td>3</td>
                <td>3</td>
                <td>Verdadeiro</td>
                <td>3</td>
            </tr>

            <tr>
                <td>4</td>
                <td>4</td>
                <td>Verdadeiro</td>
                <td>4</td>
            </tr>

            <tr>
                <td>5</td>
                <td>5</td>
                <td>Verdadeiro</td>
                <td>5</td>
            </tr>

            <tr>
                <td>Fim</td>
                <td>6</td>
                <td>Falso</td>
                <td>—</td>
            </tr>
        </table>

        <div class="dica">
            Saída final:
            <strong>1, 2, 3, 4, 5</strong>
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Laço infinito"></span>

        <h2>Cuidado com o laço infinito</h2>

        <p>
            Observe este algoritmo:
        </p>

        <div class="codigo">
            contador = 1<br><br>

            Enquanto contador <= 5<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva contador<br>
            FimEnquanto
        </div>

        <p>
            O valor de <strong>contador</strong> começa em 1,
            mas nunca é alterado.
        </p>

        <p>
            Portanto, a condição:
        </p>

        <div class="codigo">
            contador <= 5
        </div>

        <p>
            continuará verdadeira.
        </p>

        <div class="atencao">
            <strong>Resultado: laço infinito.</strong><br>
            A repetição não possui uma forma de alcançar
            sua condição de encerramento.
        </div>

        <p>Uma correção seria:</p>

        <div class="codigo">
            contador = contador + 1
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Estrutura PARA"></span>

        <h2>Repetição com PARA</h2>

        <p>
            A estrutura <strong>PARA</strong> é especialmente útil
            quando sabemos previamente quantas repetições queremos realizar.
        </p>

        <div class="codigo">
            Para contador de 1 até 5<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva contador<br>
            FimPara
        </div>

        <p>
            O contador assume os valores:
        </p>

        <div class="codigo">
            1 → 2 → 3 → 4 → 5
        </div>

        <p>E a saída será:</p>

        <div class="dica">
            <strong>1, 2, 3, 4, 5</strong>
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="ENQUANTO ou PARA?"></span>

        <h2>Quando utilizar ENQUANTO ou PARA?</h2>

        <p>
            As duas estruturas permitem repetir instruções,
            mas podem ser mais adequadas para situações diferentes.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>PARA</strong>

                <p>
                    Útil quando conhecemos a quantidade
                    de repetições.
                </p>

                <div class="codigo">
                    Para i de 1 até 10
                </div>
            </div>

            <div class="mini-card">
                <strong>ENQUANTO</strong>

                <p>
                    Útil quando a repetição depende
                    da permanência de uma condição.
                </p>

                <div class="codigo">
                    Enquanto senhaIncorreta
                </div>
            </div>

        </div>

        <div class="dica">
            Ambos representam repetição.
            A escolha depende de como queremos controlar o laço.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Interpretando um PARA"></span>

        <h2>Interpretando uma repetição</h2>

        <p>Considere:</p>

        <div class="codigo">
            Para i de 1 até 3<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Olá"<br>
            FimPara
        </div>

        <p>
            A variável <strong>i</strong> assumirá três valores:
        </p>

        <div class="codigo">
            i = 1<br>
            i = 2<br>
            i = 3
        </div>

        <p>
            Em cada passagem, a instrução
            <strong>Escreva "Olá"</strong> será executada.
        </p>

        <div class="dica">
            Portanto, <strong>"Olá"</strong>
            será apresentado <strong>3 vezes</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Repetição e cálculo"></span>

        <h2>Repetições podem trabalhar com cálculos</h2>

        <p>
            Uma repetição pode alterar outras variáveis
            durante sua execução.
        </p>

        <div class="codigo">
            total = 0<br><br>

            Para i de 1 até 3<br>
            &nbsp;&nbsp;&nbsp;&nbsp;total = total + 10<br>
            FimPara<br><br>

            Escreva total
        </div>

        <p>Vamos acompanhar:</p>

        <div class="resumo">
            <ul>
                <li>Inicialmente: <strong>total = 0</strong></li>
                <li>1ª repetição: <strong>total = 10</strong></li>
                <li>2ª repetição: <strong>total = 20</strong></li>
                <li>3ª repetição: <strong>total = 30</strong></li>
            </ul>
        </div>

        <div class="dica">
            Saída final: <strong>30</strong>
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Juntando os conhecimentos"></span>

        <h2>Repetição também pode conter decisões</h2>

        <p>
            Estruturas que aprendemos em módulos diferentes
            podem trabalhar juntas.
        </p>

        <div class="codigo">
            Para numero de 1 até 5<br><br>

            &nbsp;&nbsp;&nbsp;&nbsp;Se numero >= 3<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Escreva numero<br>
            &nbsp;&nbsp;&nbsp;&nbsp;FimSe<br><br>

            FimPara
        </div>

        <p>
            A repetição percorre os números de 1 até 5.
            Para cada número, uma condição é verificada.
        </p>

        <div class="resumo">
            <ul>
                <li>1 >= 3 → Falso</li>
                <li>2 >= 3 → Falso</li>
                <li>3 >= 3 → Verdadeiro</li>
                <li>4 >= 3 → Verdadeiro</li>
                <li>5 >= 3 → Verdadeiro</li>
            </ul>
        </div>

        <div class="dica">
            Saída: <strong>3, 4, 5</strong>
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu Estruturas de Repetição!</h2>

        <p>
            Agora seus algoritmos conseguem executar
            automaticamente uma mesma sequência de instruções
            várias vezes.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Repetição:</strong>
                    permite executar instruções várias vezes.
                </li>

                <li>
                    <strong>Contador:</strong>
                    pode acompanhar o avanço de uma repetição.
                </li>

                <li>
                    <strong>ENQUANTO:</strong>
                    repete enquanto uma condição for verdadeira.
                </li>

                <li>
                    <strong>PARA:</strong>
                    é útil quando conhecemos a quantidade
                    de repetições.
                </li>

                <li>
                    <strong>Atualização:</strong>
                    em determinadas repetições, a variável
                    de controle precisa ser atualizada.
                </li>

                <li>
                    <strong>Laço infinito:</strong>
                    ocorre quando uma repetição não consegue
                    atingir sua condição de encerramento.
                </li>

                <li>
                    <strong>Interpretação:</strong>
                    devemos acompanhar cada passagem do laço
                    para descobrir o resultado.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você irá interpretar repetições,
            prever suas saídas e encontrar erros em estruturas
            ENQUANTO e PARA. Depois aprenderemos a armazenar
            vários valores utilizando <strong>vetores</strong>.
        </div>

    </div>
</div>