<?php

session_start();
require "../config/conexao.php";

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

$professor_id = (int) $_SESSION['id'];

/*
|--------------------------------------------------------------------------
| VALIDAR DADOS RECEBIDOS
|--------------------------------------------------------------------------
*/

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$modulo_id = isset($_POST['modulo_id']) ? (int) $_POST['modulo_id'] : 0;
$turma_id = isset($_POST['turma_id']) ? (int) $_POST['turma_id'] : 0;

$titulo = trim($_POST['titulo'] ?? '');
$tipo = trim($_POST['tipo'] ?? '');

$tiposPermitidos = ['texto', 'video', 'pdf'];

if (
    $id <= 0 ||
    $modulo_id <= 0 ||
    $turma_id <= 0 ||
    $titulo === '' ||
    !in_array($tipo, $tiposPermitidos, true)
) {
    die("Dados inválidos.");
}


/*
|--------------------------------------------------------------------------
| VERIFICAR SE A TURMA PERTENCE AO PROFESSOR
|--------------------------------------------------------------------------
*/

$stmtTurma = $conn->prepare("
    SELECT id
    FROM turma
    WHERE id = ?
      AND professor_id = ?
    LIMIT 1
");

$stmtTurma->bind_param(
    "ii",
    $turma_id,
    $professor_id
);

$stmtTurma->execute();

$resultTurma = $stmtTurma->get_result();

if ($resultTurma->num_rows === 0) {
    die("Turma inválida.");
}


/*
|--------------------------------------------------------------------------
| BUSCAR CONTEÚDO ATUAL
|--------------------------------------------------------------------------
| Também impede que um professor edite conteúdo de outro professor.
*/

$stmtAtual = $conn->prepare("
    SELECT
        c.id,
        c.arquivo,
        c.tipo
    FROM conteudo_modulo c
    INNER JOIN turma t
        ON t.id = c.turma_id
    WHERE c.id = ?
      AND t.professor_id = ?
    LIMIT 1
");

$stmtAtual->bind_param(
    "ii",
    $id,
    $professor_id
);

$stmtAtual->execute();

$resultAtual = $stmtAtual->get_result();
$conteudoAtual = $resultAtual->fetch_assoc();

if (!$conteudoAtual) {
    die("Conteúdo não encontrado ou acesso não autorizado.");
}


/*
|--------------------------------------------------------------------------
| VALORES INICIAIS
|--------------------------------------------------------------------------
*/

$texto = null;
$arquivo = null;


/*
|--------------------------------------------------------------------------
| TIPO: TEXTO
|--------------------------------------------------------------------------
*/

if ($tipo === 'texto') {

    $texto = trim($_POST['texto'] ?? '');

    if ($texto === '') {
        die("Digite o conteúdo do material.");
    }

    $arquivo = null;
}


/*
|--------------------------------------------------------------------------
| TIPO: VÍDEO
|--------------------------------------------------------------------------
*/

if ($tipo === 'video') {

    $texto = null;

    $arquivo = trim($_POST['arquivo_video'] ?? '');

    if ($arquivo === '') {
        die("Informe o link do vídeo.");
    }

    /*
     * Aceitamos apenas URLs válidas.
     */
    if (!filter_var($arquivo, FILTER_VALIDATE_URL)) {
        die("O link do vídeo é inválido.");
    }
}


/*
|--------------------------------------------------------------------------
| TIPO: PDF
|--------------------------------------------------------------------------
*/

if ($tipo === 'pdf') {

    $texto = null;

    /*
     * Se o conteúdo já era PDF, começamos mantendo
     * o arquivo existente.
     */
    if (
        $conteudoAtual['tipo'] === 'pdf' &&
        !empty($conteudoAtual['arquivo'])
    ) {
        $arquivo = $conteudoAtual['arquivo'];
    }

    /*
     * Verifica se um novo PDF foi enviado.
     */
    if (
        isset($_FILES['arquivo_pdf']) &&
        $_FILES['arquivo_pdf']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['arquivo_pdf']['error'] !== UPLOAD_ERR_OK) {
            die("Erro ao enviar o arquivo PDF.");
        }

        /*
         * Limite: 10 MB
         */
        $tamanhoMaximo = 10 * 1024 * 1024;

        if ($_FILES['arquivo_pdf']['size'] > $tamanhoMaximo) {
            die("O PDF deve possuir no máximo 10 MB.");
        }

        /*
         * Verificar MIME real do arquivo.
         */
        $finfo = new finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->file(
            $_FILES['arquivo_pdf']['tmp_name']
        );

        if ($mime !== 'application/pdf') {
            die("O arquivo enviado precisa ser um PDF.");
        }

        /*
         * Pasta de uploads.
         */
        $pastaFisica = dirname(__DIR__) . "/uploads/conteudos/";

        if (!is_dir($pastaFisica)) {

            if (!mkdir($pastaFisica, 0775, true)) {
                die("Não foi possível criar a pasta de uploads.");
            }
        }

        /*
         * Gerar nome seguro e único.
         */
        $nomeArquivo =
            "material_" .
            $professor_id . "_" .
            time() . "_" .
            bin2hex(random_bytes(4)) .
            ".pdf";

        $destinoFisico = $pastaFisica . $nomeArquivo;

        if (!move_uploaded_file(
            $_FILES['arquivo_pdf']['tmp_name'],
            $destinoFisico
        )) {
            die("Não foi possível salvar o PDF.");
        }

        /*
         * Caminho armazenado no banco.
         *
         * Mantém o formato relativo para ser utilizado
         * posteriormente pela plataforma.
         */
        $arquivo = "../uploads/conteudos/" . $nomeArquivo;
    }

    /*
     * Se mudou de Texto/Vídeo para PDF, obrigatoriamente
     * precisa selecionar um PDF.
     */
    if (empty($arquivo)) {
        die("Selecione um arquivo PDF.");
    }
}


/*
|--------------------------------------------------------------------------
| ATUALIZAR CONTEÚDO
|--------------------------------------------------------------------------
*/

$sql = "
    UPDATE conteudo_modulo
    SET
        turma_id = ?,
        titulo = ?,
        tipo = ?,
        texto = ?,
        arquivo = ?
    WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "issssi",
    $turma_id,
    $titulo,
    $tipo,
    $texto,
    $arquivo,
    $id
);


/*
|--------------------------------------------------------------------------
| SALVAR
|--------------------------------------------------------------------------
*/

if ($stmt->execute()) {

    header(
        "Location: ../professor/gerenciar_conteudo.php?modulo=" .
        $modulo_id
    );

    exit();
}

echo "Erro ao atualizar conteúdo.";

?>