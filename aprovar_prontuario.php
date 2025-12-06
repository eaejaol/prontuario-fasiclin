<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    die("ID não recebido.");
}

$id = $_GET['id'];

/* BUSCAR NO TEMPORÁRIO */
$busca = $conexao->query("
    SELECT * 
    FROM PRONTUARIO_TEMPORARIO 
    WHERE IDPRONTU_TEMP = $id
");

if ($busca->num_rows == 0) {
    die("Registro não encontrado.");
}

$dados = $busca->fetch_assoc();

/* INSERIR NO PRONTUÁRIO PRINCIPAL */
$sql = $conexao->prepare("
    INSERT INTO PRONTUARIO 
    (ID_PACIENTE, ID_PROFISSIO, ID_ESPEC, ID_PROCED, DATAPROCED, DESCRPRONTU, AUTOPACVISU)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$autopacvisu = 0;

$sql->bind_param(
    "iiiissi",
    $dados['ID_PACIENTE'],
    $dados['ID_PROFISSIO'],
    $dados['ID_ESPEC'],
    $dados['ID_PROCED'],
    $dados['DATAPROCED'],
    $dados['DESCRPRONTU'],
    $autopacvisu
);

$sql->execute();

/* ATUALIZA STATUS */
$conexao->query("
    UPDATE PRONTUARIO_TEMPORARIO 
    SET STATUS_APROVACAO = 'APROVADO',
        DATA_DECISAO = NOW()
    WHERE IDPRONTU_TEMP = $id
");

/* REMOVE DO TEMP */
$conexao->query("
    DELETE FROM PRONTUARIO_TEMPORARIO 
    WHERE IDPRONTU_TEMP = $id
");

header("Location: supervisor.php");
exit;
