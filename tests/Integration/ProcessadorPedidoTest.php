<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\CalculadoraDesconto;
use App\ProcessadorPedido;

class ProcessadorPedidoTest extends TestCase
{
    public function test_deve_processar_pedido_e_gerar_arquivo_de_log()
    {
        // Preparação
        $calculadora = new CalculadoraDesconto();
        $processador = new ProcessadorPedido($calculadora);
        
        // Execução
        $processador->finalizarPedido(100.00, 'VIP');

        // Verificação de Integração
        $this->assertFileExists('pedidos.log');
        
        // O conteúdo do arquivo está correto?
        $conteudo = file_get_contents('pedidos.log');
        $this->assertStringContainsString('80', $conteudo);

        // Limpeza 
        unlink('pedidos.log');
    }

    public function test_deve_finalizar_pedido_usando_um_mock_da_calculadora()
    {
        // 1. Criei o "Dublê" (Mock) da classe CalculadoraDesconto
        $calculadoraMock = $this->createMock(CalculadoraDesconto::class);

        // 2. Configurei o dublê: 
        // "Quando alguém chamar o método 'calcular', não importa o que aconteça, responda 50.00"
        $calculadoraMock->method('calcular')
                        ->willReturn(50.00);

        // 3. Injeto o dublê no Processador
        $processador = new ProcessadorPedido($calculadoraMock);
        
        // 4. Executo o método que quero testar
        $resultado = $processador->finalizarPedido(100.00, 'VIP');

        // 5. Verificação
        // Note que, mesmo sendo VIP (que deveria ser 80), o resultado será 50 
        // porque o Dublê obedece cegamente o que configurei!
        $this->assertEquals(50.00, $resultado);
        
        // Limpeza do arquivo que o processador cria
        if (file_exists('pedidos.log')) {
            unlink('pedidos.log');
        }
    }

}