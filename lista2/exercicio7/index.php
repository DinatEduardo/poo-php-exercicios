<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Pedido.php';

$p1 = new Pedido("Ana");                          // padrão: pendente
$p2 = new Pedido("Bruno", Pedido::STATUS_PAGO);   // criado já como pago
$p3 = new Pedido("Carla");
$p3->setStatus(Pedido::STATUS_ENVIADO);           // alterado depois

foreach ([$p1, $p2, $p3] as $p) {
    echo $p->getCliente() . " -> " . $p->getStatus() . "\n";
}

// Comparações também usam a constante, não texto solto
echo "\nBruno está pago? " . ($p2->getStatus() === Pedido::STATUS_PAGO ? "sim" : "não") . "\n";
