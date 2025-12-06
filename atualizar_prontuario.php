<?php
include "conexao.php";

if (!isset($_POST['id'])) {
    echo "<script>alert('ID do prontuário não recebido!'); window.location='listar_prontuarios.php';</script>";
    exit;
}

$id = intval($_POST['id']);
$paciente = intval($_POST['paciente']);
$profissional = intval($_POST['profissional']);
$especialidade = intval($_POST['especialidade']);
$procedimento = intval($_POST['procedimento']);
$data = $_POST['data'];
$descricao = $_POST['descricao'];

$sql = $conexao->prepare("
    UPDATE PRONTUARIO 
    SET 
        ID_PACIENTE = ?, 
        ID_PROFISSIO = ?, 
        ID_ESPEC = ?, 
        ID_PROCED = ?, 
        DATAPROCED = ?, 
        DESCRPRONTU = ?
    WHERE IDPRONTU = ?
");

$sql->bind_param(
    "iiiissi",
    $paciente,
    $profissional,
    $especialidade,
    $procedimento,
    $data,
    $descricao,
    $id
);

if ($sql->execute()) {
    echo "<script>alert('Prontuário atualizado com sucesso!'); window.location='listar_prontuarios.php';</script>";
} else {
    echo "<script>alert('Erro ao atualizar: " . addslashes($sql->error) . "'); window.location='listar_prontuarios.php';</script>";
}

$sql->close();
$conexao->close();
?>
