<?php
session_start();

$id = $_GET["id"];

unset($_SESSION["pedido"][$id]);

require_once "view_relatorio.php";

?>
