<?php
$n = $_POST['n'];

for ($i = 1; $i <= 10; $i++) {
    echo $i," x ",$n," = ",($i*$n),"<br>";
}
echo "<a href='tabuada.html'>Voltar para o início!</a>";
?>