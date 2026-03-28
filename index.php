<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pedido de Lanche</title>
</head>
<body>
<h2>Pedidos de Lanches</h2>

<form method="POST" action="processa.php">

    Nome do cliente:<br>
    <input type="text" name="nome"><br><br>
    Lanche principal:<br>
    <select name="lanche">
        <option value="x-burguer">X-burguer</option>
        <option value="x-salada">X-salada</option>
        <option value="x-bacon">X-bacon</option>
    </select><br><br>

    Tamanho do lanche:<br>
    <input type="radio" name="tamanho" value="simples"> Simples<br>
    <input type="radio" name="tamanho" value="duplo"> Duplo<br><br>
    Adicionais:<br>
    <input type="checkbox"name="adicionais[]" value="queijo"> Queijo<br>
    <input type="checkbox"name="adicionais[]" value="bacon"> Bacon<br>
    <input type="checkbox"name="adicionais[]" value="ovo"> Ovo<br><br>
    <input type="checkbox"name="adicionais[]" value="molho verde"> molho verde<br><br>

    Quantidade:<br>
    <input type="number"name="quantidade"><br><br>

    <input type="submit"value="Fazer Pedido">
</form>

</body>
</html>