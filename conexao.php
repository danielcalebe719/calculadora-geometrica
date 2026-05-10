<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "calculadora_areas";

$conexao = mysqli_connect($host,$usuario,$senha,$banco);

if(!$conexao){
    die("Erro na conexão");
}
?>