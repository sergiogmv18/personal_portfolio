<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_portuguese_brazilian_browser_gets_the_portuguese_portfolio(): void
    {
        $this->withHeaders([
            'Accept-Language' => 'pt-BR,pt;q=0.9,en;q=0.8',
        ])->get('/')
            ->assertOk()
            ->assertSessionHas('locale', 'pt-br')
            ->assertSee('<html lang="pt-br">', false)
            ->assertSee('Trabalhos selecionados');
    }

    public function test_unsupported_browser_language_falls_back_to_english(): void
    {
        $this->withHeaders([
            'Accept-Language' => 'fr-FR,fr;q=0.9',
        ])->get('/')
            ->assertOk()
            ->assertSessionHas('locale', 'en')
            ->assertSee('<html lang="en">', false)
            ->assertSee('Selected work');
    }

    public function test_portuguese_can_be_selected_manually(): void
    {
        $this->from('/')->get('/change-language/pt-br')
            ->assertRedirect('/')
            ->assertSessionHas('locale', 'pt-br');
    }
}
