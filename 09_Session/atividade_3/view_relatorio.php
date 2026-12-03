<?php
if (empty($_SESSION["pedido"])) {
    echo "<h2>Seu pedido está vazio.</h2>";

} else {
    $total = 0;
    echo "<h2>Resumo do pedido</h2>";
    echo "<table border='1'>";
    echo "<tr>
            <th>Posição</th>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço</th>
            <th>Subtotal</th>
            <th>Observação</th>
            <th>Ação</th>
          </tr>";

    foreach ($_SESSION["pedido"] as $id => $item) {

        $total = $total + $item["subtotal"];

        echo "<tr>";

        echo "<td>$id</td>";
        echo "<td>" . $item["produto"] . "</td>";
        echo "<td>" . $item["quantidade"] . "</td>";

        echo "<td>R$ "
            . number_format($item["preco"], 2, ",", ".")
            . "</td>";

        echo "<td>R$ "
            . number_format($item["subtotal"], 2, ",", ".")
            . "</td>";

        echo "<td>" . $item["observacao"] . "</td>";

        echo "<td>
                <a href='excluir.php?id=$id'>Excluir</a>
              </td>";

        echo "</tr>";
    }

    echo "</table>";

    if ($total >= 50) {
        $taxa = 0;
    } else {
        $taxa = 5;
    }

    $totalPagar = $total + $taxa;

    echo "<h3>Total dos itens: R$ "
        . number_format($total, 2, ",", ".")
        . "</h3>";

    echo "<h3>Taxa de entrega: R$ "
        . number_format($taxa, 2, ",", ".")
        . "</h3>";

    echo "<h2>Total a pagar: R$ "
        . number_format($totalPagar, 2, ",", ".")
        . "</h2>";

    if ($taxa == 0) {
        echo "<h3>Parabéns! Sua entrega é grátis.</h3>";
    } else {
        $faltam = 50 - $total;
        echo "<h3>Faltam R$ "
            . number_format($faltam, 2, ",", ".")
            . " para ganhar entrega grátis.</h3>";
    }
}

?>
<br>
<a href="view.php">Adicionar mais itens</a>
