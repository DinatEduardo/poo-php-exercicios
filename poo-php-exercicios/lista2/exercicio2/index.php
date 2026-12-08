<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

new Pedido("Ana", 100.50);
new Pedido("Bruno", 250.00);
new Pedido("Carla", 80.25);

echo "Pedidos criados: " . Pedido::$totalPedidos . "\n";
echo "Valor total vendido: R$ " . number_format(Pedido::$valorTotalVendido, 2, ',', '.') . "\n";
