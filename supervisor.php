<?php
include "conexao.php";

$sql = $conexao->query("
SELECT 
    PT.IDPRONTU_TEMP,

    -- NOME DO PACIENTE
    PES.NOMEPESSOA AS PACIENTE,

    -- NOME DO PROFISSIONAL
    PESP.NOMEPESSOA AS PROFISSIONAL,

    E.DESCESPEC AS ESPECIALIDADE,
    PR.DESCRPROC AS PROCEDIMENTO,
    PT.DATAPROCED,
    PT.DESCRPRONTU

FROM PRONTUARIO_TEMPORARIO PT

-- PACIENTE
INNER JOIN PACIENTE PA 
    ON PA.IDPACIENTE = PT.ID_PACIENTE
INNER JOIN PESSOAFIS PF
    ON PF.ID_DOCUMENTO = PA.ID_DOCUMENTO
INNER JOIN PESSOA PES
    ON PES.IDPESSOA = PF.ID_PESSOA

-- PROFISSIONAL
INNER JOIN PROFISSIONAL PRO
    ON PRO.IDPROFISSIO = PT.ID_PROFISSIO
INNER JOIN PESSOAFIS PFF
    ON PFF.ID_DOCUMENTO = PRO.ID_DOCUMENTO
INNER JOIN PESSOA PESP
    ON PESP.IDPESSOA = PFF.ID_PESSOA

-- ESPECIALIDADE E PROCEDIMENTO
INNER JOIN ESPECIALIDADE E 
    ON E.IDESPEC = PT.ID_ESPEC
INNER JOIN PROCEDIMENTO PR
    ON PR.IDPROCED = PT.ID_PROCED

WHERE PT.STATUS_APROVACAO = 'PENDENTE'

ORDER BY PT.IDPRONTU_TEMP DESC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Supervisor - Prontuários Pendentes</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container">

    <a href="index.php" class="btn btn-secondary mt-3">⬅ Voltar ao Menu</a>

    <h2 class="text-center text-primary mt-4 mb-4">📋 Prontuários Temporários - Pendentes</h2>

    <div class="card shadow p-3">

        <table class="table table-striped table-hover text-center">
            <thead class="table-primary">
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
                    <td><?= $row['IDPRONTU_TEMP'] ?></td>
                    <td><?= $row['PACIENTE'] ?></td>
                    <td><?= $row['PROFISSIONAL'] ?></td>
                    <td><?= $row['ESPECIALIDADE'] ?></td>
                    <td><?= $row['PROCEDIMENTO'] ?></td>
                    <td><?= $row['DATAPROCED'] ?></td>
                    <td><?= $row['DESCRPRONTU'] ?></td>

                    <td>
                        <a href="aprovar_prontuario.php?id=<?= $row['IDPRONTU_TEMP'] ?>" class="btn btn-success btn-sm">✅ Aprovar</a>
                        <a href="justificativa_reprovar.php?id=<?= $row['IDPRONTU_TEMP'] ?>" class="btn btn-danger btn-sm">❌ Reprovar</a>

                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>

    </div>

</div>

</body>
</html>
