<?php
header('Content-Type: text/plain; charset=utf-8');

/* Diagrama: Livro { titulo, autor, preco | exibir() } (igual ao Exercício 1) */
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

$livro2 = new Livro();
$livro2->titulo = "O Cortiço";
$livro2->autor = "Aluísio Azevedo";
$livro2->preco = 29.50;

$livro3 = new Livro();
$livro3->titulo = "Capitães da Areia";
$livro3->autor = "Jorge Amado";
$livro3->preco = 45.00;

$livro1->exibir();
$livro2->exibir();
$livro3->exibir();

/*
 * Os 3 objetos não se confundem porque cada um é criado com "new" e possui a sua
 * própria cópia dos atributos na memória; o $this dentro do método sempre aponta
 * para o objeto que o chamou.
 */
