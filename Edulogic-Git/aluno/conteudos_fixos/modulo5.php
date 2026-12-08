<!-- =====================================================
     MÓDULO 5 — ENTRADA E SAÍDA DE DADOS
===================================================== -->


<!-- ETAPA 1 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Interagindo com o usuário"></span>

        <h2>Como um programa recebe informações?</h2>

        <p>
            Até agora nossos algoritmos trabalharam principalmente
            com valores definidos diretamente nas variáveis.
        </p>

        <div class="codigo">
            nome = "Maria"<br>
            idade = 20
        </div>

        <p>
            Mas em muitos programas essas informações são fornecidas
            pelo próprio usuário durante a execução.
        </p>

        <div class="dica">
            <strong>Neste módulo:</strong><br>
            aprenderemos como um algoritmo pode
            <strong>receber informações</strong> e depois
            <strong>apresentar resultados</strong>.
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
                <li>Entender o conceito de entrada de dados.</li>
                <li>Entender o conceito de saída de dados.</li>
                <li>Reconhecer entradas e saídas no cotidiano.</li>
                <li>Receber informações em um algoritmo.</li>
                <li>Armazenar dados recebidos em variáveis.</li>
                <li>Apresentar informações e resultados.</li>
            </ul>

        </div>

    </div>
</div>


<!-- ETAPA 3 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entrada de dados"></span>

        <h2>O que é entrada de dados?</h2>

        <p>
            Entrada de dados é o processo pelo qual um programa
            recebe informações que serão utilizadas durante sua execução.
        </p>

        <p>
            Essas informações podem chegar ao programa de várias formas.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Teclado</strong>
                <p>Digitar um nome ou uma senha.</p>
            </div>

            <div class="mini-card">
                <strong>Mouse ou toque</strong>
                <p>Selecionar uma opção na tela.</p>
            </div>

            <div class="mini-card">
                <strong>Formulário</strong>
                <p>Informar dados de cadastro.</p>
            </div>

            <div class="mini-card">
                <strong>Sensor</strong>
                <p>Fornecer uma medição para um sistema.</p>
            </div>

        </div>

        <div class="dica">
            <strong>Guarde esta ideia:</strong><br>
            Entrada é uma informação que chega ao programa.
        </div>

    </div>
</div>


<!-- ETAPA 4 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entrada no cotidiano"></span>

        <h2>Entrada de dados no cotidiano</h2>

        <p>
            Imagine que você está utilizando um caixa eletrônico.
        </p>

        <div class="codigo">
            1. Informar a senha<br>
            2. Escolher a opção "Saque"<br>
            3. Informar o valor desejado
        </div>

        <p>
            Durante essas etapas, o sistema está recebendo
            informações do usuário.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Senha</strong>
                <p>Entrada de dados.</p>
            </div>

            <div class="mini-card">
                <strong>Opção escolhida</strong>
                <p>Entrada de dados.</p>
            </div>

            <div class="mini-card">
                <strong>Valor do saque</strong>
                <p>Entrada de dados.</p>
            </div>

        </div>

    </div>
</div>


<!-- ETAPA 5 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Comando Leia"></span>

        <h2>Recebendo dados em um algoritmo</h2>

        <p>
            Em nossos exemplos de pseudocódigo, utilizaremos
            o comando <strong>Leia</strong> para representar
            a entrada de uma informação.
        </p>

        <div class="codigo">
            Leia nome
        </div>

        <p>
            Essa instrução significa que o algoritmo deve receber
            uma informação e armazená-la na variável
            <strong>nome</strong>.
        </p>

        <div class="dica">
            Se o usuário digitar <strong>Maria</strong>,
            podemos imaginar que depois da leitura teremos:
            <br><br>
            <strong>nome = "Maria"</strong>
        </div>

    </div>
</div>


