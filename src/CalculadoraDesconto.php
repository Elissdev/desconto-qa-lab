<?php

namespace App;

class CalculadoraDesconto{
    /**
     * Calcula o desconto baseado no tipo de cliente.
     * VIP ganha 20% e Comum ganha 10%.
     */
    public function calcular(float $valor, string $tipoCliente): float
    {
        if ($tipoCliente === 'VIP') {
            // Aplica 20% de desconto
            return $valor - ($valor * 0.20);
        }

        if ($tipoCliente === 'Comum') {
            // Aplica 10% de desconto
            return $valor - ($valor * 0.10);
        }

        // Se não for nenhum dos dois, não tem desconto
        return $valor;
    }
}