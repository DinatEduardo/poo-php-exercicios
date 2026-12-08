<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';
require_once 'Formatador.php';

$p1 = new Pedido("Ana", 100);
$p2 = new Pedido("Bruno", 250);
$p3 = new Pedido("Carla", 80);

foreach ([$p1, $p2, $p3] as $p) {
    echo $p->getCliente() . ": produtos " . Formatador::moeda($p->getValor())
        . " | total com entrega " . Formatador::moeda($p->calcularTotal()) . "\n";
}

echo "\nTotal de pedidos criados: " . Pedido::$totalPedidos . "\n";
echo "Taxa de entrega (constante): " . Formatador::moeda(Pedido::TAXA_ENTREGA) . "\n";
