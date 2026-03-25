<?php
$usuario_correto = "Heitor";
$senha_correta = "*****";

$user = $_POST['usuario'];
$pass = $_POST['senha'];

if ($user === $usuario_correto && $pass === $senha_correta) {
    echo "<h1>Bem-vindo, $user!</h1>";
    echo "<p>Acesso liberado!</p>";
} else {
    echo "<p>Nome ou senha invalidos</p>";
    echo "<a href='login.html'>tentar novamente</a>";
}
?>