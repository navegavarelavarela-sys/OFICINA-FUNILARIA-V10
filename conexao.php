<?php

$conexao = mysqli_connect(
    "localhost",
    "root",
    "",
    "navega_jnv"
);

if(!$conexao){
    die("Erro na conexão: " . mysqli_connect_error());
}

?>