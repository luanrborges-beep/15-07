<?php

echo "Miau, mundo! <br><br>";

$nome = "Bigodinho";
echo "O nome do gato é: $nome <br><br>";

$sachesDeFrango = 5;
$sachesDePeixe = 3;
$total = $sachesDeFrango + $sachesDePeixe;

echo "Total de sachês: $total <br><br>";

$primeiroNome = "Mingau";
$sobrenome = "Silva";

echo "Nome completo: " . $primeiroNome . " " . $sobrenome . "<br><br>";

$estaComFome = true;

if ($estaComFome == true) {
    echo "Hora de miar por comida! <br><br>";
} else {
    echo "Hora de tirar uma soneca. <br><br>";
}

$idadeGato = 8;

if ($idadeGato > 7) {
    echo "O gato é Sênior. <br><br>";
} else {
    echo "O gato é Jovem. <br><br>";
}

$favoritos = array("Ratinho de borracha", "Caixa de papelão", "Catnip");

echo "Segundo item: " . $favoritos[1] . "<br><br>";

function fazerCarinho($nome)
{
    echo $nome . " está ronronando... Purrr!";
}

fazerCarinho("Bigodinho");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Atividade PHP</title>
</head>
<body>

</body>
</html>