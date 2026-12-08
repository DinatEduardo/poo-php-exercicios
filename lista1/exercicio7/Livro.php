<?php
/*
 * +----------------------------------------------+
 * |                    Livro                     |
 * +----------------------------------------------+
 * | - titulo, - autor, - preco   (private)       |
 * +----------------------------------------------+
 * | + getTitulo(), setTitulo()                   |
 * | + getAutor(), setAutor()                     |
 * | + getPreco(), setPreco()                     |
 * | + exibir()                                   |
 * +----------------------------------------------+
 */
class Livro
{
    private $titulo;
    private $autor;
    private $preco;

    public function getTitulo() { return $this->titulo; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }

    public function getAutor() { return $this->autor; }
    public function setAutor($autor) { $this->autor = $autor; }

    public function getPreco() { return $this->preco; }
    public function setPreco($preco) { $this->preco = $preco; }

    public function exibir()
    {
        echo "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}
