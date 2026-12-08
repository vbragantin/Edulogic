<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>

<link rel="stylesheet" href="../css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

.oculto{
    display:none;
}

</style>

</head>

<body class="auth-body">

<div class="auth-container">

<h2>Cadastro</h2>

<form action="../process/processa_cadastro.php" method="POST">

<input
type="text"
name="nome"
placeholder="Nome completo"
required>

<input
type="email"
name="email"
placeholder="E-mail"
required>

<input
type="password"
id="senha"
name="senha"
placeholder="Senha"
required>

<input
type="password"
id="confirmar"
placeholder="Confirmar senha"
required>

<select id="tipo" name="tipo" required>

<option value="aluno">Aluno</option>

<option value="professor">Professor</option>

</select>

<div id="codigo-box">

<input
type="text"
name="codigo_turma"
placeholder="Código da turma (Ex.: A82BFD)"
style="text-transform:uppercase;">

</div>

<button class="botao-edulogic" type="submit">

Cadastrar

</button>

</form>

<p>

Já possui conta?

<a href="login.php">Fazer login</a>

</p>

</div>

<script>

const tipo=document.getElementById("tipo");
const codigo=document.getElementById("codigo-box");

function atualizar(){

    if(tipo.value==="professor"){

        codigo.classList.add("oculto");

    }else{

        codigo.classList.remove("oculto");

    }

}

tipo.addEventListener("change",atualizar);

atualizar();

document.querySelector("form").addEventListener("submit",function(e){

    if(document.getElementById("senha").value!==document.getElementById("confirmar").value){

        e.preventDefault();

        alert("As senhas não coincidem.");

    }

});

</script>

</body>
</html>