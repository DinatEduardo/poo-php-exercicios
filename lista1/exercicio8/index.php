<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Livro.php';

$livro = new Livro();
$livro->setTitulo("Dom Casmurro");
$livro->setAutor("Machado de Assis");

echo "=== Valor válido (39.90) ===\n";
$livro->setPreco(39.90);
$livro->exibir();

echo "\n=== Valor inválido (-10) ===\n";
$livro->setPreco(-10);
$livro->exibir(); // continua com 39,90
