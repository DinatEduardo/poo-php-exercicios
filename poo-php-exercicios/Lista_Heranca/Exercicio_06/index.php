<?php
header('Content-Type: text/plain; charset=utf-8');

// Nível 1
class Pessoa
{
    public $nome;
    public $email;

    public function __construct($nome, $email)
    {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function apresentar() // declarado em Pessoa
    {
        echo "Olá, eu sou {$this->nome} ({$this->email}).\n";
    }
}

// Nível 2: herda de Pessoa
class Funcionario extends Pessoa
{
    public $salario;
    public $matricula;

    public function __construct($nome, $email, $salario, $matricula)
    {
        parent::__construct($nome, $email);
        $this->salario = $salario;
        $this->matricula = $matricula;
    }

    public function trabalhar() // declarado em Funcionario
    {
        echo "{$this->nome} (matrícula {$this->matricula}) está trabalhando.\n";
    }
}

// Nível 3: herda de Funcionario
class Programador extends Funcionario
{
    public $linguagemPrincipal;

    public function __construct($nome, $email, $salario, $matricula, $linguagemPrincipal)
    {
        parent::__construct($nome, $email, $salario, $matricula);
        $this->linguagemPrincipal = $linguagemPrincipal;
    }

    public function programar() // declarado em Programador
    {
        echo "{$this->nome} está programando em {$this->linguagemPrincipal}.\n";
    }
}

// Nível 3: herda de Funcionario
class Designer extends Funcionario
{
    public $ferramentaPrincipal;

    public function __construct($nome, $email, $salario, $matricula, $ferramentaPrincipal)
    {
        parent::__construct($nome, $email, $salario, $matricula);
        $this->ferramentaPrincipal = $ferramentaPrincipal;
    }

    public function criarLayout() // declarado em Designer
    {
        echo "{$this->nome} está criando um layout no {$this->ferramentaPrincipal}.\n";
    }
}

$prog = new Programador("Lucas Mendes", "lucas@email.com", 7000, "F-1001", "PHP");

$prog->apresentar(); // declarado em Pessoa (herdado por 2 níveis)
$prog->trabalhar();  // declarado em Funcionario (herdado de 1 nível)
$prog->programar();  // declarado em Programador (própria classe)

/*
 * Onde cada método foi declarado:
 *  - apresentar() -> classe Pessoa
 *  - trabalhar()  -> classe Funcionario
 *  - programar()  -> classe Programador
 *  - criarLayout() -> classe Designer
 */
