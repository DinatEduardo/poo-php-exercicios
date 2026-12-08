<?php
/*
 * +----------------------------------------------+
 * |                    Livro                     |
 * +----------------------------------------------+
 * | titulo, autor, preco                         |
 * +----------------------------------------------+
 * | definirDados($titulo, $autor, $preco)        |
 * | aplicarDesconto($percentual)                 |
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

    public function aplicarDesconto($percentual)
    {
        $this->preco = $this->preco - ($this->preco * $percentual / 100);
    }

    public function exibir()
    {
        echo "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}
