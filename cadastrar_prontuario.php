<?php
include "conexao.php";

// --------- PACIENTES ----------
$pacientes = $conexao->query("
    SELECT 
        PA.IDPACIENTE,
        PES.NOMEPESSOA
    FROM PACIENTE PA
    INNER JOIN PESSOAFIS PF 
        ON PF.ID_DOCUMENTO = PA.ID_DOCUMENTO
    INNER JOIN PESSOA PES 
        ON PES.IDPESSOA = PF.ID_PESSOA
    ORDER BY PES.NOMEPESSOA
");

// --------- PROFISSIONAIS ----------
$profissionais = $conexao->query("
    SELECT 
        PRO.IDPROFISSIO,
        PES.NOMEPESSOA
    FROM PROFISSIONAL PRO
    INNER JOIN PESSOAFIS PF 
        ON PF.ID_DOCUMENTO = PRO.ID_DOCUMENTO
    INNER JOIN PESSOA PES 
        ON PES.IDPESSOA = PF.ID_PESSOA
    ORDER BY PES.NOMEPESSOA
");

// --------- ESPECIALIDADES ----------
$especialidades = $conexao->query("
    SELECT IDESPEC, DESCESPEC 
    FROM ESPECIALIDADE
    ORDER BY DESCESPEC
");

// --------- PROCEDIMENTOS ----------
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
<title>Cadastrar Prontuário</title>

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

    header h1 {
        margin: 0;
        font-size: 28px;
    }

    header p {
        margin: 2px 0 0;
        opacity: .9;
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
    <h1>Prontuário FasiClin</h1>
    <p>Novo registro de prontuário</p>
</header>

<div class="container">

    <a href="index.php" class="btn btn-secundario">⬅ Voltar ao Menu</a>

    <div class="card">
        <h2>Cadastrar Prontuário</h2>

        <form action="salvar_prontuario.php" method="POST">

            <div class="form-grupo">
                <label>Paciente:</label>
                <select name="paciente" required>
                    <option value="">Selecione</option>
                    <?php while($p = $pacientes->fetch_assoc()) { ?>
                        <option value="<?= $p['IDPACIENTE'] ?>">
                            <?= $p['NOMEPESSOA'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Profissional:</label>
                <select name="profissional" required>
                    <option value="">Selecione</option>
                    <?php while($pr = $profissionais->fetch_assoc()) { ?>
                        <option value="<?= $pr['IDPROFISSIO'] ?>">
                            <?= $pr['NOMEPESSOA'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Especialidade:</label>
                <select name="especialidade" required>
                    <option value="">Selecione</option>
                    <?php while($e = $especialidades->fetch_assoc()) { ?>
                        <option value="<?= $e['IDESPEC'] ?>">
                            <?= $e['DESCESPEC'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Procedimento:</label>
                <select name="procedimento" required>
                    <option value="">Selecione</option>
                    <?php while($pc = $procedimentos->fetch_assoc()) { ?>
                        <option value="<?= $pc['IDPROCED'] ?>">
                            <?= $pc['DESCRPROC'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-grupo">
                <label>Data do Procedimento:</label>
                <input type="date" name="data" required>
            </div>

            <div class="form-grupo" style="grid-column: span 2;">
                <label>Descrição do prontuário:</label>
                <textarea name="descricao" required></textarea>
            </div>

            <button type="submit" class="btn btn-primario">Salvar Prontuário</button>

        </form>

    </div>
</div>

</body>
</html>
