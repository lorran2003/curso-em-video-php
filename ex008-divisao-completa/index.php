<?php
$dividendo = $_GET["dividendo"] ?? 0;
$divisor = $_GET["divisor"] ?? 0;
$resultado = $divisor > 0 ? intdiv($dividendo, $divisor) : 0;
$sobra = $divisor > 0 ? $dividendo % $divisor : 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Divisão completa</title>
</head>

<body>
    <main>
        <form action="" method="get">
            <label for="dividendo">Digite o dividendo</label>
            <input type="number" name="dividendo" id="dividendo" value="<?= $dividendo ?>">

            <label for="divisor">Digite o divisor</label>
            <input type="number" name="divisor" id="divisor" value="<?= $divisor ?>">

            <button type="submit">Enviar</button>
        </form>
        <section>
            <div id="container-result">
                <div id="struct-left">
                    <span><?= $dividendo ?></span>
                    <span id="sobra"><?= $sobra ?></span>
                </div>

                <div id="struct-right">
                    <span id="container-divisor"><?= $divisor ?></span>
                    <span><?= $resultado ?></span>
                </div>
            </div>
        </section>
    </main>
</body>

</html>