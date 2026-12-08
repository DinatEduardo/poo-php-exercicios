<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

$pedido = new Pedido("Ana", 100);

echo "Cliente: " . $pedido->getCliente() . "\n";
echo "Valor dos produtos: R$ " . number_format($pedido->getValor(), 2, ',', '.') . "\n";
echo "Taxa de entrega: R$ " . number_format(Pedido::TAXA_ENTREGA, 2, ',', '.') . "\n";
echo "Total do pedido: R$ " . number_format($pedido->calcularTotal(), 2, ',', '.') . "\n";
