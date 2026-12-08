<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'ContaBancaria.php';

$conta1 = new ContaBancaria("Ana Souza", "0001-1", 1000);
$conta2 = new ContaBancaria("Bruno Lima", "0002-2");        // saldo padrão: 0
$conta3 = new ContaBancaria("Carla Dias", "0003-3", 500);

echo "=== Contas criadas ===\n";
$conta1->exibir();
$conta2->exibir();
$conta3->exibir();

echo "\n=== Operações ===\n";
$conta1->depositar(500);
$conta1->sacar(200);
$conta1->sacar(5000);     // recusado
$conta2->depositar(300);

echo "\n=== Validação no setter (inválido) ===\n";
$conta3->setTitular("A"); // recusado, continua "Carla Dias"

echo "\n=== Situação final ===\n";
$conta1->exibir();
$conta2->exibir();
$conta3->exibir();
