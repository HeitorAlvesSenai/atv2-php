<?php
$n1 = $_POST['nota1'];
$n2 = $_POST['nota2'];
$n3 = $_POST['nota3'];

// Calculando a média (Soma das voltas dividida pelo número de voltas!)
$media = ($n1 + $n2 + $n3) / 3;

echo "<h3>Resultado do Aluno:</h3>";
echo "Média Final: " . number_format($media, 1, ',', '.') . "<br>";

// Critério de Aprovação: Média 7.0 (Padrão de elite!)
if ($media >= 6) {
    echo "APROVADO!";
} else {
    echo "REPROVADO";
}
echo "<br><a href='media.html'>Voltar para o início!</a>";
?>