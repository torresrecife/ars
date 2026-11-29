<?php

namespace Tests\Feature;

use App\Repositories\MainPageRepository;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Filtro "Setor" da tela Producao: o ADM ve todos os setores ativos, o GER/USU com setor ve so o
 * dele e o GER/USU sem setor (0) ve todos, como o relatorio ja trata (relato da Ranny, KANARS1-3).
 */
class ProductionSectorFilterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');

        DB::table('area')->insert(array(
            array('area_id' => 1, 'area_nome' => 'RCJ-Varejo', 'area_status' => 'Y'),
            array('area_id' => 2, 'area_nome' => 'RCJ-Atacado', 'area_status' => 'Y'),
            array('area_id' => 3, 'area_nome' => 'Antigo', 'area_status' => 'N'),
        ));
    }

    private function areaIds($level, $sectorId): array
    {
        $areas = app(MainPageRepository::class)->listAreasForProduction($level, $sectorId);

        return array_map(fn ($area) => (int) $area['area_id'], $areas);
    }

    public function test_admin_sees_all_active_sectors(): void
    {
        $this->assertSame(array(2, 1), $this->areaIds('ADM', 1));
    }

    public function test_manager_with_sector_sees_only_own_sector(): void
    {
        $this->assertSame(array(1), $this->areaIds('GER', 1));
    }

    public function test_manager_without_sector_sees_all_active_sectors(): void
    {
        $this->assertSame(array(2, 1), $this->areaIds('GER', 0));
        $this->assertSame(array(2, 1), $this->areaIds('USU', 0));
    }
}
