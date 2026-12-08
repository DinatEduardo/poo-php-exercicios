<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

$p1 = new Pedido("Ana", 100);
$p2 = new Pedido("Bruno", 250);
$p3 = new Pedido("Carla", 80);

// Exibido de fora da classe com ::
echo "Total de pedidos criados: " . Pedido::$totalPedidos . "\n";
