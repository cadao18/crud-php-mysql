<?php
include 'conexao.php';
$id = $_POST['id'];
$nome = $_POST['nome'];
$email = $_POST['email'];
$curso = $_POST['curso'];
$telefone = $_POST['telefone'];
$sql = "UPDATE alunos
SET
nome='$nome',
email='$email',
curso='$curso'
telefone='$telefone'
WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
header('Location: index.php');
} else {
echo "Erro ao atualizar";
}
?>
