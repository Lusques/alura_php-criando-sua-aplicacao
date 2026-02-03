<?php
echo "----- Screen match -----" . PHP_EOL;
$nomeFilme = 'Top Gun - Maverick';
$anoLancamento = 2022;
$notaFilme = 8.8;
$incluidoNoPlano = false;

echo "Filme: " . $nomeFilme . PHP_EOL;
echo "Ano de lançamento: " . $anoLancamento . PHP_EOL;
echo "Nota: " . $notaFilme . PHP_EOL;
echo $incluidoNoPlano ? "Filme incluído no plano" : "Filme não incluído no plano" . PHP_EOL;
?>