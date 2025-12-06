<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    die("ID não recebido.");
}

$id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Justificativa da Reprovação</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3 class="text-danger text-center">❌ Reprovar Prontuário</h3>

    <form action="processar_reprova.php" method="POST" class="card p-4 mt-3 shadow">
        <input type="hidden" name="id" value="<?= $id ?>">

        <label class="mt-2"><b>Motivo da reprovação:</b></label>
        <textarea name="motivo" class="form-control mt-2" required></textarea>

        <div class="mt-3 text-center">
            <button type="submit" class="btn btn-danger">Confirmar Reprovação</button>
            <a href="supervisor.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>
