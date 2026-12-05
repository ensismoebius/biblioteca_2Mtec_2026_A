<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class AcessibilidadeComponentesTest extends TestCase
{
    public function test_campo_associa_label_e_atributos_obrigatorios(): void
    {
        view()->share('errors', new ViewErrorBag);

        $html = Blade::render('<x-campo name="titulo" label="Título" ajuda="Nome do livro" :required="true" />');

        $this->assertStringContainsString('for="titulo"', $html);
        $this->assertStringContainsString('id="titulo"', $html);
        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('aria-required="true"', $html);
        $this->assertStringContainsString('aria-describedby="titulo-ajuda"', $html);
        $this->assertStringContainsString('id="titulo-ajuda"', $html);
    }

    public function test_campo_associa_mensagem_de_erro_com_aria_describedby(): void
    {
        $errorBag = new ViewErrorBag;
        $errorBag->put('default', new MessageBag(['titulo' => 'O campo título é obrigatório.']));
        view()->share('errors', $errorBag);

        $html = Blade::render('<x-campo name="titulo" label="Título" />');

        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('aria-describedby="titulo-erro"', $html);
        $this->assertStringContainsString('id="titulo-erro"', $html);
        $this->assertStringContainsString('O campo título é obrigatório.', $html);
    }
}
