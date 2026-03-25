<?php
$palavra = $_GET['palavra'];
$tamanho = strlen($palavra);
echo "A palavra $palavra tem $tamanho caracteres";
echo "<a href='contaCaracteres.html'>Voltar para o início!</a>";
?>