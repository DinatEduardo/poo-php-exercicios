<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Livro.php';

$livro = new Livro();
$livro->definirDados("Dom Casmurro", "Machado de Assis", 100.00);

echo "Antes do desconto:\n";
$livro->exibir();

$livro->aplicarDesconto(10);

echo "\nDepois de 10% de desconto:\n";
$livro->exibir();
