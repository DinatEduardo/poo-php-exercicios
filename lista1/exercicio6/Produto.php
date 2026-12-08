<?php
/*
 * +--------------------------+
 * |         Produto          |
 * +--------------------------+
 * | nome                     |
 * | preco                    |
 * +--------------------------+
 * | definirDados($n, $p)     |
 * | exibir()                 |
 * +--------------------------+
 */
class Produto
{
    public $nome;
    public $preco;

    public function definirDados($nome, $preco)
    {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function exibir()
    {
        echo "Produto: {$this->nome} | Preço: R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }
}
