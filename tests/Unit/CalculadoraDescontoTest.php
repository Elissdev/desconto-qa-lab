<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\CalculadoraDesconto;

class CalculadoraDescontoTest extends TestCase
{
    /**
     * Testa se o desconto para cliente VIP é de 20%
     */
    public function test_deve_aplicar_vinte_por_cento_de_desconto_para_cliente_vip()
    {
        // 1. Preparação 
        $calculadora = new CalculadoraDesconto();
        $valorCompra = 100.00;
        $tipoCliente = 'VIP';
        $resultadoEsperado = 80.00; // 100 - 20% = 80

        // 2. Execução 
        $resultadoReal = $calculadora->calcular($valorCompra, $tipoCliente);

        // 3. Verificação 
        $this->assertEquals($resultadoEsperado, $resultadoReal);
    }

    /**
     * Testa se o desconto para cliente Comum é de 10%
     */
    public function test_deve_aplicar_dez_por_cento_de_desconto_para_cliente_comum()
    {
        $calculadora = new CalculadoraDesconto();
        $resultadoReal = $calculadora->calcular(100.00, 'Comum');
        
        // Esperamos 90 (100 - 10%)
        $this->assertEquals(90.00, $resultadoReal);
    }

    /**
     * Testa se não aplica desconto para tipos de cliente desconhecidos
     */
    public function test_nao_deve_aplicar_desconto_para_cliente_desconhecido()
    {
        $calculadora = new CalculadoraDesconto();
        $resultadoReal = $calculadora->calcular(100.00, 'Visitante');
        
        // Esperamos 100 (sem desconto)
        $this->assertEquals(100.00, $resultadoReal);
    }
}