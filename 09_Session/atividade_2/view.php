
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Exercicio 2</title>
</head>
<body>

    <h2>Agenda de Contatos</h2>

    <form action="logica.php" method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Telefone:</label>
        <input type="tel" name="telefone" required>

        <br><br>

        <label>Categoria:</label>
        <select name="categoria" required>
            <option value="">Selecione</option>
            <option value="Família">Família</option>
            <option value="Amigos">Amigos</option>
            <option value="Trabalho">Trabalho</option>
        </select>

        <br><br>

        <button type="submit">Salvar</button>

    </form>

</body>
</html>
