<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    die("ID não recebido.");
}

$id = $_GET['id'];

// Aqui você pode colocar um motivo simples automático
$motivo = "Reprovado pelo supervisor para correção";

// Atualizar o status para REPROVADO
$sqlUpdate = "UPDATE PRONTUARIO_TEMPORARIO 
SET STATUS_APROVACAO = 'REPROVADO',
    MOTIVO_REPROVACAO = '$motivo',
    DATA_DECISAO = NOW()
WHERE IDPRONTU_TEMP = $id";

if (!$conexao->query($sqlUpdate)) {
    die("Erro ao reprovar: " . $conexao->error);
}

// Voltar para a tela do supervisor
header("Location: supervisor.php");
exit;