<!-- ETAPA 6 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entrada e variáveis"></span>

        <h2>A entrada pode alimentar nossas variáveis</h2>

        <p>
            Agora podemos conectar o conteúdo deste módulo
            com o que aprendemos sobre variáveis.
        </p>

        <div class="codigo">
            Leia nome<br>
            Leia idade
        </div>

        <p>
            Imagine que o usuário informe:
        </p>

        <div class="codigo">
            Maria<br>
            20
        </div>

        <p>Depois das entradas, teremos:</p>

        <div class="codigo">
            nome = "Maria"<br>
            idade = 20
        </div>

        <div class="dica">
            O usuário fornece os valores e as variáveis
            permitem armazená-los para uso posterior.
        </div>

    </div>
</div>


<!-- ETAPA 7 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Saída de dados"></span>

        <h2>O que é saída de dados?</h2>

        <p>
            Depois de receber ou processar informações,
            o programa frequentemente precisa apresentar algo.
        </p>

        <p>
            Chamamos isso de <strong>saída de dados</strong>.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Mensagem</strong>
                <p>"Cadastro realizado com sucesso."</p>
            </div>

            <div class="mini-card">
                <strong>Resultado</strong>
                <p>"Total da compra: R$ 50."</p>
            </div>

            <div class="mini-card">
                <strong>Informação</strong>
                <p>"Sua média é 8."</p>
            </div>

            <div class="mini-card">
                <strong>Aviso</strong>
                <p>"Preencha todos os campos."</p>
            </div>

        </div>

        <div class="dica">
            <strong>Guarde esta ideia:</strong><br>
            Entrada é uma informação que chega ao programa.<br>
            Saída é uma informação apresentada pelo programa.
        </div>

    </div>
</div>


<!-- ETAPA 8 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Comando Escreva"></span>

        <h2>Apresentando uma saída</h2>

        <p>
            Em nossos exemplos utilizaremos o comando
            <strong>Escreva</strong> para representar uma saída.
        </p>

        <div class="codigo">
            Escreva "Olá!"
        </div>

        <p>
            Ao executar essa instrução, o programa apresenta:
        </p>

        <div class="dica">
            <strong>Olá!</strong>
        </div>

        <p>
            Também podemos apresentar valores armazenados
            em variáveis.
        </p>

        <div class="codigo">
            nome = "Maria"<br><br>
            Escreva nome
        </div>

        <p>Saída:</p>

        <div class="codigo">
            Maria
        </div>

    </div>
</div>


<!-- ETAPA 9 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entrada e saída"></span>

        <h2>Juntando entrada e saída</h2>

        <p>
            Agora podemos criar um algoritmo que recebe
            uma informação e depois a utiliza em uma saída.
        </p>

        <div class="codigo">
            Leia nome<br><br>

            Escreva "Bem-vindo, " + nome
        </div>

        <p>
            Se o usuário informar:
        </p>

        <div class="codigo">
            João
        </div>

        <p>O resultado será:</p>

        <div class="codigo">
            Bem-vindo, João
        </div>

        <div class="dica">
            Observe que o valor digitado pelo usuário foi armazenado
            e depois utilizado pelo algoritmo.
        </div>

    </div>
</div>


<!-- ETAPA 10 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Entrada, processamento e saída"></span>

        <h2>Entrada → Processamento → Saída</h2>

        <p>
            Muitos algoritmos podem ser entendidos utilizando
            três etapas principais.
        </p>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>1. Entrada</strong>
                <p>O programa recebe informações.</p>
            </div>

            <div class="mini-card">
                <strong>2. Processamento</strong>
                <p>O programa utiliza ou transforma essas informações.</p>
            </div>

            <div class="mini-card">
                <strong>3. Saída</strong>
                <p>O programa apresenta um resultado.</p>
            </div>

        </div>

        <div class="dica">
            Esse modelo simples aparece em muitos programas
            que utilizamos diariamente.
        </div>

    </div>
</div>


