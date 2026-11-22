<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Vérifie que la page racine redirige
     * correctement vers le tableau de bord.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);

        $response->assertRedirect(
            route('dash.overview')
        );
    }
}