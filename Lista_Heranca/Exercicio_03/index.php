<?php
header('Content-Type: text/plain; charset=utf-8');

class Pessoa
{
    public $nome;
    public $idade;
    public $email;

    public function __construct($nome, $idade, $email)
    {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->email = $email;
    }

    public function apresentar()
    {
        echo "Olá, eu sou {$this->nome}, tenho {$this->idade} anos. E-mail: {$this->email}\n";
    }
}

class Aluno extends Pessoa
{
    public $matricula;
    public $curso;

    public function __construct($nome, $idade, $email, $matricula, $curso)
    {
        parent::__construct($nome, $idade, $email);
        $this->matricula = $matricula;
        $this->curso = $curso;
    }

    public function estudar()
    {
        echo "{$this->nome} (matrícula {$this->matricula}) está estudando {$this->curso}.\n";
    }
}

class Professor extends Pessoa
{
    public $especialidade;
    public $salario;

    public function __construct($nome, $idade, $email, $especialidade, $salario)
    {
        parent::__construct($nome, $idade, $email);
        $this->especialidade = $especialidade;
        $this->salario = $salario;
    }

    public function ministrarAula()
    {
        echo "{$this->nome} está ministrando aula de {$this->especialidade}.\n";
    }
}

$aluno1 = new Aluno("Ana Costa", 20, "ana@email.com", "2026001", "Sistemas de Informação");
$aluno2 = new Aluno("Bruno Alves", 22, "bruno@email.com", "2026002", "Engenharia de Software");
$professor = new Professor("Marcos Rocha", 45, "marcos@email.com", "Banco de Dados", 8500);

echo "=== Aluno 1 ===\n";
$aluno1->apresentar();
$aluno1->estudar();

echo "\n=== Aluno 2 ===\n";
$aluno2->apresentar();
$aluno2->estudar();

echo "\n=== Professor ===\n";
$professor->apresentar();
$professor->ministrarAula();

/*
 * apresentar() funciona em Aluno e Professor porque foi declarado na classe
 * Pessoa e ambas usam "extends Pessoa". Com a herança, as subclasses recebem
 * automaticamente os atributos e métodos públicos da superclasse, sem precisar
 * reescrevê-los.
 */
