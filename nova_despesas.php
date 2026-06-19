<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Nova Despesa</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:30px;
}

.card{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    background:#16a34a;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:5px;
}
</style>

</head>
<body>

<div class="card">

<h2>Nova Despesa</h2>

<form action="salva_despesas.php" method="POST">

<label>Data</label>
<input type="date" name="data_compra" required>

<label>Produto</label>

<select id="produto" name="produto_id">

<?php
$produtos = mysqli_query($conexao,
"SELECT * FROM produtos ORDER BY descricao");

while($p = mysqli_fetch_assoc($produtos)){
?>

<option value="<?= $p['id']; ?>">
    <?= $p['descricao']; ?>
</option>

<?php } ?>

</select>

<label>Quantidade</label>
<input type="number" id="quantidade" name="quantidade" value="1">

<label>Valor Unitário</label>
<input type="number" id="valor_unitario" step="0.01" name="valor_unitario">

<label>Subtotal</label>
<input type="number" id="subtotal" step="0.01" name="subtotal">

<button type="submit">
Salvar Despesa
</button>

<script>

const produtos = {
    1: 30.00,
    2: 25.00
};

const produto = document.getElementById('produto');
const quantidade = document.getElementById('quantidade');
const valor = document.getElementById('valor_unitario');
const subtotal = document.getElementById('subtotal');

function calcular(){

    let valorUnitario = produtos[produto.value] || 0;

    valor.value = valorUnitario.toFixed(2);

    subtotal.value =
    (valorUnitario * quantidade.value).toFixed(2);

}

produto.addEventListener('change', calcular);
quantidade.addEventListener('input', calcular);

calcular();

</script>