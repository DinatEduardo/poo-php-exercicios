<?php
/*
 * DIAGRAMA DE CLASSE
 *
 * +----------------------------------------------------+
 * |                   ContaBancaria                    |
 * +----------------------------------------------------+
 * | - titular : string                                 |
 * | - numero  : string                                 |
 * | - saldo   : float                                  |
 * +----------------------------------------------------+
 * | + __construct($titular, $numero, $saldo = 0)       |
 * | + getTitular(), setTitular()  (valida >= 2 letras) |
 * | + getNumero(), setNumero()                         |
 * | + getSaldo(), setSaldo()      (valida >= 0)        |
 * | + depositar($valor)                                |
 * | + sacar($valor)                                    |
 * | + exibir()                                         |
 * +----------------------------------------------------+
 */
class ContaBancaria
{
    private $titular = "";
    private $numero = "";
    private $saldo = 0;

    // Recebe 2 atributos obrigatórios (titular e numero) e saldo opcional
    public function __construct($titular, $numero, $saldo = 0)
    {
        $this->setTitular($titular);
        $this->setNumero($numero);
        $this->setSaldo($saldo);
    }

    public function getTitular() { return $this->titular; }

    // Setter com validação: exige pelo menos 2 caracteres
    public function setTitular($titular)
    {
        if (mb_strlen(trim($titular)) < 2) {
            echo "Erro: o titular precisa ter pelo menos 2 caracteres. Valor não alterado.\n";
            return;
        }
        $this->titular = $titular;
    }

    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }

    public function getSaldo() { return $this->saldo; }

    // Setter com validação: não aceita saldo negativo
    public function setSaldo($saldo)
    {
        if (!is_numeric($saldo) || $saldo < 0) {
            echo "Erro: saldo inválido ({$saldo}). Valor não alterado.\n";
            return;
        }
        $this->saldo = $saldo;
    }

    // Métodos próprios que fazem algo com os dados
    public function depositar($valor)
    {
        if ($valor <= 0) {
            echo "Erro: o depósito deve ser maior que zero.\n";
            return;
        }
        $this->saldo += $valor;
        echo "Depósito de R$ " . number_format($valor, 2, ',', '.') . " realizado na conta {$this->numero}.\n";
    }

    public function sacar($valor)
    {
        if ($valor <= 0 || $valor > $this->saldo) {
            echo "Saque de R$ " . number_format($valor, 2, ',', '.') . " recusado na conta {$this->numero}: saldo insuficiente.\n";
            return;
        }
        $this->saldo -= $valor;
        echo "Saque de R$ " . number_format($valor, 2, ',', '.') . " realizado na conta {$this->numero}.\n";
    }

    public function exibir()
    {
        echo "Conta {$this->numero} | Titular: {$this->titular} | Saldo: R$ " . number_format($this->saldo, 2, ',', '.') . "\n";
    }
}
