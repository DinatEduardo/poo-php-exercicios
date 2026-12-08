<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

// Sem guardar em variáveis fora da classe
new Pedido("Ana", 100);
new Pedido("Bruno", 250.50);
new Pedido("Carla", 80);

echo "=== Todos os pedidos criados ===\n";
Pedido::listarTodos();
