<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 3</title>
</head>
<body>
    
    <?php
        require_once("Funcionario.php");

        $funcionario = new Funcionario();

        $funcionario->setNome("Carlos Silva");
        $funcionario->setCargo("Analista de Sistemas");
        $funcionario->setSalario(4500.00);

        // Teste de validação
        $funcionario->setSalario(-1000);

        echo $funcionario->exibir();
    ?>


</body>
</html>