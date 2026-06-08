<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 1</title>
</head>
<body>
    
    <?php

        require_once("Livro.php");

        $livro = new Livro();

        $livro->setTitulo("Crepúsculo");
        $livro->setAutor("Stephenie Meyer");
        $livro->setPreco(59.99);

        // Teste de validação
        $livro->setPreco(-10);

        echo $livro->exibir();

    ?>

</body>
</html>