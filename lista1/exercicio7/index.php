<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Livro.php';

$livro = new Livro();
$livro->setTitulo("Dom Casmurro");
$livro->setAutor("Machado de Assis");
$livro->setPreco(39.90);

$livro->exibir();

// Getter dentro de um echo
echo "\nO título do livro é: " . $livro->getTitulo() . "\n";
