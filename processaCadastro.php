<?php

$nome = $_POST["nome"];
$idade = $_POST["idade"];
$profissao = $_POST["profissao"];
$salario = $_POST["salario"];
$experiencia = $_POST["experiencia"];

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro Realizado</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h1>Cadastro realizado!</h1>

        <div class="dados">

            <strong>Nome completo:</strong><br>

            <?php
                echo htmlspecialchars($nome);
            ?>

        </div>

        <div class="dados">

            <strong>Idade:</strong><br>

            <?php
                echo htmlspecialchars($idade);
            ?>

            anos

        </div>

        <div class="dados">

            <strong>Profissão:</strong><br>

            <?php
                echo htmlspecialchars($profissao);
            ?>

        </div>

        <div class="dados">

            <strong>Salário pretendido:</strong><br>

            R$

            <?php
                echo number_format($salario, 2, ',', '.');
            ?>

        </div>

        <div class="dados">

            <strong>Experiência anterior:</strong>

            <br><br>

            <div class="experiencia">

                <?php
                    echo nl2br(htmlspecialchars($experiencia));
                ?>

            </div>

        </div>

        <a href="cadastro.html" class="voltar">
            Voltar para o cadastro
        </a>

    </div>

</body>

</html>