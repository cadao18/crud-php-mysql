<?php include 'conexao.php'; ?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>CRUD PHP</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="container">
<h1>Cadastro de Alunos</h1>
<form action="cadastrar.php" method="POST">
<input type="text" name="nome" placeholder="Nome" required>
<input type="email" name="email" placeholder="E-mail" required>
<input type="text" name="curso" placeholder="Curso" required>
<input type="text" name="telefone" placeholder="telefone" required>
<button type="submit">Cadastrar</button>
</form>
<h2>Lista de Alunos</h2>
<table>
<tr>
<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Curso</th>
<th>Telefone</th>
<th>Ações</th>
</tr>
<?php

$sql = "SELECT * FROM alunos";
$resultado = $conexao->query($sql);
while($dados = $resultado->fetch_assoc()) {

echo "
<tr>
<td>{$dados['id']}</td>
<td>{$dados['nome']}</td>
<td>{$dados['email']}</td>
<td>{$dados['curso']}</td>
<td>{$dados['telefone']}</td>
<td>
<a href='editar.php?id={$dados['id']}'>Editar</a>
<a href='excluir.php?id={$dados['id']}'
onclick=\"return confirm('Deseja excluir este aluno?')\">
Excluir
</a>
</td>
</tr>
";
}
?>
</table>
</div>
</body>
</html>
