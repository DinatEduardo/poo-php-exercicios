<?php
header('Content-Type: text/plain; charset=utf-8');

/*
 * +----------------------------------------------+
 * |                    Livro                     |
 * +----------------------------------------------+
 * | titulo, autor, preco                         |
 * +----------------------------------------------+
 * | definirDados($titulo, $autor, $preco)        |
 * | exibir()                                     |
 * +----------------------------------------------+
 */
class Livro
{
    public $titulo;
    public $autor;
    public $preco;

    public function definirDados($titulo, $autor, $preco)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->preco = $preco;
    }

    public function exibir()
    {
        echo "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}

$livro1 = new Livro();
$livro1->definirDados("Dom Casmurro", "Machado de Assis", 39.90);

$livro2 = new Livro();
$livro2->definirDados("O Cortiço", "Aluísio Azevedo", 29.50);

$livro3 = new Livro();
$livro3->definirDados("Capitães da Areia", "Jorge Amado", 45.00);

$livro1->exibir();
$livro2->exibir();
$livro3->exibir();
