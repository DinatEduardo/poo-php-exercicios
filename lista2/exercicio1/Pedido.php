<?php
class Pedido
{
    // Propriedade estática: pertence à CLASSE, não a cada objeto
    public static $totalPedidos = 0;

    private $cliente;
    private $valor;

    public function __construct($cliente, $valor)
    {
        $this->cliente = $cliente;
        $this->valor = $valor;
        self::$totalPedidos++; // incrementa com self::, nunca com $this->
    }

    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente) { $this->cliente = $cliente; }
    public function getValor() { return $this->valor; }
    public function setValor($valor) { $this->valor = $valor; }
}
