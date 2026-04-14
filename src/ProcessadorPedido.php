<?php

namespace App;

class ProcessadorPedido
{
    private $calculadora;

    public function __construct(CalculadoraDesconto $calculadora)
    {
        $this->calculadora = $calculadora;
    }

    public function finalizarPedido(float $valor, string $tipoCliente)
    {
        $valorComDesconto = $this->calculadora->calcular($valor, $tipoCliente);
        
        // Simulando salvar em um banco/arquivo
        $log = "Pedido processado. Valor final: R$ " . $valorComDesconto;
        file_put_contents('pedidos.log', $log);

        return $valorComDesconto;
    }
}