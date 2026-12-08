<?php
header('Content-Type: text/plain; charset=utf-8');

// Classe base (superclasse)
class Veiculo
{
    public $marca;
    public $modelo;
    public $ano;

    public function __construct($marca, $modelo, $ano)
    {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }

    public function exibirDados()
    {
        echo "Marca: {$this->marca} | Modelo: {$this->modelo} | Ano: {$this->ano}\n";
    }
}

// Carro herda de Veiculo
class Carro extends Veiculo
{
    public $quantidadePortas; // atributo ESPECÍFICO de Carro

    public function __construct($marca, $modelo, $ano, $quantidadePortas)
    {
        parent::__construct($marca, $modelo, $ano); // atributos HERDADOS
        $this->quantidadePortas = $quantidadePortas;
    }

    public function exibirDados()
    {
        parent::exibirDados();
        echo "Portas: {$this->quantidadePortas}\n";
    }
}

// Moto herda de Veiculo
class Moto extends Veiculo
{
    public $cilindradas; // atributo ESPECÍFICO de Moto

    public function __construct($marca, $modelo, $ano, $cilindradas)
    {
        parent::__construct($marca, $modelo, $ano); // atributos HERDADOS
        $this->cilindradas = $cilindradas;
    }

    public function exibirDados()
    {
        parent::exibirDados();
        echo "Cilindradas: {$this->cilindradas} cc\n";
    }
}

/*
 * Atributos herdados (de Veiculo): marca, modelo, ano e o método exibirDados()
 * Atributos específicos: Carro -> quantidadePortas | Moto -> cilindradas
 */

$carro = new Carro("Toyota", "Corolla", 2022, 4);
$moto = new Moto("Honda", "CB 500", 2021, 500);

echo "=== Carro ===\n";
$carro->exibirDados();
echo "\n=== Moto ===\n";
$moto->exibirDados();
