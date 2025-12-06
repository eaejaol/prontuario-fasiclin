<?php
include "conexao.php";

// Verifica se o ID veio pela URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID do prontuário não informado!'); window.location.href='listar_prontuarios.php';</script>";
    exit;
}

$id = intval($_GET['id']); // impede SQL Injection

// Prepara a query
$sql = $conexao->prepare("DELETE FROM PRONTUARIO WHERE IDPRONTU = ?");
$sql->bind_param("i", $id);

// Executa
if ($sql->execute()) {
    echo "
    <script>
        alert('Prontuário deletado com sucesso!');
        window.location.href = 'listar_prontuarios.php';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Erro ao deletar: " . addslashes($sql->error) . "');
        window.location.href = 'listar_prontuarios.php';
    </script>
    ";
}

// Fecha
$sql->close();
$conexao->close();
?>

