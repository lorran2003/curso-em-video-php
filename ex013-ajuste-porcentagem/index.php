<?php
$value = (int) $_GET["value"] ?? 0;
$desc = (int) $_GET["desconto"] ?? 0;
$resul = $value * $desc / 100;
$valorComDesc = $value - $resul;
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reajuste de preco</title>
</head>

<body>
    <form action="" method="get">
        <label for="value">Digite o valor</label>
        <input type="number" name="value" id="" value="<?= $value ?>">
        <label for="desconto">Desconto que será aplicado <span id="number">?</span>%</label>
        <input type="range" id="desconto" name="desconto" min="0" max="100" step="1" value="<?= $desc ?>">
        <button type="submit">Calcular</button>
    </form>
    <section>
        <?php
        echo "<h3>Resultado</h3><p>Valor original $value</p><p>Valor do desconto: $desc %</p><p>Valor a ser descontado $resul</p><p>Novo valor com desconto aplicado: $valorComDesc</p>";
        ?>
    </section>
</body>
<script>
    const inputRange = document.getElementById("desconto");
    const textNumber = document.querySelector("#number");
    if (inputRange.value) {
        textNumber.innerText = inputRange.value;
    }
    inputRange.addEventListener("input", (e) => {
        textNumber.innerText = e.target.value;
    });
</script>

</html>