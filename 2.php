<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 2</title>
</head>
<body>
    
    <?php
        require_once("Aluno.php");

        $aluno = new Aluno();

        $aluno->setNome("Maria Oliveira");
        $aluno->setMatricula("20251234");
        $aluno->setNota(8.5);

        // Teste de validação
        $aluno->setNota(15);

        echo $aluno->exibir();
    ?>


</body>
</html>