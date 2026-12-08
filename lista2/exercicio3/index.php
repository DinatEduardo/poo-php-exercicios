<?php
header('Content-Type: text/plain; charset=utf-8');
require_once 'Formatador.php';

// Chamadas diretas pela classe, SEM new
echo "Moeda: " . Formatador::moeda(1234.5) . "\n";
echo "Maiúsculas: " . Formatador::paraMaiusculas("pedido do cliente") . "\n";
echo "ana@email.com é válido? " . (Formatador::validarEmail("ana@email.com") ? "sim" : "não") . "\n";
echo "email-invalido é válido? " . (Formatador::validarEmail("email-invalido") ? "sim" : "não") . "\n";
