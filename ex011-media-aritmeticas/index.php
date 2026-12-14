<?php 
$valor1 = $_GET["value1"]?? 0;
$valor2 = $_GET["value2"]?? 0;
$peso1 = $_GET["peso1"]?? 0;
$peso2 = $_GET["peso2"]?? 0;

$simples = ($valor1 + $valor2) / 2;
$ponderada = ($valor1 * $peso1 + $valor2 * $peso2) / ($peso1 + $peso2);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <main>
        <form action="" method="get" style="display: flex; flex-direction: column; max-width: 400px; margin: 0 auto;">
            <h3>Médias Aritméticas</h3>
            <label for="value1">1° Valor</label>
            <input type="number" name="value1" id="">
            <label for="peso1">2° peso</label>
            <input type="number" name="peso1" id="">
            <label for="value2">2° Valor</label>
            <input type="number" name="value2" id="">
            <label for="peso2">2° Peso</label>
            <input type="number" name="peso2" id="">
            <button type="submit" style="margin-top: 5px;">Calcular</button>
        </form>
        <section>
            <h3>Cálculos da media</h3>
            <p>A média simples é <?= number_format($simples,2,",",".") ?></p>
            <p>A média ponderada é <?= number_format($ponderada,2,",",".") ?></p>
        </section>
    </main>
</body>
</html>