<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedido da Lanchonete</title>
</head>
<body>

    <h2>Faça seu pedido</h2>
    <form action="logica.php" method="POST">
        <label>Produto:</label>
        <select name="produto" required>
            <option value="Hambúrguer">Hambúrguer - R$ 25,00</option>
            <option value="Batata frita">Batata frita - R$ 12,00</option>
            <option value="Refrigerante">Refrigerante - R$ 8,00</option>
            <option value="Milkshake">Milkshake - R$ 15,00</option>
        </select>
        <br><br>

        <label>Quantidade:</label>
        <input type="number" name="quantidade"
               min="1" required>
        <br><br>

        <label>Observação:</label>
        <input type="text" name="observacao">
        <br><br>

        <button type="submit">Adicionar ao pedido</button>

    </form>

</body>
</html>
