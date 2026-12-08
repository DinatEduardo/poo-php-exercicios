<?php
class Pedido
{
    const TAXA_ENTREGA = 15.00;           // constante de classe

    public static $totalPedidos = 0;      // contador estático

    private $cliente;                     // atributos private
    private $valor;

    // Construtor com parâmetros obrigatórios
    public function __construct($cliente, $valor)
    {
        $this->cliente = $cliente;
        $this->valor = $valor;
        self::$totalPedidos++;
    }

    public function getCliente() { return $this->cliente; }
    public function setCliente($cliente) { $this->cliente = $cliente; }
    public function getValor() { return $this->valor; }
    public function setValor($valor) { $this->valor = $valor; }

    // Usa a constante dentro do método
    public function calcularTotal()
    {
        return $this->valor + self::TAXA_ENTREGA;
    }
}
