<?php
header('Content-Type: text/plain; charset=utf-8');

class Funcionario
{
    public $nome;
    public $cpf;
    public $salario;

    public function __construct($nome, $cpf, $salario)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->salario = $salario;
    }

    public function exibirFuncionario()
    {
        echo "Nome: {$this->nome} | CPF: {$this->cpf} | Salário: R$ " . number_format($this->salario, 2, ',', '.') . "\n";
    }
}

class Gerente extends Funcionario
{
    public $setor;

    public function __construct($nome, $cpf, $salario, $setor)
    {
        parent::__construct($nome, $cpf, $salario);
        $this->setor = $setor;
    }

    public function realizarReuniao()
    {
        echo "{$this->nome} está realizando uma reunião no setor {$this->setor}.\n";
    }
}

class Desenvolvedor extends Funcionario
{
    public $linguagem;

    public function __construct($nome, $cpf, $salario, $linguagem)
    {
        parent::__construct($nome, $cpf, $salario);
        $this->linguagem = $linguagem;
    }

    public function programar()
    {
        echo "{$this->nome} está programando em {$this->linguagem}.\n";
    }
}

$gerente = new Gerente("Carla Souza", "111.111.111-11", 9000, "Tecnologia");
$dev = new Desenvolvedor("Pedro Lima", "222.222.222-22", 6000, "PHP");

echo "=== Gerente (método herdado + específico) ===\n";
$gerente->exibirFuncionario();
$gerente->realizarReuniao();

echo "\n=== Desenvolvedor (método herdado + específico) ===\n";
$dev->exibirFuncionario();
$dev->programar();

// Teste separado: programar() em um Gerente
echo "\n=== Chamando programar() em um Gerente ===\n";
try {
    $gerente->programar();
} catch (Error $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
/*
 * Explicação: programar() foi declarado apenas em Desenvolvedor. Gerente e
 * Desenvolvedor são classes irmãs (ambas filhas de Funcionario); uma não herda
 * da outra. Por isso Gerente não possui programar() e o PHP lança um Error
 * ("Call to undefined method Gerente::programar()").
 */
