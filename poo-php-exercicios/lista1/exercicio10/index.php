<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Livro.php';

// Só o parâmetro obrigatório (preço assume o padrão 0)
$livro1 = new Livro("Dom Casmurro");
$livro1->setAutor("Machado de Assis");

// Passando os dois parâmetros
$livro2 = new Livro("O Cortiço", 29.50);
$livro2->setAutor("Aluísio Azevedo");

echo "=== Só o obrigatório ===\n";
$livro1->exibir();

echo "\n=== Com os dois parâmetros ===\n";
$livro2->exibir();
