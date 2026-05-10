<?php

include("conexao.php");

$forma = $_POST['forma'];

$medida1 = $_POST['medida1'] ?? 0;
$medida2 = $_POST['medida2'] ?? 0;
$medida3 = $_POST['medida3'] ?? 0;

$unidade = $_POST['unidade'];

if($medida1 <= 0){
    die("Valores inválidos");
}

$area = 0;

if($forma == 1){

    $area = $medida1 * $medida1;
}

if($forma == 2){

    $area = $medida1 * $medida2;
}

if($forma == 3){

    $area = ($medida1 * $medida2) / 2;
}

if($forma == 4){

    $area = 3.14 * ($medida1 * $medida1);
}

if($forma == 5){

    $area =
    (($medida1 + $medida2) * $medida3) / 2;
}

$sql = "
INSERT INTO historico_calculos

(forma_id,medida_1,medida_2,unidade,resultado_area)

VALUES

('$forma','$medida1','$medida2','$unidade','$area')
";

mysqli_query($conexao,$sql);

header("Location:index.php");
?>