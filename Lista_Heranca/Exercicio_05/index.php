<?php
header('Content-Type: text/plain; charset=utf-8');

function brl($v)
{
    return "R$ " . number_format($v, 2, ',', '.');
}

class ContaBancaria
{
    public $titular;
    protected $saldo;

    public function __construct($titular, $saldo = 0)
    {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function depositar($valor)
    {
        if ($valor <= 0) {
            echo "Depósito recusado: valor inválido.\n";
            return false;
        }
        $this->saldo += $valor;
        echo "Depósito de " . brl($valor) . " realizado.\n";
        return true;
    }

    // Operação básica: não permite sacar mais do que o saldo disponível
    public function sacar($valor)
    {
        if ($valor <= 0 || $valor > $this->saldo) {
            echo "Saque de " . brl($valor) . " RECUSADO: saldo insuficiente.\n";
            return false;
        }
        $this->saldo -= $valor;
        echo "Saque de " . brl($valor) . " realizado.\n";
        return true;
    }

    public function consultarSaldo()
    {
        return $this->saldo;
    }
}

class ContaCorrente extends ContaBancaria
{
    public $limite;

    public function __construct($titular, $saldo, $limite)
    {
        parent::__construct($titular, $saldo);
        $this->limite = $limite;
    }

    // Permite sacar usando saldo + limite
    public function usarLimite($valor)
    {
        if ($valor <= 0 || $valor > $this->saldo + $this->limite) {
            echo "Uso de limite RECUSADO para " . brl($valor) . ".\n";
            return false;
        }
        $this->saldo -= $valor; // saldo pode ficar negativo (limite em uso)
        echo "Saque de " . brl($valor) . " com uso de limite realizado.\n";
        return true;
    }
}

class ContaPoupanca extends ContaBancaria
{
    public $taxaRendimento; // em %

    public function __construct($titular, $saldo, $taxaRendimento)
    {
        parent::__construct($titular, $saldo);
        $this->taxaRendimento = $taxaRendimento;
    }

    public function aplicarRendimento()
    {
        $rendimento = $this->saldo * ($this->taxaRendimento / 100);
        $this->saldo += $rendimento;
        echo "Rendimento de " . brl($rendimento) . " aplicado.\n";
    }
}

echo "=== Cenário válido (Conta Corrente) ===\n";
$conta = new ContaCorrente("João Silva", 1000.00, 500.00);
echo "Saldo inicial: " . brl($conta->consultarSaldo()) . "\n";
$conta->depositar(500.00);
$conta->sacar(200.00);
echo "Saldo atual: " . brl($conta->consultarSaldo()) . "\n";

echo "\n=== Cenário inválido: saque de R$ 2.000,00 ===\n";
$conta->sacar(2000.00);
echo "Saldo permaneceu: " . brl($conta->consultarSaldo()) . "\n";

echo "\n=== Extras: limite e poupança ===\n";
$conta->usarLimite(1500.00);
echo "Saldo após usar limite: " . brl($conta->consultarSaldo()) . "\n";
$poupanca = new ContaPoupanca("Maria Souza", 1000.00, 1);
$poupanca->aplicarRendimento();
echo "Saldo poupança: " . brl($poupanca->consultarSaldo()) . "\n";
