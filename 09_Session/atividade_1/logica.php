<?php
session_start();

$_SESSION["usuario"]="Ana Lara";
$_SESSION["palano"]= "Premium";

echo "<h3>Primeiro Print</h3>";
echo "<pre>";
echo print_r($_SESSION);
echo "</pre>";

$_SESSION["Playlist"][]=[
    "musica" => "Te vivo",
    "artista" => "Luan Santana",
    "duracao" => "3:36"
];

$_SESSION["Playlist"][]=[
    "musica" => "Boneco de pano",
    "artista" => "Danilo e Davi",
    "duracao" => "3:16"
];

$_SESSION["Playlist"][]=[
    "musica" => "Porque ?",
    "artista" => "ìcaro e Gilmar",
    "duracao" => "3:10"
];

echo "<h3>Segundo Print</h3>";
echo "<pre>";
echo print_r($_SESSION);
echo "</pre>";

unset($_SESSION['Playlist'][1]);

echo "<h3>Terceiro Print</h3>";
echo "<pre>";
echo print_r($_SESSION);
echo "</pre>";

echo "<a href='view_relatorio.php'>Exibir Dados</a>"
?>

