<?php
include "conexao.php";

$paciente       = $_POST['paciente'];
$profissional   = $_POST['profissional'];
$especialidade  = $_POST['especialidade'];
$procedimento   = $_POST['procedimento'];
$data           = $_POST['data'];
$descricao      = $_POST['descricao'];

$status = 'PENDENTE';
$autopacvisu = 0; // obrigatório no seu banco (inteiro)

$sql = $conexao->prepare("
    INSERT INTO PRONTUARIO_TEMPORARIO
    (ID_PACIENTE, ID_PROFISSIO, ID_ESPEC, ID_PROCED, DATAPROCED, DESCRPRONTU, STATUS_APROVACAO, AUTOPACVISU)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$sql->bind_param(
    "iiiisssi",
    $paciente,
    $profissional,
    $especialidade,
    $procedimento,
    $data,
    $descricao,
    $status,
    $autopacvisu
);

if ($sql->execute()) {
    echo "<script>
        alert('Prontuário enviado para aprovação do supervisor!');
        window.location='index.php';
    </script>";
} else {
    echo "Erro ao salvar: " . $sql->error;
}

$sql->close();
$conexao->close();
?>
