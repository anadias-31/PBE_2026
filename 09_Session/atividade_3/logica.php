<?php
session_start();

require_once "ItemPedido.php";

$produto = $_POST["produto"];
$quantidade = $_POST["quantidade"];
$observacao = $_POST["observacao"];

$item = new ItemPedido($produto, $quantidade, $observacao);

$item->salvar();

require_once "view_relatorio.php";

?>
