<?php
include "conexao.php";

$id = $_POST['id'];
$motivo = $_POST['motivo'];

$conexao->query("
    UPDATE PRONTUARIO_TEMPORARIO
    SET 
        STATUS_APROVACAO = 'REPROVADO',
        MOTIVO_REPROVACAO = '$motivo',
        DATA_DECISAO = NOW()
    WHERE IDPRONTU_TEMP = $id
");

header("Location: supervisor.php");
exit;
