<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Livro.php';

// O título agora vai direto no new (setTitulo não é mais chamado aqui)
$livro1 = new Livro("Dom Casmurro");
$livro1->setAutor("Machado de Assis");
$livro1->setPreco(39.90);

$livro2 = new Livro("O Cortiço");
$livro2->setAutor("Aluísio Azevedo");
$livro2->setPreco(29.50);

$livro1->exibir();
$livro2->exibir();
