<!-- =====================================================
     MÓDULO 6 — ESTRUTURAS CONDICIONAIS
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Tomando decisões"></span>

        <h2>Como um programa toma decisões?</h2>

        <p>
            Até agora nossos algoritmos executavam as instruções
            seguindo uma sequência.
        </p>

        <p>
            Mas existem situações em que uma ação só deve acontecer
            quando determinada condição for atendida.
        </p>

        <div class="dica">
            <strong>Exemplo:</strong><br>
            Se a média de um aluno for maior ou igual a 7,
            o programa deve informar que ele foi aprovado.
        </div>

        <p>
            Para representar esse tipo de situação,
            utilizamos <strong>estruturas condicionais</strong>.
        </p>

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
                <li>Entender o que é uma estrutura condicional.</li>
                <li>Compreender o papel de uma condição.</li>
                <li>Utilizar o comando SE.</li>
                <li>Utilizar SE e SENÃO.</li>
                <li>Interpretar algoritmos com decisões.</li>
                <li>Utilizar operadores em condições.</li>
                <li>Identificar erros em condições simples.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Condições no cotidiano"></span>

        <h2>Tomamos decisões o tempo todo</h2>

        <p>
            Estruturas condicionais podem ser comparadas
            a decisões que tomamos no cotidiano.
        </p>

        <div class="codigo">
            Se estiver chovendo<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Levar guarda-chuva<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Sair sem guarda-chuva<br>
            FimSe
        </div>

        <p>
            Antes de escolher uma ação, verificamos uma
            <strong>condição</strong>:
        </p>

        <div class="dica">
            Está chovendo?
        </div>

        <p>
            Dependendo da resposta, seguimos um caminho diferente.
        </p>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Verdadeiro ou falso"></span>

        <h2>Uma condição possui um resultado</h2>

        <p>
            Lembra dos operadores relacionais?
            Eles permitem criar comparações.
        </p>

        <div class="codigo">
            idade = 20<br><br>

            idade >= 18
        </div>

        <p>
            Como 20 é maior ou igual a 18,
            essa condição produz:
        </p>

        <div class="dica">
            <strong>Verdadeiro</strong>
        </div>

        <p>Agora considere:</p>

        <div class="codigo">
            idade < 18
        </div>

        <p>
            Nesse caso, o resultado é <strong>Falso</strong>.
        </p>

        <div class="dica">
            Uma estrutura condicional utiliza esse resultado
            para decidir quais instruções serão executadas.
        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Comando SE"></span>

        <h2>Utilizando o comando SE</h2>

        <p>
            O comando <strong>SE</strong> permite executar uma
            instrução somente quando determinada condição
            for verdadeira.
        </p>

        <div class="codigo">
            idade = 20<br><br>

            Se idade >= 18<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Maior de idade"<br>
            FimSe
        </div>

        <p>
            Primeiro o algoritmo verifica:
        </p>

        <div class="codigo">
            idade >= 18
        </div>

        <p>
            Como a condição é verdadeira, a instrução dentro
            do <strong>SE</strong> é executada.
        </p>

        <div class="dica">
            Saída: <strong>Maior de idade</strong>
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Quando a condição é falsa"></span>

        <h2>E se a condição for falsa?</h2>

        <p>Observe:</p>

        <div class="codigo">
            idade = 15<br><br>

            Se idade >= 18<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Maior de idade"<br>
            FimSe
        </div>

        <p>
            A condição <strong>15 >= 18</strong> é falsa.
        </p>

        <p>
            Portanto, a instrução que está dentro do
            <strong>SE</strong> não será executada.
        </p>

        <div class="atencao">
            Se existe apenas o comando SE e sua condição é falsa,
            o algoritmo simplesmente continua depois da estrutura.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Comando SENÃO"></span>

        <h2>Escolhendo entre dois caminhos</h2>

        <p>
            Quando queremos executar uma ação caso a condição seja
            verdadeira e outra caso seja falsa, utilizamos
            <strong>SE e SENÃO</strong>.
        </p>

        <div class="codigo">
            idade = 16<br><br>

            Se idade >= 18<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Maior de idade"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Menor de idade"<br>
            FimSe
        </div>

        <p>
            Como 16 não é maior nem igual a 18,
            o caminho do <strong>SENÃO</strong> será executado.
        </p>

        <div class="dica">
            Saída: <strong>Menor de idade</strong>
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Fluxo da decisão"></span>

        <h2>Entendendo o fluxo de uma decisão</h2>

        <p>
            Podemos imaginar uma estrutura SE/SENÃO como
            uma pergunta com dois possíveis caminhos.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Condição</strong>
                <p>nota >= 7</p>
            </div>

            <div class="mini-card">
                <strong>Se for Verdadeiro</strong>
                <p>Executar o bloco do SE.</p>
            </div>

            <div class="mini-card">
                <strong>Se for Falso</strong>
                <p>Executar o bloco do SENÃO.</p>
            </div>

        </div>

        <div class="dica">
            Em uma estrutura SE/SENÃO, apenas o caminho
            correspondente ao resultado da condição será executado.
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Exemplo com média"></span>

        <h2>Decidindo pela média do aluno</h2>

        <p>
            Vamos continuar o exemplo que utilizamos
            no módulo anterior.
        </p>

        <div class="codigo">
            Leia nota1<br>
            Leia nota2<br><br>

            media = (nota1 + nota2) / 2<br><br>

            Se media >= 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Reprovado"<br>
            FimSe
        </div>

        <p>
            Se o usuário informar:
        </p>

        <div class="codigo">
            nota1 = 8<br>
            nota2 = 6
        </div>

        <p>A média será:</p>

        <div class="codigo">
            media = (8 + 6) / 2<br>
            media = 7
        </div>

        <p>Depois verificamos:</p>

        <div class="codigo">
            7 >= 7
        </div>

        <div class="dica">
            Como a condição é verdadeira, a saída será:
            <strong>Aprovado</strong>.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Condições compostas"></span>

        <h2>Podemos combinar condições</h2>

        <p>
            Os operadores lógicos aprendidos anteriormente
            também podem ser utilizados em estruturas condicionais.
        </p>

        <p>Imagine um sistema que exige duas condições:</p>

        <div class="codigo">
            idade = 20<br>
            possuiIngresso = verdadeiro<br><br>

            Se idade >= 18 E possuiIngresso == verdadeiro<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Entrada permitida"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Entrada não permitida"<br>
            FimSe
        </div>

        <p>
            Como as duas condições são verdadeiras,
            o resultado será:
        </p>

        <div class="dica">
            <strong>Entrada permitida</strong>
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Interpretando uma decisão"></span>

        <h2>Interpretando passo a passo</h2>

        <p>Considere o algoritmo:</p>

        <div class="codigo">
            temperatura = 30<br><br>

            Se temperatura > 25<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Está quente"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Temperatura agradável"<br>
            FimSe
        </div>

        <p>Para descobrir a saída:</p>

        <div class="resumo">
            <ul>
                <li>A variável temperatura possui o valor 30.</li>
                <li>A condição é <strong>30 > 25</strong>.</li>
                <li>A condição é <strong>Verdadeira</strong>.</li>
                <li>Executamos o bloco do <strong>SE</strong>.</li>
            </ul>
        </div>

        <div class="dica">
            Saída: <strong>Está quente</strong>
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Erros comuns"></span>

        <h2>A condição precisa representar a regra correta</h2>

        <p>
            Imagine que a regra de uma escola seja:
            <strong>média maior ou igual a 7 significa aprovação</strong>.
        </p>

        <p>Agora observe:</p>

        <div class="codigo">
            Se media > 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva "Reprovado"<br>
            FimSe
        </div>

        <p>
            Existe um erro lógico nessa condição.
        </p>

        <div class="atencao">
            Um aluno com média exatamente <strong>7</strong>
            seria enviado para o SENÃO e apareceria como reprovado.
        </div>

        <p>A condição correta para essa regra seria:</p>

        <div class="codigo">
            media >= 7
        </div>

        <div class="dica">
            Pequenas diferenças nos operadores podem mudar
            completamente o comportamento do algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Juntando os conhecimentos"></span>

        <h2>Veja o quanto nosso algoritmo evoluiu</h2>

        <p>
            Agora podemos juntar vários conceitos
            estudados desde o início da plataforma.
        </p>

        <div class="codigo">
            Leia nome<br>
            Leia nota1<br>
            Leia nota2<br><br>

            media = (nota1 + nota2) / 2<br><br>

            Se media >= 7<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome + " foi aprovado"<br>
            Senão<br>
            &nbsp;&nbsp;&nbsp;&nbsp;Escreva nome + " foi reprovado"<br>
            FimSe
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Entrada</strong>
                <p>nome, nota1 e nota2.</p>
            </div>

            <div class="mini-card">
                <strong>Variáveis</strong>
                <p>Armazenam as informações.</p>
            </div>

            <div class="mini-card">
                <strong>Operadores</strong>
                <p>Calculam a média e fazem a comparação.</p>
            </div>

            <div class="mini-card">
                <strong>Condicional</strong>
                <p>Escolhe qual resultado será apresentado.</p>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu Estruturas Condicionais!</h2>

        <p>
            Agora seus algoritmos conseguem escolher
            diferentes caminhos de acordo com uma condição.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Condição:</strong>
                    expressão que resulta em Verdadeiro ou Falso.
                </li>

                <li>
                    <strong>SE:</strong>
                    executa um bloco quando a condição é verdadeira.
                </li>

                <li>
                    <strong>SENÃO:</strong>
                    oferece um caminho para quando a condição é falsa.
                </li>

                <li>
                    <strong>Operadores relacionais:</strong>
                    permitem construir comparações.
                </li>

                <li>
                    <strong>Operadores lógicos:</strong>
                    permitem combinar condições.
                </li>

                <li>
                    <strong>Interpretação:</strong>
                    primeiro verificamos a condição e depois seguimos
                    o caminho correspondente.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você irá interpretar condições,
            prever resultados e identificar erros em estruturas
            SE/SENÃO. Depois aprenderemos como repetir instruções
            utilizando estruturas de repetição.
        </div>

    </div>
</div>