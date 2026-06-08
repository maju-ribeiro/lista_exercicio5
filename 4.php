<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 4</title>
</head>
<body>
    
    <?php
        require_once("Veiculo.php");

        $veiculo = new Veiculo();

        $veiculo->setMarca("Toyota");
        $veiculo->setModelo("Corolla");
        $veiculo->setAno(2024);

        // Teste de validação
        $veiculo->setAno(1500);

        echo $veiculo->exibir();
    ?>


</body>
</html>