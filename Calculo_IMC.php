<?php

$nome = $_POST["nome"];
$altura = $_POST["altura"];
$peso = $_POST["peso"];
$idade = $_POST["idade"];

$imc = $peso / ($altura * $altura);

echo "Ola " . $nome . " Voce tem " . $idade . " anos e seu IMC é " . $imc

?>