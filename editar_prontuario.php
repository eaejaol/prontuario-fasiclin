<?php
include "conexao.php";

$id = intval($_GET['id']);

// Buscar dados do prontuário
$sql = $conexao->query("
    SELECT 
        IDPRONTU,
        ID_PACIENTE,
        ID_PROFISSIO,
        ID_ESPEC,
        ID_PROCED,
        DATAPROCED,
        DESCRPRONTU
    FROM PRONTUARIO
    WHERE IDPRONTU = $id
");
$prontuario = $sql->fetch_assoc();


// Lista de pacientes
$pacientes = $conexao->query("
    SELECT 
        PA.IDPACIENTE,
        PES.NOMEPESSOA
    FROM PACIENTE PA
    INNER JOIN PESSOAFIS PF ON PF.ID_DOCUMENTO = PA.ID_DOCUMENTO
    INNER JOIN PESSOA PES ON PES.IDPESSOA = PF.ID_PESSOA
    ORDER BY PES.NOMEPESSOA
");


// Lista de profissionais
$profissionais = $conexao->query("
    SELECT 
        PRO.IDPROFISSIO,
        PES.NOMEPESSOA
    FROM PROFISSIONAL PRO
    INNER JOIN PESSOAFIS PF ON PF.ID_DOCUMENTO = PRO.ID_DOCUMENTO
    INNER JOIN PESSOA PES ON PES.IDPESSOA = PF.ID_PESSOA
    ORDER BY PES.NOMEPESSOA
");


// Especialidades
$especialidades = $conexao->query("
    SELECT IDESPEC, DESCESPEC
    FROM ESPECIALIDADE
    ORDER BY DESCESPEC
");


// Procedimentos
$procedimentos = $conexao->query("
    SELECT IDPROCED, DESCRPROC
    FROM PROCEDIMENTO
    ORDER BY DESCRPROC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Prontuário</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }

    header {
        background: #0055a5;
        color: white;
        padding: 25px;
        text-align: center;
        box-shadow: 0 2px 4px #0003;
    }

    h1 {
        margin: 0;
        font-size: 28px;
    }

    .container {
        width: 80%;
        max-width: 900px;
        margin: 30px auto;
    }

    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 15px;
    }

    .btn-secundario {
        background: #ccc;
        color: #222;
    }

    .btn-primario {
        background: #0055a5;
        color: white;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-primario:hover {
        background: #003f7a;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 6px #0002;
    }

    h2 {
        text-align: center;
        color: #0055a5;
    }

    form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-grupo {
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: bold;
        margin-bottom: 5px;
    }

    select, input, textarea {
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 6px;
    }

    textarea {
        height: 120px;
        resize: none;
    }

    button {
        grid-column: span 2;
        padding: 15px;
        font-size: 16px;
        border-radius: 8px;
    }
</style>

</head>
<body>

<header>
    <h1>Editar Prontuário</h1>
</header>

<div class="container">

    <a href="listar_prontuarios.php" class="btn btn-secundario">⬅ Voltar</a>

    <div class="card">

        <h2>Alterar informações</h2>

        <form method="POST" action="atualizar_prontuario.php">

            <input type="hidden" name="id" value="<?= $prontuario['IDPRONTU'] ?>">

            <div class="form-grupo">
                <label>Paciente:</label>
                <select name="paciente" required>
                    <?php while($row = $pacientes->fetch_assoc()) { ?>
                        <option value="<?= $row['IDPACIENTE'] ?>"
                            <?= ($row['IDPACIENTE'] == $prontuario['ID_PACIENTE']) ? 'selected' : '' ?>>
                            <?= $row['NOMEPESSOA'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Profissional:</label>
                <select name="profissional" required>
                    <?php while($row = $profissionais->fetch_assoc()) { ?>
                        <option value="<?= $row['IDPROFISSIO'] ?>"
                            <?= ($row['IDPROFISSIO'] == $prontuario['ID_PROFISSIO']) ? 'selected' : '' ?>>
                            <?= $row['NOMEPESSOA'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Especialidade:</label>
                <select name="especialidade" required>
                    <?php while($row = $especialidades->fetch_assoc()) { ?>
                        <option value="<?= $row['IDESPEC'] ?>"
                            <?= ($row['IDESPEC'] == $prontuario['ID_ESPEC']) ? 'selected' : '' ?>>
                            <?= $row['DESCESPEC'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Procedimento:</label>
                <select name="procedimento" required>
                    <?php while($row = $procedimentos->fetch_assoc()) { ?>
                        <option value="<?= $row['IDPROCED'] ?>"
                            <?= ($row['IDPROCED'] == $prontuario['ID_PROCED']) ? 'selected' : '' ?>>
                            <?= $row['DESCRPROC'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Data:</label>
                <input type="date" name="data" value="<?= $prontuario['DATAPROCED'] ?>" required>
            </div>

            <div class="form-grupo" style="grid-column: span 2;">
                <label>Descrição:</label>
                <textarea name="descricao" required><?= $prontuario['DESCRPRONTU'] ?></textarea>
            </div>

            <button class="btn-primario" type="submit">Salvar Alterações</button>

        </form>

    </div>
</div>

</body>
</html>
