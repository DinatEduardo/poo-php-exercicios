<?php
class Livro
{
    private $titulo;
    private $autor;
    private $preco;

    // Construtor com parâmetro obrigatório
    public function __construct($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getTitulo() { return $this->titulo; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }

    public function getAutor() { return $this->autor; }
    public function setAutor($autor) { $this->autor = $autor; }

    public function getPreco() { return $this->preco; }
    public function setPreco($preco)
    {
        if (!is_numeric($preco) || $preco < 0) {
            echo "Erro: preço inválido ({$preco}). O preço não foi alterado.\n";
            return;
        }
        $this->preco = $preco;
    }

    public function exibir()
    {
        echo "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}
