<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST['nome'];
    $altura = floatval($_POST['altura']);
    $peso = floatval($_POST['peso']);
    $resultado = $peso / ($altura * $altura);

    if ($resultado < 18.5){
        echo "<h3>Abaixo do peso.<h3>";
    }elseif ($resultado >= 18.5 && $resultado <= 24.9){
        echo "<h3>Peso Normal.<h3>";
    }elseif ($resultado >= 25.0 && $resultado <= 29.9){
        echo "<h3>Sobrepeso.<h3>";
    }elseif ($resultado >= 30.0 && $resultado <= 34.9){
        echo "<h3>Obesidade GRAU I.<h3>";
    }elseif ($resultado >= 35.0 && $resultado <= 39.9){
        echo "<h3>Obesidade GRAU II(SEVERA).<h3>";
    }else {
        echo "<h3>Obesidade GRAU III(MÓRBIDA)<h3>";
    };



}







?>