<?php
$number = $_GET["value"] ?? 0;
$restoDiv = 0;
$temp = ["sem" => 604800, "dia" => 86400, "hora" => 3600, "min" => 60, "seg" => 0];
$keys = array_keys($temp);
for ($i = 0; $i < count($temp); $i++) {
    $key = $keys[$i];
    $valDiv = $temp[$key];
    if($number < $valDiv) {
        $restoDiv = $number;
        $temp[$key] = 0;
        continue;
    }
    if ($key == $keys[0]) {
        $temp[$key] = intdiv($number, $valDiv);
        $restoDiv = $number % $valDiv;
        continue;
    }
    if($restoDiv == 0){
        $temp[$key] = 0;
        continue;
    }
    if ($i == (count($temp) - 1)) {
        $temp[$key] = $restoDiv;
        continue;
    }
    $temp[$key] = intdiv($restoDiv, $valDiv);
    $restoDiv = $restoDiv % $valDiv;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo do tempo</title>
</head>

<body>
    <form action="" method="get">
        <label for="value">Digite os segundo para calcular</label>
        <input type="number" name="value" id="value" value="<?= $number ?>" step="1">
        <button type="submit">Calcular</button>
    </form>
    <section>
        <h3>Valor formatado:</h3>
        <ul>
            <li><strong><?= $temp["sem"] ?> semanas</strong></li>
            <li><strong><?= $temp["dia"] ?> dias</strong></li>
            <li><strong><?= $temp["hora"] ?> horas</strong></li>
            <li><strong><?= $temp["min"] ?> minutos</strong></li>
            <li><strong><?= $temp["seg"] ?> segundos</strong></li>
        </ul>
    </section>
</body>

</html>