<?php
$val = $_GET["value"];
$notas = [100, 50, 10, 5];
$ans = [0, 0, 0, 0];
$total = 0;
$i = 0;
while ($total < $val) {
    if ($notas[$i] <= ($val - $total)) {
        $total += $notas[$i];
        $ans[$i] += 1;
        continue;
    }
    $i++;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saque</title>
</head>

<body>
    <form action="" method="get">
        <label for="value">Digite os segundo para calcular</label>
        <input type="number" name="value" id="value" value="<?= $val ?>" step="5">
        <button type="submit">Calcular</button>
    </form>
    <section>
        <h3>Valor formatado:</h3>
        <ul>
            <li><strong><?= $ans[0] ?> notas de R$100</strong></li>
            <li><strong><?= $ans[1] ?> notas de R$50</strong></li>
            <li><strong><?= $ans[2] ?> notas de R$10</strong></li>
            <li><strong><?= $ans[3] ?> notas de R$5</strong></li>
        </ul>
    </section>
</body>

</html>