<!-- =====================================================
     MÓDULO 4 — OPERADORES
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Trabalhando com valores"></span>

        <h2>Agora podemos trabalhar com os valores</h2>

        <p>
            No módulo anterior você aprendeu que variáveis podem
            armazenar informações como números, textos e valores
            verdadeiros ou falsos.
        </p>

        <p>
            Mas apenas guardar informações não é suficiente.
            Muitas vezes precisamos fazer cálculos, comparar valores
            ou combinar condições.
        </p>

        <div class="dica">
            <strong>É aí que entram os operadores.</strong><br>
            Eles permitem realizar operações utilizando os valores
            presentes em nossos algoritmos.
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
                <li>Entender o que são operadores.</li>
                <li>Realizar operações aritméticas.</li>
                <li>Interpretar expressões matemáticas simples.</li>
                <li>Comparar valores utilizando operadores relacionais.</li>
                <li>Entender resultados Verdadeiro e Falso.</li>
                <li>Combinar condições utilizando operadores lógicos.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="O que são operadores?"></span>

        <h2>O que são operadores?</h2>

        <p>
            Operadores são símbolos ou palavras utilizados para
            realizar operações com valores.
        </p>

        <p>
            Nesta aula trabalharemos com três grupos principais.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Aritméticos</strong>
                <p>Realizam cálculos.</p>
            </div>

            <div class="mini-card">
                <strong>Relacionais</strong>
                <p>Comparam valores.</p>
            </div>

            <div class="mini-card">
                <strong>Lógicos</strong>
                <p>Combinam ou modificam condições.</p>
            </div>

        </div>

        <div class="dica">
            Cada grupo possui uma função diferente,
            mas eles podem trabalhar juntos dentro de um algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Operadores aritméticos"></span>

        <h2>Operadores aritméticos</h2>

        <p>
            Os operadores aritméticos permitem realizar cálculos
            utilizando valores numéricos.
        </p>

        <table class="tabela-edulogic">
            <tr>
                <th>Operador</th>
                <th>Operação</th>
                <th>Exemplo</th>
            </tr>

            <tr>
                <td>+</td>
                <td>Soma</td>
                <td>10 + 5 = 15</td>
            </tr>

            <tr>
                <td>-</td>
                <td>Subtração</td>
                <td>10 - 5 = 5</td>
            </tr>

            <tr>
                <td>*</td>
                <td>Multiplicação</td>
                <td>10 * 5 = 50</td>
            </tr>

            <tr>
                <td>/</td>
                <td>Divisão</td>
                <td>10 / 5 = 2</td>
            </tr>

            <tr>
                <td>%</td>
                <td>Resto da divisão</td>
                <td>10 % 3 = 1</td>
            </tr>
        </table>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Calculando com variáveis"></span>

        <h2>Utilizando operadores com variáveis</h2>

        <p>
            Os valores utilizados em um cálculo também podem estar
            armazenados em variáveis.
        </p>

        <p>
            Imagine uma compra de três produtos que custam
            R$ 8 cada.
        </p>

        <div class="codigo">
            preco = 8<br>
            quantidade = 3<br><br>

            total = preco * quantidade
        </div>

        <p>
            Como <strong>8 × 3 = 24</strong>, depois da operação:
        </p>

        <div class="codigo">
            total = 24
        </div>

        <div class="dica">
            O resultado de uma operação também pode ser
            armazenado em uma variável.
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Expressões aritméticas"></span>

        <h2>Expressões com mais de uma operação</h2>

        <p>
            Uma expressão pode possuir vários operadores.
        </p>

        <div class="codigo">
            resultado = 10 + 2 * 3
        </div>

        <p>
            Assim como na matemática, algumas operações possuem
            prioridade.
        </p>

        <div class="codigo">
            2 * 3 = 6<br>
            10 + 6 = 16
        </div>

        <p>Portanto:</p>

        <div class="codigo">
            resultado = 16
        </div>

        <div class="atencao">
            <strong>Atenção:</strong><br>
            Multiplicações e divisões são realizadas antes de
            somas e subtrações, quando não há parênteses alterando
            a ordem.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Operadores relacionais"></span>

        <h2>Operadores relacionais</h2>

        <p>
            Operadores relacionais são utilizados para
            <strong>comparar dois valores</strong>.
        </p>

        <table class="tabela-edulogic">
            <tr>
                <th>Operador</th>
                <th>Significado</th>
            </tr>

            <tr>
                <td>==</td>
                <td>Igual a</td>
            </tr>

            <tr>
                <td>!=</td>
                <td>Diferente de</td>
            </tr>

            <tr>
                <td>&gt;</td>
                <td>Maior que</td>
            </tr>

            <tr>
                <td>&lt;</td>
                <td>Menor que</td>
            </tr>

            <tr>
                <td>&gt;=</td>
                <td>Maior ou igual a</td>
            </tr>

            <tr>
                <td>&lt;=</td>
                <td>Menor ou igual a</td>
            </tr>
        </table>

        <div class="dica">
            Uma comparação produz um resultado:
            <strong>Verdadeiro</strong> ou <strong>Falso</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Verdadeiro ou falso"></span>

        <h2>Interpretando comparações</h2>

        <p>Considere:</p>

        <div class="codigo">
            idade = 16
        </div>

        <p>Agora observe a comparação:</p>

        <div class="codigo">
            idade >= 18
        </div>

        <p>
            O valor armazenado em <strong>idade</strong> é 16.
            Como 16 não é maior nem igual a 18, o resultado é:
        </p>

        <div class="atencao">
            <strong>Falso</strong>
        </div>

        <p>Já esta comparação:</p>

        <div class="codigo">
            idade < 18
        </div>

        <p>
            produz o resultado <strong>Verdadeiro</strong>.
        </p>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Igualdade e atribuição"></span>

        <h2>= e == não representam a mesma coisa</h2>

        <p>
            Existe uma diferença importante entre atribuir um valor
            e comparar dois valores.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Atribuição</strong>

                <div class="codigo">
                    idade = 18
                </div>

                <p>
                    Armazena 18 na variável idade.
                </p>
            </div>

            <div class="mini-card">
                <strong>Comparação</strong>

                <div class="codigo">
                    idade == 18
                </div>

                <p>
                    Verifica se idade possui o valor 18.
                </p>
            </div>

        </div>

        <div class="dica">
            <strong>Guarde esta diferença:</strong><br>
            = atribui um valor.<br>
            == compara dois valores.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Operadores lógicos"></span>

        <h2>Operadores lógicos</h2>

        <p>
            Às vezes precisamos analisar mais de uma condição.
            Para isso utilizamos operadores lógicos.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>E (AND)</strong>
                <p>As condições precisam ser verdadeiras.</p>
            </div>

            <div class="mini-card">
                <strong>OU (OR)</strong>
                <p>Pelo menos uma condição precisa ser verdadeira.</p>
            </div>

            <div class="mini-card">
                <strong>NÃO (NOT)</strong>
                <p>Inverte um valor lógico.</p>
            </div>

        </div>

        <p>
            Vamos entender cada um separadamente.
        </p>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Operador E"></span>

        <h2>Operador lógico E</h2>

        <p>
            Com o operador <strong>E</strong>, todas as condições
            combinadas precisam ser verdadeiras para que o resultado
            final seja verdadeiro.
        </p>

        <div class="codigo">
            idade = 20<br>
            possuiIngresso = verdadeiro<br><br>

            idade >= 18 E possuiIngresso == verdadeiro
        </div>

        <p>
            Nesse caso:
        </p>

        <div class="resumo">
            <ul>
                <li>20 >= 18 → Verdadeiro</li>
                <li>possuiIngresso == verdadeiro → Verdadeiro</li>
            </ul>
        </div>

        <div class="dica">
            Verdadeiro <strong>E</strong> Verdadeiro
            resulta em <strong>Verdadeiro</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Operadores OU e NÃO"></span>

        <h2>Operadores OU e NÃO</h2>

        <h3>Operador OU</h3>

        <p>
            No operador <strong>OU</strong>, basta que pelo menos
            uma das condições seja verdadeira.
        </p>

        <div class="codigo">
            temCartao = falso<br>
            temDinheiro = verdadeiro<br><br>

            temCartao == verdadeiro OU temDinheiro == verdadeiro
        </div>

        <div class="dica">
            Falso <strong>OU</strong> Verdadeiro
            resulta em <strong>Verdadeiro</strong>.
        </div>

        <h3>Operador NÃO</h3>

        <p>
            O operador <strong>NÃO</strong> inverte um valor lógico.
        </p>

        <div class="codigo">
            ligado = verdadeiro<br><br>

            NÃO ligado
        </div>

        <p>
            Se <strong>ligado</strong> é Verdadeiro,
            <strong>NÃO ligado</strong> resulta em Falso.
        </p>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Juntando os operadores"></span>

        <h2>Juntando o que aprendemos</h2>

        <p>
            Os diferentes tipos de operadores podem aparecer
            dentro do mesmo algoritmo.
        </p>

        <div class="codigo">
            nota1 = 8<br>
            nota2 = 6<br><br>

            media = (nota1 + nota2) / 2
        </div>

        <p>
            Primeiro utilizamos operadores aritméticos:
        </p>

        <div class="codigo">
            media = (8 + 6) / 2<br>
            media = 7
        </div>

        <p>Depois podemos realizar uma comparação:</p>

        <div class="codigo">
            media >= 7
        </div>

        <p>
            Como a média é 7, o resultado da comparação é
            <strong>Verdadeiro</strong>.
        </p>

        <div class="dica">
            Esse tipo de comparação será muito importante quando
            aprendermos a fazer o programa tomar caminhos diferentes.
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu o módulo de Operadores!</h2>

        <p>
            Agora você já consegue realizar cálculos,
            comparar valores e compreender condições lógicas
            dentro de um algoritmo.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Operadores aritméticos:</strong>
                    realizam cálculos.
                </li>

                <li>
                    <strong>Operadores relacionais:</strong>
                    comparam valores.
                </li>

                <li>
                    <strong>Comparações:</strong>
                    produzem Verdadeiro ou Falso.
                </li>

                <li>
                    <strong>E:</strong>
                    exige que todas as condições sejam verdadeiras.
                </li>

                <li>
                    <strong>OU:</strong>
                    exige pelo menos uma condição verdadeira.
                </li>

                <li>
                    <strong>NÃO:</strong>
                    inverte um valor lógico.
                </li>

                <li>
                    <strong>=:</strong>
                    representa atribuição nos nossos exemplos.
                </li>

                <li>
                    <strong>==:</strong>
                    representa comparação de igualdade.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você utilizará esses operadores
            para interpretar cálculos, comparações e expressões lógicas.
            Depois avançaremos para Entrada e Saída de Dados.
        </div>

    </div>
</div>