<?php

namespace Tests\Feature;

use App\Models\Incident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidentFiltersTest extends TestCase
{
    use RefreshDatabase;

    private function incident(
        string $title,
        string $status,
        string $severity
    ): Incident {
        return Incident::create([
            'title' => $title,
            'status' => $status,
            'severity' => $severity,
            'occurred_at' => now(),
        ]);
    }

    public function test_unfiltered_list_preserves_existing_content(): void
    {
        $this->incident('Incident témoin Alpha', 'Ouvert', 'Faible');
        $this->incident('Incident témoin Beta', 'Résolu', 'Critique');

        $this->get(route('incidents.index'))
            ->assertOk()
            ->assertSee('Incident témoin Alpha')
            ->assertSee('Incident témoin Beta')
            ->assertSee('incidentsChart')
            ->assertSee('MTTD')
            ->assertSee('Export CSV');
    }

    public function test_filters_by_status(): void
    {
        $this->incident('Ticket ouvert unique', 'Ouvert', 'Faible');
        $this->incident('Ticket résolu unique', 'Résolu', 'Faible');

        $this->get(route('incidents.index', [
            'status' => 'Ouvert'
        ]))
            ->assertOk()
            ->assertSee('Ticket ouvert unique')
            ->assertDontSee('Ticket résolu unique');
    }

    public function test_combines_status_severity_and_search_without_or_bypass(): void
    {
        $this->incident('Alerte critique ciblée', 'En cours', 'Critique');
        $this->incident('Alerte faible exclue', 'En cours', 'Faible');
        $this->incident('Alerte critique résolue', 'Résolu', 'Critique');
        $this->incident('Incident sans mot-clé', 'En cours', 'Critique');

        $this->get(route('incidents.index', [
            's' => 'Alerte',
            'status' => 'En cours',
            'severity' => 'Critique',
        ]))
            ->assertOk()
            ->assertSee('Alerte critique ciblée')
            ->assertDontSee('Alerte faible exclue')
            ->assertDontSee('Alerte critique résolue')
            ->assertDontSee('Incident sans mot-clé');
    }

    public function test_pagination_keeps_active_filters(): void
    {
        for ($i = 1; $i <= 21; $i++) {
            $this->incident(
                sprintf('Ticket paginé %02d', $i),
                'Ouvert',
                'Critique'
            );
        }

        $this->incident('Ticket hors filtre', 'Résolu', 'Critique');

        $this->get(route('incidents.index', [
            'status' => 'Ouvert',
            'severity' => 'Critique'
        ]))
            ->assertOk()
            ->assertSee('page=2')
            ->assertSee('status=Ouvert')
            ->assertDontSee('Ticket hors filtre');
    }

    public function test_rejects_unknown_status_or_severity(): void
    {
        $this->get(route('incidents.index', [
            'status' => 'Non reconnu'
        ]))
            ->assertSessionHasErrors('status');

        $this->get(route('incidents.index', [
            'severity' => 'Extrême'
        ]))
            ->assertSessionHasErrors('severity');
    }
}
