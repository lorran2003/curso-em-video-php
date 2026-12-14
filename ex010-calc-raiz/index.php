<?php 
    $number = $_GET["number"] ?? 0;
    $quadrada = (float) $number ** (1/2);
    $cubica = (float) $number ** (1/3);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="get">
        <h3>Informe um número</h3>
        <label for="number">Digite um número</label>
        <input type="number" name="number" id="" value="<?= $number ?>">
        <button type="submit">Calcular</button>
    </form>
    <section>
        <h3>Analisando o valor <strong><?= $number ?></strong></h3>
        <p>Sua raiz quadrada é <?= number_format($quadrada,3,",",".") ?></p>
        <p>Sua raiz cúbica é <?= number_format($cubica,3,",",".") ?></p>
    </section>
</body>
</html>