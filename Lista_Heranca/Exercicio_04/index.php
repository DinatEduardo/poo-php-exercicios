<?php
header('Content-Type: text/plain; charset=utf-8');

class Produto
{
    public $nome;
    public $preco;
    public $codigo;

    public function __construct($nome, $preco, $codigo)
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->codigo = $codigo;
    }

    public function exibirProduto()
    {
        echo "[{$this->codigo}] {$this->nome} - R$ " . number_format($this->preco, 2, ',', '.') . "\n";
    }

    // Retorna true se aplicou o desconto, false se o percentual for inválido
    public function aplicarDesconto($percentual)
    {
        if (!is_numeric($percentual) || $percentual < 0 || $percentual > 100) {
            echo "Desconto inválido ({$percentual}%). O preço não foi alterado.\n";
            return false;
        }
        $this->preco -= $this->preco * ($percentual / 100);
        echo "Desconto de {$percentual}% aplicado com sucesso.\n";
        return true;
    }
}

class Livro extends Produto
{
    public $autor;
    public $isbn;

    public function __construct($nome, $preco, $codigo, $autor, $isbn)
    {
        parent::__construct($nome, $preco, $codigo);
        $this->autor = $autor;
        $this->isbn = $isbn;
    }
}

class Eletronico extends Produto
{
    public $marca;
    public $garantiaMeses;

    public function __construct($nome, $preco, $codigo, $marca, $garantiaMeses)
    {
        parent::__construct($nome, $preco, $codigo);
        $this->marca = $marca;
        $this->garantiaMeses = $garantiaMeses;
    }
}

$livro = new Livro("Clean Code", 100.00, "L001", "Robert C. Martin", "978-0132350884");
$eletronico = new Eletronico("Notebook", 2000.00, "E001", "Dell", 12);

echo "=== Livro: desconto de 10% (válido) ===\n";
echo "Antes: "; $livro->exibirProduto();
$livro->aplicarDesconto(10);
echo "Depois: "; $livro->exibirProduto();

echo "\n=== Eletrônico: desconto de 15% (válido) ===\n";
echo "Antes: "; $eletronico->exibirProduto();
$eletronico->aplicarDesconto(15);
echo "Depois: "; $eletronico->exibirProduto();

echo "\n=== Livro: desconto de -5% (inválido) ===\n";
echo "Antes: "; $livro->exibirProduto();
$livro->aplicarDesconto(-5);
echo "Depois: "; $livro->exibirProduto();
