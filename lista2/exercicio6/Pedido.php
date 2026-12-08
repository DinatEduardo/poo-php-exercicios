<?php
class Pedido
{
    const TAXA_ENTREGA = 15.00; // valor fixo do domínio

    private $cliente;
    private $valor;

    public function __construct($cliente, $valor)
    {
        $this->cliente = $cliente;
        $this->valor = $valor;
    }

    public function getCliente() { return $this->cliente; }
    public function getValor() { return $this->valor; }

    // Usa a constante DENTRO de um método
    public function calcularTotal()
    {
        return $this->valor + self::TAXA_ENTREGA;
    }
}
