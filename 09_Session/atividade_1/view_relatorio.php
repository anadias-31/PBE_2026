<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atividade 01</title>
</head>
<body>
    <h2>Relatório da session</h2>
        <?php if(isset($_SESSION['nome'])):?>
            <p>Nome:<?=$_SESSION['nome']?></p>
            <p>Plano:<?=$_SESSION['plano']?></p>
        <?php else: ?>
            <p>Nenhum nome encontrado</p>
        <?php endif; ?>

        <p>Quantidade de musicas: <?=count($_SESSION['Playlist'])?></p>

        <table border="1">
            <tr>
                <th>Posição</th>
                <th>Música</th>
                <th>Artista</th>
                <th>Duração</th>
            </tr>

            <?php foreach($_SESSION['Playlist'] as $id => $musica): ?>
                <tr>
                    <td><?= $id ?></td>
                    <td><?= $musica['musica']?></td>
                    <td><?= $musica['artista'] ?></td>
                    <td><?= $musica['duracao'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
            
        <?//php else: ?>
            <!-- <p>Playlist Vazia/p> -->
        <?//php endif; ?> 

        <br>
        <a href='logica.php'> Rodar o logica.php novamente </a>
        
</body>
</html>

