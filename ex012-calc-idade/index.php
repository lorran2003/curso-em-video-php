<?php 
$yearBorn = $_GET["year-born"] ?? 0;
$yearFuture = $_GET["year-future"] ?? date("Y");
$calc = $yearFuture - $yearBorn;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de idade</title>
</head>
<body>
    <form action="" method="get">
        <label for="year-born">Digite o ano que nasceu</label>
        <input type="number" name="year-born" id="" value="<?= $yearBorn ?>">
        <label for="year-future">Quer saber quantos anos você vai ter?</label>
        <input type="number" name="year-future" id="" value="<?= $yearFuture ?>">
        <button type="submit">Calcular</button>
    </form>
    <section>
        <?php
        echo "<h3>Resultado</h3><p>Quem nasceu em $yearBorn vai ter <strong>$calc anos</strong> em $yearFuture</p>";
        ?>
    </section>
</body>
</html>