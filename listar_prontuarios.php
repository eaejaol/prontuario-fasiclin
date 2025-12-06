<?php
include "conexao.php";

$sql = $conexao->query("
SELECT 
    P.IDPRONTU,

    -- NOME DO PACIENTE
    PES.NOMEPESSOA AS PACIENTE,

    -- NOME DO PROFISSIONAL
    PESP.NOMEPESSOA AS PROFISSIONAL,

    E.DESCESPEC AS ESPECIALIDADE,
    PR.DESCRPROC AS PROCEDIMENTO,
    P.DATAPROCED,
    P.DESCRPRONTU

FROM PRONTUARIO P

-- PACIENTE
INNER JOIN PACIENTE PA 
    ON PA.IDPACIENTE = P.ID_PACIENTE
INNER JOIN PESSOAFIS PF
    ON PF.ID_DOCUMENTO = PA.ID_DOCUMENTO
INNER JOIN PESSOA PES
    ON PES.IDPESSOA = PF.ID_PESSOA

-- PROFISSIONAL
INNER JOIN PROFISSIONAL PRO
    ON PRO.IDPROFISSIO = P.ID_PROFISSIO
INNER JOIN PESSOAFIS PFF
    ON PFF.ID_DOCUMENTO = PRO.ID_DOCUMENTO
INNER JOIN PESSOA PESP
    ON PESP.IDPESSOA = PFF.ID_PESSOA

-- ESPECIALIDADE E PROCEDIMENTO
INNER JOIN ESPECIALIDADE E 
    ON E.IDESPEC = P.ID_ESPEC
INNER JOIN PROCEDIMENTO PR
    ON PR.IDPROCED = P.ID_PROCED

ORDER BY P.IDPRONTU DESC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Prontuários Registrados</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f7f9ff;
        }
        .titulo {
            text-align: center;
            margin-top: 30px;
            font-size: 30px;
            font-weight: bold;
            color: #0d47a1;
        }
        table th {
            background: #0d47a1;
            color: white;
            text-align: center;
        }
        table td {
            vertical-align: middle;
        }
        .btn-voltar {
            margin: 20px;
        }
        .card {
            padding: 20px;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="index.php" class="btn btn-secondary btn-voltar">⬅ Voltar ao Menu</a>

    <h2 class="titulo">📋 Prontuários Registrados</h2>

    <div class="card shadow">

        <table class="table table-striped table-hover text-center">
            <thead>
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Profissional</th>
                <th>Especialidade</th>
                <th>Procedimento</th>
                <th>Data</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
            </thead>

            <tbody>
            <?php while ($row = $sql->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['IDPRONTU'] ?></td>
                    <td><?= $row['PACIENTE'] ?></td>
                    <td><?= $row['PROFISSIONAL'] ?></td>
                    <td><?= $row['ESPECIALIDADE'] ?></td>
                    <td><?= $row['PROCEDIMENTO'] ?></td>
                    <td><?= $row['DATAPROCED'] ?></td>
                    <td><?= $row['DESCRPRONTU'] ?></td>

                    <<td>
    <span class="text-success fw-bold">Aprovado</span>
</td>

                </tr>
            <?php }
             ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
