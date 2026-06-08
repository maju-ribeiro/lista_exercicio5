<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 5</title>
</head>
<body>
    
    <?php
        require_once("Produto.php");

        $produto = new Produto();

        $produto->setNome("Mouse Gamer");
        $produto->setPreco(149.90);
        $produto->setEstoque(25);

        // Teste de validação
        $produto->setEstoque(-5);

        echo $produto->exibir();
    ?>


</body>
</html>