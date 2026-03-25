<?php
$nome = $_GET['nome'];
$snome = $_GET['snome'];
// 1. Ajustando o fuso horário para o Brasil (São Paulo)
date_default_timezone_set('America/Sao_Paulo');

// 2. Pegando apenas a hora atual (formato 24h)
$hora = date("H");

// 3. Lógica de Saudação
if ($hora >= 6 && $hora < 12) {
    echo "<h2>Bom dia, $nome $snome! ☀️</h2>";
} 
elseif ($hora >= 12 && $hora < 18) {
    echo "<h2>Boa tarde, $nome $snome! 🌤️</h2>";
} 
else {
    echo "<h2>Boa noite, $nome $snome! 🌙</h2>";
}

echo "<a href='formatar.html'>Voltar para o início!</a>";
?>