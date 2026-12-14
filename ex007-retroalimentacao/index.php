<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retro alimentacao</title>
</head>
<body>
    <main>
        <?php 
            $val1 = $_GET["val1"] ?? 0;
            $val2 = $_GET["val2"] ?? 0;
        ?>
        <form action="" method="get">
            <label for="val1">Valor 1</label>
            <input type="number" name="val1" id="val1" value="<?= $val1 ?>">
            <label for="val2">Valor 2</label>
            <input type="number" name="val2" id="val2" value="<?= $val2 ?>">
            <input type="submit" value="Enviar">
        </form>

        <section>
            <h1>Resultado da soma</h1>
            <?php 
            $soma = $val1 + $val2;
            echo "<p>O valor da soma é $soma</p>";
            ?>

        </section>
    </main>
</body>
</html>