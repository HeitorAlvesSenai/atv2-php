<?php
$n1 = $_POST['num1'];
$n2 = $_POST['num2'];
$op = $_POST['operacao'];
$resultado = 0;

if ($op == "soma") {
    $resultado = $n1 + $n2;
} elseif ($op == "subtracao") {
    $resultado = $n1 - $n2;
} elseif ($op == "multiplicacao") {
    $resultado = $n1 * $n2;
} elseif ($op == "divisao") {
    if ($n2 != 0) {
        $resultado = $n1 / $n2;
    } else {
        $resultado = "Erro! Não se divide por zero!";
    }
}

echo "O resultado é: $resultado</h2>";
echo "<a href='calculadora.html'>Voltar para o início!</a>";
?>