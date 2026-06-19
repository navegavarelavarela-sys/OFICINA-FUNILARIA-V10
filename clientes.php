<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Clientes</title>

<style>
body{
    font-family:Arial;
    background:#f5f5f5;
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    max-width:1000px;
    margin:auto;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    background:#16a34a;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    cursor:pointer;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th{
    background:#1f2937;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border-bottom:1px solid #ddd;
}
</style>
</head>

<body>

<div class="card">

<form method="POST">

<input type="text" name="nome" placeholder="Nome do Cliente" required>

<input type="text" name="telefone" placeholder="Telefone">

<button type="submit" name="salvar">
Salvar Cliente
</button>

</form>
<?php

if(isset($_POST['salvar'])){

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];

    mysqli_query($conexao,"
    INSERT INTO clientes(nome,telefone)
    VALUES('$nome','$telefone')
    ");
}

?>

<h3>Clientes Cadastrados</h3>

<table>

<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Telefone</th>
    <th>Ações</th>
</tr>

<?php

$clientes = mysqli_query($conexao,
"SELECT * FROM clientes ORDER BY id DESC");

while($c = mysqli_fetch_assoc($clientes)){
?>

<tr>
    <td><?= $c['id']; ?></td>
    <td><?= $c['nome']; ?></td>
    <td><?= $c['telefone']; ?></td>
    <td>
        Editar | Excluir
    </td>
</tr>

<?php } ?>

</table>
</div>

</body>
</html>