# EduLogic — Plataforma Educacional de Lógica de Programação

O **EduLogic** é uma plataforma educacional desenvolvida como Trabalho de Conclusão de Curso em Engenharia da Computação. Seu objetivo é auxiliar o ensino e a aprendizagem de conceitos fundamentais de lógica de programação para estudantes do Ensino Médio.

A plataforma oferece uma trilha de aprendizagem organizada em módulos, atividades com correção automática e ferramentas para acompanhamento do desempenho dos alunos por professores.

## Demonstração

- **Plataforma:** https://edulogic.free.nf
- **Repositório:** [GitHub — EduLogic](https://github.com/SEU-USUARIO/edulogic)

## Funcionalidades

### Área do aluno
- Cadastro e autenticação de usuários.
- Acesso à trilha de aprendizagem com 11 módulos.
- Visualização dos conteúdos de cada módulo.
- Realização de atividades com correção automática.
- Feedback sobre as respostas.
- Acompanhamento do progresso e desempenho.
- Consulta às atividades concluídas.

### Área do professor
- Dashboard para acompanhamento das atividades.
- Criação e gerenciamento de turmas.
- Consulta aos alunos vinculados às turmas.
- Acompanhamento do progresso individual dos alunos.
- Gerenciamento de conteúdos complementares.
- Disponibilização de materiais de apoio.
- Relatórios de desempenho.

## Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e layout |
| JavaScript | Interatividade |
| PHP | Processamento e lógica do servidor |
| MySQL | Persistência dos dados |
| Chart.js | Visualização de indicadores e gráficos |

## Arquitetura

O EduLogic utiliza uma arquitetura cliente-servidor.

O frontend é responsável pela interface e interação com os usuários. O backend, desenvolvido em PHP, processa as requisições, gerencia sessões e executa as regras de negócio. O banco de dados MySQL armazena as informações dos usuários, turmas, módulos, atividades, conteúdos e resultados.

## Estrutura do projeto

```text
EduLogic/
├── aluno/
├── auth/
├── config/
├── css/
├── includes/
├── process/
├── professor/
├── .gitignore
└── index.html
```

## Configuração e execução local

1. Instale um ambiente de desenvolvimento PHP, como XAMPP.
2. Instale e inicie o MySQL.
3. Crie um banco de dados chamado `plataforma_tcc`.
4. Configure os dados de acesso ao banco em `config/conexao.php`, utilizando `config/conexao.example.php` como referência.
5. Coloque a pasta do projeto no diretório de hospedagem local do Apache, como `htdocs`.
6. Inicie o Apache e o MySQL pelo XAMPP.
7. Acesse o projeto pelo navegador.

**Observação:** a estrutura e o código do projeto estão disponíveis neste repositório. A configuração do banco de dados deve ser realizada separadamente, pois as credenciais reais não são disponibilizadas.

## Avaliação do projeto

O EduLogic foi apresentado e avaliado por cinco professores, obtendo média de **9,2/10**.

Essa avaliação considerou a proposta e os aspectos apresentados da plataforma. Não foi realizado um experimento com estudantes para medir diretamente os ganhos de aprendizagem.

## Autor

**Victor Hugo Bragantin**

Graduando em Engenharia da Computação — UNAERP.

---

Projeto desenvolvido como Trabalho de Conclusão de Curso.
