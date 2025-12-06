<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Prontuário FasiClin</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f4f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background: #4a69bd;
            padding: 25px;
            text-align: center;
            color: white;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
        }

        h1 {
            margin: 0;
            font-size: 32px;
            letter-spacing: 1px;
        }

        .descricao {
            text-align: center;
            font-size: 18px;
            margin-top: 20px;
            color: #666;
        }

        .container {
            text-align: center;
            margin-top: 40px;
        }

        .titulo-menu {
            font-size: 26px;
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            display: inline-block;
            background: #4a69bd;
            color: white;
            padding: 12px 22px;
            margin: 10px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 18px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1e3799;
            transform: scale(1.05);
        }
    </style>

</head>
<body>

<header>
    <h1>Prontuário FasiClin</h1>
</header>

<p class="descricao">Sistema de registro integrado aos bancos oficiais</p>

<div class="container">

    <div class="titulo-menu">Menu Principal</div>

    <a href="cadastrar_prontuario.php" class="btn">Cadastrar Prontuário</a>
    <a href="listar_prontuarios.php" class="btn">Listar Prontuários</a>

</div>

</body>
</html>
