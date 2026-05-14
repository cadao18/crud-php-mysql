<?php
include 'conexao.php';
$id = $_GET['id'];
$sql = "SELECT * FROM alunos WHERE id = $id";
$resultado = $conexao->query($sql);
$dados = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
<h1>Editar Aluno</h1>
<form action="atualizar.php" method="POST">
<input type="hidden" name="id" value="<?= $dados['id'] ?>">
<input type="text" name="nome" value="<?= $dados['nome'] ?>">
<input type="email" name="email" value="<?= $dados['email'] ?>">
<input type="text" name="curso" value="<?= $dados['curso'] ?>">
<input type="text" name="telefone" value="<?= $dados['telefone'] ?>">
<button type="submit">Atualizar</button>
</form>
</div>
</body>
</html>
