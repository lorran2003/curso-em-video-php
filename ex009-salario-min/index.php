<?php
$min = 1621.00;
$salario = $_GET["salario"] ?? 0;
$numSalario = intdiv($salario , $min);
$sobra = $salario % $min;
var_dump($sobra);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salario minimo</title>
</head>

<body>
    <main>
        <form action="" method="get">
            <label for="salario">Digite seu salário atual</label>
            <input type="number" name="salario" id="salario" value="<?= $salario ?>">
            <button type="submit">Enviar</button>
        </form>
        <section>
            <h3>Dados do salário</h3>
            <?php
            echo "<div>
                <p>Seu salário é de <strong>R$" . number_format($salario, 2, ',', '.') . "</strong></p>
                <p>Salário minímo atual é <strong>R$" . number_format($min, 2, ',', '.') . "</strong></p>
                <p>Que é equivalente há <strong>$numSalario</strong> salário(s) minimo(s)</p>
                <p>Sobrando o valor de <strong>R$".number_format($sobra,2,",",".")."</strong></p>
            </div>" ?>
        </section>
    </main>
</body>

</html>