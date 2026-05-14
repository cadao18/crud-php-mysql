<?php
$servidor = "localhost";
$usuario = "root";
$senha = "1718";
$banco = "escola";
// Cria uma nova conexão com o banco de dados
// mysqli - classe do PHP para conectar com MySQL
$conexao = new mysqli($servidor, $usuario, $senha, $banco);
if ($conexao->connect_error) {
die("Erro de conexão: " . $conexao->connect_error);
}
?>
