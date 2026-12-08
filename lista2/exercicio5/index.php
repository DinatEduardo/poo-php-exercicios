<?php
header('Content-Type: text/plain; charset=utf-8');

/*
 * DIFERENÇA ENTRE self::$algo E $this->algo
 *
 * self::$algo  -> acessa um membro ESTÁTICO, que pertence à CLASSE. Existe uma
 *                 única cópia, compartilhada por todos os objetos, e pode ser
 *                 usado sem criar nenhum objeto.
 *
 * $this->algo  -> acessa um membro de INSTÂNCIA, que pertence a um OBJETO
 *                 específico. Cada objeto tem o seu valor. $this só existe
 *                 quando há um objeto, por isso NÃO existe dentro de métodos
 *                 static (que podem ser chamados sem objeto).
 */
class Exemplo
{
    public static $contador = 5;  // da classe
    public $nome = "Instância";   // do objeto

    // ERRO PROPOSITAL: método static tentando usar $this
    public static function metodoComErro()
    {
        return $this->nome;
    }

    // CORREÇÃO: método static usa self:: com membro estático
    public static function metodoCorrigido()
    {
        return self::$contador;
    }

    // Método de instância pode usar os dois
    public function metodoInstancia()
    {
        return $this->nome . " / contador da classe = " . self::$contador;
    }
}

echo "=== 1) Erro proposital ===\n";
try {
    Exemplo::metodoComErro();
} catch (Error $e) {
    // Mensagem esperada: "Using $this when not in object context"
    echo "Erro capturado: " . $e->getMessage() . "\n";
}

echo "\n=== 2) Código corrigido ===\n";
echo "metodoCorrigido(): " . Exemplo::metodoCorrigido() . "\n";

echo "\n=== 3) Método de instância (usa $this e self::) ===\n";
$obj = new Exemplo();
echo $obj->metodoInstancia() . "\n";
