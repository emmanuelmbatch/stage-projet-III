<?php

namespace Tests\Feature;

use App\Models\Incident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class IncidentMonthlyChartTest extends TestCase
{
    use RefreshDatabase;

    private function createIncident(string $date): void
    {
        Incident::create([
            'title' => 'Incident du '.$date,
            'severity' => 'Critique',
            'status' => 'Ouvert',
            'occurred_at' => $date,
        ]);
    }

    public function test_current_month_uses_current_year_and_stops_at_today(): void
    {
        $this->travelTo(Carbon::parse('2026-11-22 15:00:00'));
        $this->createIncident('2026-11-01 09:00:00');
        $this->createIncident('2026-11-22 10:00:00');
        $this->createIncident('2025-11-22 10:00:00');
        $this->createIncident('2026-10-30 10:00:00');

        $response = $this->getJson(route('incidents.chart-data'));
        $response->assertOk()
            ->assertJsonPath('period', '2026-11')
            ->assertJsonCount(22, 'series')
            ->assertJsonPath('series.0.date', '2026-11-01')
            ->assertJsonPath('series.0.count', 1)
            ->assertJsonPath('series.21.date', '2026-11-22')
            ->assertJsonPath('series.21.count', 1);

        $this->get(route('incidents.index'))
            ->assertOk()
            ->assertSee('Incidents par jour')
            ->assertSee('2026-11');
    }

    public function test_historical_month_has_all_days_and_only_its_incidents(): void
    {
        $this->travelTo(Carbon::parse('2026-11-22 15:00:00'));
        $this->createIncident('2025-12-10 08:00:00');
        $this->createIncident('2025-12-10 09:00:00');
        $this->createIncident('2026-12-10 08:00:00');

        $this->getJson(route('incidents.chart-data', ['period' => '2025-12']))
            ->assertOk()
            ->assertJsonCount(31, 'series')
            ->assertJsonPath('series.9.date', '2025-12-10')
            ->assertJsonPath('series.9.count', 2);
    }

    public function test_chart_moves_to_new_month_without_fixed_year(): void
    {
        $this->travelTo(Carbon::parse('2026-12-01 00:05:00'));
        $this->createIncident('2026-12-01 00:03:00');

        $this->getJson(route('incidents.chart-data'))
            ->assertOk()
            ->assertJsonPath('period', '2026-12')
            ->assertJsonCount(1, 'series')
            ->assertJsonPath('series.0.count', 1);
    }

    public function test_invalid_period_is_rejected(): void
    {
        $this->getJson(route('incidents.chart-data', ['period' => '2026-99']))
            ->assertUnprocessable();
    }
}
