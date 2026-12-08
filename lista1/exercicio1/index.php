<?php
header('Content-Type: text/plain; charset=utf-8');

/*
 * DIAGRAMA DE CLASSE (UML simplificado)
 *
 * +----------------------------+
 * |           Livro            |
 * +----------------------------+
 * | titulo                     |
 * | autor                      |
 * | preco                      |
 * +----------------------------+
 * | exibir()                   |
 * +----------------------------+
 */
class Livro
{
    public $titulo;
    public $autor;
    public $preco;

    public function exibir()
    {
        echo "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}

$livro1 = new Livro();
$livro1->titulo = "Dom Casmurro";
$livro1->autor = "Machado de Assis";
$livro1->preco = 39.90;

$livro1->exibir();
