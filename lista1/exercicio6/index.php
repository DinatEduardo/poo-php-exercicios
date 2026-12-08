<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Produto.php';
require_once 'Pedido.php';

$produto = new Produto();
$produto->definirDados("Teclado Mecânico", 250.00);

$pedido = new Pedido();
$pedido->definirDados("Ana Souza", $produto, 2);

$produto->exibir();
$pedido->exibir();
