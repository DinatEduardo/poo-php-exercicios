<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

// Objeto criado sem usar new fora da classe
$pedido = Pedido::criarPadrao();

echo "É objeto da classe Pedido? " . ($pedido instanceof Pedido ? "sim" : "não") . "\n";
echo "Classe: " . get_class($pedido) . "\n";
echo "Cliente: " . $pedido->getCliente() . "\n";
echo "Valor: " . $pedido->getValor() . "\n";

// Funciona como qualquer objeto normal
$pedido->setCliente("Ana");
$pedido->setValor(150);
echo "Depois de alterar: " . $pedido->getCliente() . " - " . $pedido->getValor() . "\n";
