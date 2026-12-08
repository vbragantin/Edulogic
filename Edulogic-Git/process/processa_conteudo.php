<?php
session_start();

require "../config/conexao.php";

// =====================================================
// VERIFICAÇÃO DE ACESSO
// =====================================================

if (!isset($_SESSION['id']) || $_SESSION['tipo'] !== 'professor') {
    header("Location: ../auth/login.php");
    exit();
}

$professor_id = (int) $_SESSION['id'];

// =====================================================
// DADOS DO FORMULÁRIO
// =====================================================

$modulo_id = isset($_POST['modulo_id']) ? (int) $_POST['modulo_id'] : 0;
$turma_id  = isset($_POST['turma_id']) ? (int) $_POST['turma_id'] : 0;
$titulo    = trim($_POST['titulo'] ?? '');
$tipo      = $_POST['tipo'] ?? '';

$arquivo = null;
$texto   = null;

// =====================================================
// VALIDAÇÕES BÁSICAS
// =====================================================

if ($modulo_id <= 0 || $turma_id <= 0 || $titulo === '' || $tipo === '') {
    die("Dados obrigatórios não informados.");
}

// =====================================================
// VERIFICA SE O MÓDULO EXISTE
// =====================================================

$stmtModulo = $conn->prepare("
    SELECT id
    FROM modulo
    WHERE id = ?
");

$stmtModulo->bind_param("i", $modulo_id);
$stmtModulo->execute();

$resultModulo = $stmtModulo->get_result();

if ($resultModulo->num_rows === 0) {
    die("Módulo não encontrado.");
}

$stmtModulo->close();

// =====================================================
// VERIFICA SE A TURMA PERTENCE AO PROFESSOR LOGADO
// =====================================================

$stmtTurma = $conn->prepare("
    SELECT id
    FROM turma
    WHERE id = ?
      AND professor_id = ?
");

$stmtTurma->bind_param("ii", $turma_id, $professor_id);
$stmtTurma->execute();

$resultTurma = $stmtTurma->get_result();

if ($resultTurma->num_rows === 0) {
    die("Turma inválida ou não pertence ao professor.");
}

$stmtTurma->close();

// =====================================================
// PDF
// =====================================================

if ($tipo === "pdf") {

    if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
        die("Erro no upload do PDF.");
    }

    // Verifica extensão
    $nomeOriginal = $_FILES['arquivo']['name'];
    $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));

    if ($extensao !== 'pdf') {
        die("Apenas arquivos PDF são permitidos.");
    }

    // Limite de 10 MB
    if ($_FILES['arquivo']['size'] > 10 * 1024 * 1024) {
        die("O PDF não pode ter mais de 10 MB.");
    }

    // Nome único para evitar conflitos
    $nomeArquivo = uniqid('conteudo_', true) . '.pdf';

    // Caminho físico no servidor
    $pasta = __DIR__ . "/../uploads/conteudos/";

    // Cria a pasta se não existir
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $caminhoFisico = $pasta . $nomeArquivo;

    // Move o arquivo
    if (!move_uploaded_file($_FILES['arquivo']['tmp_name'], $caminhoFisico)) {
        die("Erro ao salvar o PDF no servidor.");
    }

    // Caminho salvo no banco
    $arquivo = "uploads/conteudos/" . $nomeArquivo;
}

// =====================================================
// VÍDEO
// =====================================================

elseif ($tipo === "video") {

    $arquivo = trim($_POST['link_video'] ?? '');

    if ($arquivo === '') {
        die("Informe o link do vídeo.");
    }
}

// =====================================================
// TEXTO
// =====================================================

elseif ($tipo === "texto") {

    $texto = trim($_POST['texto'] ?? '');

    if ($texto === '') {
        die("Informe o conteúdo do texto.");
    }
}

// =====================================================
// TIPO INVÁLIDO
// =====================================================

else {

    die("Tipo de conteúdo inválido.");
}

// =====================================================
// DEFINE A ORDEM DO CONTEÚDO
// =====================================================

$stmtOrdem = $conn->prepare("
    SELECT COALESCE(MAX(ordem), 0) + 1 AS proxima_ordem
    FROM conteudo_modulo
    WHERE modulo_id = ?
      AND turma_id = ?
");

$stmtOrdem->bind_param("ii", $modulo_id, $turma_id);
$stmtOrdem->execute();

$resultOrdem = $stmtOrdem->get_result();
$dadosOrdem = $resultOrdem->fetch_assoc();

$ordem = (int) $dadosOrdem['proxima_ordem'];

$stmtOrdem->close();

// =====================================================
// INSERE O CONTEÚDO
// =====================================================

$sql = "
    INSERT INTO conteudo_modulo
    (
        modulo_id,
        turma_id,
        titulo,
        tipo,
        arquivo,
        texto,
        ordem
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "iissssi",
    $modulo_id,
    $turma_id,
    $titulo,
    $tipo,
    $arquivo,
    $texto,
    $ordem
);

// =====================================================
// EXECUTA
// =====================================================

if ($stmt->execute()) {

    header(
        "Location: ../professor/gerenciar_conteudo.php?modulo="
        . $modulo_id
        . "&sucesso=1"
    );

    exit();

} else {

    echo "Erro ao salvar o conteúdo: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>