<?php
session_start();
require "../config/conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

// Buscar usuário pelo email
$sql = "SELECT * FROM usuario WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {

    $usuario = $resultado->fetch_assoc();

    // Verificar senha
    if (password_verify($senha, $usuario['senha'])) {

        // Criar sessão
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['tipo'] = $usuario['tipo'];
        $_SESSION['turma_id'] = $usuario['turma_id'] ?? null;

        // Redirecionar conforme tipo
        if ($usuario['tipo'] === "aluno") {
            header("Location: ../aluno/dashboard-aluno-v2.php");
        } else {
            header("Location: ../professor/dashboard-professor.php");
        }

        exit();

    } else {
        echo "Senha incorreta.";
    }

} else {
    echo "Usuário não encontrado.";
}

$stmt->close();
$conn->close();
?>
