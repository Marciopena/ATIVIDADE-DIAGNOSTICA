<?php
/* 
   QUESTÃO 01 
   Um sistema de climatização registra temperaturas em uma
   fábrica durante 5 horas consecutivas.
 */
echo "<h2>Questão 01</h2>";

// Definindo 5 variáveis de temperatura
$temp1 = 12;
$temp2 = 28;
$temp3 = 33;
$temp4 = 15;
$temp5 = 31;

$temperaturas = [$temp1, $temp2, $temp3, $temp4, $temp5];
$soma = 0;

foreach ($temperaturas as $temp) {
    echo "Temperatura: {$temp}°C - ";
    if ($temp > 30) {
        echo "Alerta: temperatura alta!<br>";
    } elseif ($temp < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal.<br>";
    }
    $soma += $temp;
}

$media = $soma / count($temperaturas);
echo "Média das temperaturas: {$media}°C<hr>";


/* 
   QUESTÃO 02 
   Tabuada de um número com indicação de par ou ímpar.
 */
echo "<h2>Questão 02</h2>";

$numero = 7;

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    $paridade = ($resultado % 2 == 0) ? "Par" : "Ímpar";
    echo "{$numero} x {$i} = {$resultado} - {$paridade}<br>";
}

echo "<hr>";


/* 
   QUESTÃO 03 (1 ponto)
   Cálculo de valor total de compra com possível desconto.
 */
echo "<h2>Questão 03</h2>";

// Valores dos produtos
$produto1 = 50;
$produto2 = 40;
$produto3 = 70;
$produto4 = 60;
$produto5 = 30;

$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

if ($total > 200) {
    $desconto = $total * 0.10;
    $final = $total - $desconto;
    echo "Total da compra: R$ {$total}<br>";
    echo "Desconto de 10%: R$ {$desconto}<br>";
    echo "Valor final com desconto: R$ {$final}<br>";
} else {
    echo "Total da compra: R$ {$total}<br>";
}

echo "<hr>";


/*
   QUESTÃO 04 (2 pontos)
   Classificação de idades e contagem por categoria.
*/
echo "<h2>Questão 04</h2>";

$idade1 = 10;
$idade2 = 15;
$idade3 = 25;
$idade4 = 65;
$idade5 = 19;

$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];

$criancas = 0;
$adolescentes = 0;
$adultos = 0;
$idosos = 0;

foreach ($idades as $idade) {
    if ($idade < 13) {
        echo "Idade: {$idade} - Criança<br>";
        $criancas++;
    } elseif ($idade >= 13 && $idade <= 19) {
        echo "Idade: {$idade} - Adolescente<br>";
        $adolescentes++;
    } elseif ($idade >= 20 && $idade <= 59) {
        echo "Idade: {$idade} - Adulto<br>";
        $adultos++;
    } else {
        echo "Idade: {$idade} - Idoso<br>";
        $idosos++;
    }
}

echo "<br>Quantidade de Crianças: {$criancas}<br>";
echo "Quantidade de Adolescentes: {$adolescentes}<br>";
echo "Quantidade de Adultos: {$adultos}<br>";
echo "Quantidade de Idosos: {$idosos}<br>";

?>
