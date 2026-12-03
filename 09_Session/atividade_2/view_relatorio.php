<?php
if (isset($_SESSION["ultimo"])) {
    echo "<h3>Último contato cadastrado: "
        . $_SESSION["ultimo"] . "</h3>";
}

if (empty($_SESSION["contatos"])) {

    echo "<h3>Agenda vazia.</h3>";

} else {
    $familia = 0;
    $amigos = 0;
    $trabalho = 0;

    echo "<table border='1'>";

    echo "<tr>
            <th>Posição</th>
            <th>Nome</th>
            <th>Telefone</th>
            <th>Categoria</th>
            <th>Excluir</th>
          </tr>";

    foreach ($_SESSION["contatos"] as $posicao => $contato) {

        echo "<tr>";
        echo "<td>" . $posicao . "</td>";
        echo "<td>" . $contato["nome"] . "</td>";
        echo "<td>" . $contato["telefone"] . "</td>";
        echo "<td>" . $contato["categoria"] . "</td>";

        echo "<td>
                <a href='excluir.php?id=$posicao'>Excluir</a>
              </td>";
        echo "</tr>";

        if ($contato["categoria"] == "Família") {
            $familia++;

        } elseif ($contato["categoria"] == "Amigos") {
            $amigos++;

        } else {
            $trabalho++;
        }
    }

    echo "</table>";

    echo "<h3>Total de contatos: "
        . count($_SESSION["contatos"]) . "</h3>";

    echo "<p>Família: $familia</p>";
    echo "<p>Amigos: $amigos</p>";
    echo "<p>Trabalho: $trabalho</p>";
}

?>

<br>
<a href="view.php">Cadastrar outro</a>
<br><br>
<a href="limpar.php">Limpar agenda</a>
