<?php

echo "Miau, mundo!";

$nome = "Melanie";
echo "<br>";
echo "O nome do gato é: " . $nome;

$frango = 5;
$peixe = 3;
$total = $frango + $peixe;

echo "<br>";
echo $total;

$primeiroNome = "melanie";
$sobrenome = "musa";

echo "<br>";
echo $primeiroNome . " " . $sobrenome;
echo "<br>";

$estaComFome = true;

if ($estaComFome) {
    echo "Hora de miar por comida!";
} else {
    echo "Hora de tirar uma soneca";
}

echo "<br>";

$idadeGato = 8;

if ($idadeGato > 7) {
    echo "Sênior";
} else {
    echo "Jovem";
}

echo "<br>";

$favoritos = ["Ratinho de borracha", "Caixa de papelão", "Catnip"];

echo $favoritos[1];

echo "<br>";

function fazerCarinho($nome) {
    return $nome . " está ronronando... Purrr!";
}

echo fazerCarinho("Mingau");

?>
