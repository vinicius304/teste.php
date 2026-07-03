<!DOCTYPE html>
<html>
    <head>
        <title>Primeiro contato com PHP</title>
    </head>
    <body>
        <?php
$fundo = "imagem.jpg";
?>
    <style>
        body{
            background-image: url('<?php echo $fundo; ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>


        <h1>----INICIO-----</h1>
<?php
echo 'ola, mundo! ';
?>

        <h1>-----FIM------</h1>
 <?php
 $nome = "joão";
 echo 'bem-vindo.' . $nome . '!<br>';
 echo "<h2>bem-vindo, $nome !</h2>";
 ?>

<?php
$nota = 6.5;
if ($nota >= 7.0) {
echo "status: aprovado.";
} elseif ($nota >= 5.0) {
echo "status: recuperação.";
} else {
echo "status: reprovado.";
}
echo "<h2> laço for </h2>";
for ($i = 999; $i <=1000; $i++) {
    echo "volta numero $i  <br>";
};
echo "<h2> laço foreach </h2>";
$Pessoas = ["eu", "pedro","cauã","professor", "peessoas"];
foreach ($Pessoas as $item) {
    echo "Pessoas: $item <br>";
};
function calcularDesconto($valorTotal, $porcentagem){
    $desconto = $valorTotal * ($porcentagem / 100);
    return $valorTotal - $desconto;
}
echo "<br><br>calcular 10% de desconto de 250 <br>";
$valorFinal = calcularDesconto(250.00, 10);
echo "<br>valor com desconto: R$ $valorFinal </br>";
?>

   </body>
</html>
