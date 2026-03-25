<?php
$idade = $_GET['idade'];

if ($idade > 17) {
    echo "<h2>Você já é adulto! Sua idade é ",$idade,". Pode baixar LOL.</h2>";
} else {
    echo "<h2>Você não pode baixar LOL</h2>";
    echo "<img src='images.jpg' alt='pessoa chorando' width='600' height='400'>";
    echo "<h2>Você só tem ",$idade," anos, volte quando fizer 18!</h2>";
}
echo "<a href='verificarIdade.html'>Voltar para o início!</a>";
?>