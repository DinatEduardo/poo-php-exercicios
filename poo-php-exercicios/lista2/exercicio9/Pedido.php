<?php
class Pedido
{
    private static $todos = []; // guarda os próprios objetos

    private $cliente;
    private $valor;

    public function __construct($cliente, $valor)
    {
        $this->cliente = $cliente;
        $this->valor = $valor;
        self::$todos[] = $this; // registra o objeto criado
    }

    public function getCliente() { return $this->cliente; }
    public function getValor() { return $this->valor; }

    public function exibir()
    {
        echo "Cliente: {$this->cliente} | Valor: R$ " . number_format($this->valor, 2, ',', '.') . "\n";
    }

    public static function listarTodos()
    {
        foreach (self::$todos as $obj) {
            $obj->exibir();
        }
    }
}
