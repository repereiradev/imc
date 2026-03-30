<?php
$peso = 70;
$altura = 1.75;

$imc = $peso / ($altura * $altura);

echo "IMC: " . number_format($imc, 2) . "\n";

if ($imc < 18.5) {
    echo "Abaixo do peso";
} elseif ($imc < 24.9) {
    echo "Normal";
} elseif ($imc < 29.9) {
    echo "Sobrepeso";
} else {
    echo "Obesidade";
}
?>