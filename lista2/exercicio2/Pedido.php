<?php
class Pedido
{
    public static $totalPedidos = 0;
    public static $valorTotalVendido = 0; // acumulador numérico, começa em 0

    private $cliente;
    private $valor;

    public function __construct($cliente, $valor)
    {
        $this->cliente = $cliente;
        $this->valor = $valor;
        self::$totalPedidos++;
        self::$valorTotalVendido += $valor; // SOMA o valor de cada pedido
    }

    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente) { $this->cliente = $cliente; }
    public function getValor() { return $this->valor; }
    public function setValor($valor) { $this->valor = $valor; }
}
