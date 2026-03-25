<?php
$n = $_GET['n'];

if ($n % 2 == 0) {
    echo "Seu número é par";
} else { echo "Seu número é impar";}
echo "<a href='parImpar.html'>Voltar para o início!</a>";
?>