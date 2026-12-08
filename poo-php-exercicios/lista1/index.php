<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Lista 1 - POO em PHP</title>
</head>
<body>
    <h1>Lista 1 — Programação Orientada a Objetos em PHP</h1>
    <ul>
        <?php for ($i = 1; $i <= 11; $i++): ?>
            <li><a href="exercicio<?= $i ?>/">Exercício <?= $i ?></a></li>
        <?php endfor; ?>
    </ul>
</body>
</html>