<!-- ETAPA 11 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Calculando um resultado"></span>

        <h2>Recebendo, processando e apresentando</h2>

        <p>
            Vamos juntar entrada de dados com os operadores
            aprendidos anteriormente.
        </p>

        <div class="codigo">
            Leia numero<br><br>

            dobro = numero * 2<br><br>

            Escreva dobro
        </div>

        <p>
            Se o usuário informar <strong>5</strong>:
        </p>

        <div class="resumo">
            <ul>
                <li><strong>Entrada:</strong> 5</li>
                <li><strong>Processamento:</strong> 5 * 2</li>
                <li><strong>Saída:</strong> 10</li>
            </ul>
        </div>

        <div class="dica">
            Agora nossos algoritmos já conseguem receber
            dados, realizar cálculos e mostrar resultados.
        </div>

    </div>
</div>


<!-- ETAPA 12 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Exemplo com notas"></span>

        <h2>Exemplo: calculando uma média</h2>

        <p>
            Vamos utilizar tudo o que aprendemos até aqui
            em um exemplo um pouco maior.
        </p>

        <div class="codigo">
            Leia nota1<br>
            Leia nota2<br><br>

            media = (nota1 + nota2) / 2<br><br>

            Escreva media
        </div>

        <p>
            Se o usuário informar:
        </p>

        <div class="codigo">
            nota1 = 8<br>
            nota2 = 6
        </div>

        <p>O processamento será:</p>

        <div class="codigo">
            media = (8 + 6) / 2<br>
            media = 7
        </div>

        <p>E a saída será:</p>

        <div class="codigo">
            7
        </div>

    </div>
</div>


<!-- ETAPA 13 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Interpretando o fluxo"></span>

        <h2>Identificando cada parte do algoritmo</h2>

        <p>Observe novamente:</p>

        <div class="codigo">
            Leia preco<br>
            Leia quantidade<br><br>

            total = preco * quantidade<br><br>

            Escreva total
        </div>

        <div class="grid-exemplos">

            <div class="mini-card">
                <strong>Entrada</strong>
                <p>
                    Leia preco<br>
                    Leia quantidade
                </p>
            </div>

            <div class="mini-card">
                <strong>Processamento</strong>
                <p>
                    total = preco * quantidade
                </p>
            </div>

            <div class="mini-card">
                <strong>Saída</strong>
                <p>
                    Escreva total
                </p>
            </div>

        </div>

        <div class="dica">
            Ao analisar um algoritmo, tente identificar:
            <strong>o que entra, o que é feito e o que sai.</strong>
        </div>

    </div>
</div>


<!-- ETAPA 14 -->
<div class="etapa">
    <div class="edu-card">

        <span data-titulo-etapa="Revisão e conclusão"></span>

        <h2>Você concluiu Entrada e Saída de Dados!</h2>

        <p>
            Agora seus algoritmos não precisam trabalhar apenas
            com valores definidos previamente. Eles já podem
            receber informações e apresentar resultados.
        </p>

        <div class="resumo">

            <ul>
                <li>
                    <strong>Entrada:</strong>
                    informação recebida pelo programa.
                </li>

                <li>
                    <strong>Leia:</strong>
                    representa a entrada de um valor nos nossos algoritmos.
                </li>

                <li>
                    <strong>Variável:</strong>
                    pode armazenar o valor recebido.
                </li>

                <li>
                    <strong>Processamento:</strong>
                    utiliza ou transforma os dados.
                </li>

                <li>
                    <strong>Saída:</strong>
                    informação apresentada pelo programa.
                </li>

                <li>
                    <strong>Escreva:</strong>
                    representa a apresentação de uma informação.
                </li>
            </ul>

        </div>

        <div class="dica">
            <strong>Próximo passo:</strong><br>
            Nas atividades você irá identificar entradas,
            saídas e resultados de pequenos algoritmos.
            Depois aprenderemos como fazer um algoritmo
            escolher diferentes caminhos utilizando
            estruturas condicionais.
        </div>

    </div>
</div>