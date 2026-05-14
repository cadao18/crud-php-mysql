<?php
include 'conexao.php';
$nome = $_POST['nome'];
$email = $_POST['email'];
$curso = $_POST['curso'];
$telefone = $_POST['telefone'];
$sql = "INSERT INTO alunos(nome, email, curso, telefone)
VALUES ('$nome', '$email', '$curso', '$telefone')";
if ($conexao->query($sql) === TRUE) {
header('Location: index.php');
} else {
echo "Erro ao cadastrar";
}
?>
