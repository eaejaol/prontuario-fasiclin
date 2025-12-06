<?php
$host = "160.20.22.99"; // Servidor da faculdade
$porta = 3360;          // Porta DEV
$usuario = "aluno23";   // Seu usuário
$senha = "H3+ggUAl53I="; // Sua senha
$banco = "fasiclin";    // Nome do banco

$conexao = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conexao->connect_error) {
    die("Erro ao conectar: " . $conexao->connect_error);
}
?>
