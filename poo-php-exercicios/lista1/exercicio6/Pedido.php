<?php
/*
 * +------------------------------------------+
 * |                 Pedido                   |
 * +------------------------------------------+
 * | cliente                                  |
 * | produto  (objeto da classe Produto)      |
 * | quantidade                               |
 * +------------------------------------------+
 * | definirDados($c, $prod, $qtd)            |
 * | calcularTotal()                          |
 * | exibir()                                 |
 * +------------------------------------------+
 */
class Pedido
{
    public $cliente;
    public $produto;
    public $quantidade;

    public function definirDados($cliente, $produto, $quantidade)
    {
        $this->cliente = $cliente;
        $this->produto = $produto;
        $this->quantidade = $quantidade;
    }

    public function calcularTotal()
    {
        return $this->produto->preco * $this->quantidade;
    }

    public function exibir()
    {
        echo "Pedido de {$this->cliente}: {$this->quantidade}x {$this->produto->nome} = R$ "
            . number_format($this->calcularTotal(), 2, ',', '.') . "\n";
    }
}
