<?php
header('Content-Type: text/plain; charset=utf-8');

/*
 * HIERARQUIA:
 *
 *            Entrega
 *     (codigo, destino, distancia,
 *      exibirDados(), realizarEntrega())
 *          /               \
 *   EntregaMoto          EntregaDrone
 *  (placa, entregador)   (modeloDrone, autonomiaKm)
 *
 * Herdados por ambas: codigo, destino, distancia, exibirDados()
 * Específicos de EntregaMoto: placa, entregador (e sua versão de realizarEntrega())
 * Específicos de EntregaDrone: modeloDrone, autonomiaKm (e sua versão de realizarEntrega())
 */

class Entrega
{
    public $codigo;
    public $destino;
    public $distancia; // em km

    public function __construct($codigo, $destino, $distancia)
    {
        $this->codigo = $codigo;
        $this->destino = $destino;
        $this->distancia = $distancia;
    }

    public function exibirDados()
    {
        echo "Entrega {$this->codigo} | Destino: {$this->destino} | Distância: {$this->distancia} km\n";
    }

    public function realizarEntrega()
    {
        echo "Entrega {$this->codigo} realizada.\n";
        return true;
    }
}

class EntregaMoto extends Entrega
{
    public $placa;
    public $entregador;

    public function __construct($codigo, $destino, $distancia, $placa, $entregador)
    {
        parent::__construct($codigo, $destino, $distancia);
        $this->placa = $placa;
        $this->entregador = $entregador;
    }

    public function realizarEntrega()
    {
        echo "Entrega {$this->codigo} realizada de moto (placa {$this->placa}) por {$this->entregador} para {$this->destino}.\n";
        return true;
    }
}

class EntregaDrone extends Entrega
{
    const DISTANCIA_MAXIMA = 20; // km

    public $modeloDrone;
    public $autonomiaKm;

    public function __construct($codigo, $destino, $distancia, $modeloDrone, $autonomiaKm)
    {
        parent::__construct($codigo, $destino, $distancia);
        $this->modeloDrone = $modeloDrone;
        $this->autonomiaKm = $autonomiaKm;
    }

    public function realizarEntrega()
    {
        if ($this->distancia > self::DISTANCIA_MAXIMA) {
            echo "Entrega {$this->codigo} RECUSADA: {$this->distancia} km excede o limite de " . self::DISTANCIA_MAXIMA . " km para drones.\n";
            return false;
        }
        echo "Entrega {$this->codigo} realizada pelo drone {$this->modeloDrone} para {$this->destino} ({$this->distancia} km).\n";
        return true;
    }
}

echo "=== Entrega por moto ===\n";
$moto = new EntregaMoto("M001", "Centro", 12, "ABC-1D23", "Rafael");
$moto->exibirDados();
$moto->realizarEntrega();

echo "\n=== Drone: 8 km (válido) ===\n";
$droneValido = new EntregaDrone("D001", "Bairro Norte", 8, "SkyX 200", 25);
$droneValido->exibirDados();
$droneValido->realizarEntrega();

echo "\n=== Drone: 25 km (inválido) ===\n";
$droneInvalido = new EntregaDrone("D002", "Zona Rural", 25, "SkyX 200", 25);
$droneInvalido->exibirDados();
$droneInvalido->realizarEntrega();
