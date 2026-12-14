<?php
$start = date("m-d-Y", strtotime("-7 days"));
$end = date("m-d-Y");
$url = 'https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)?@dataInicial=\'' . $start . '\'&@dataFinalCotacao=\'' . $end . '\'&$top=5&$format=json&$select=cotacaoCompra,dataHoraCotacao';

$dados = json_decode(file_get_contents($url), true);


$cotacao = $dados["value"][0]["cotacaoCompra"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor com api oficial</title>
</head>

<body>
    <?php
    var_dump($dados);
    echo "\nexibindo a coação $cotacao";
    ?>

</body>

</html>