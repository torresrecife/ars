<?php

namespace Tests\Unit;

use App\Repositories\NeoDetailRepository;
use Tests\TestCase;

/**
 * KANARS1-4: a v_Processo tem uma linha por contrato, entao o detalhe de faturamento repetia o
 * lancamento de processo com dois contratos. As consultas devem devolver uma linha por lancamento.
 */
class NeoDetailRepositoryTest extends TestCase
{
	private function repository(): NeoDetailRepository
	{
		return new class(null) extends NeoDetailRepository {
			public array $queries = array();

			protected function fetchAll($query)
			{
				$this->queries[] = $query;

				return array();
			}
		};
	}

	private function assertOneRowPerLancamento(string $query): void
	{
		$this->assertStringContainsString('ROW_NUMBER() OVER (PARTITION BY l.CodigoLancamento ORDER BY p.NumeroContratoNeoCobranca) AS ars_linha_contrato', $query);
		$this->assertStringContainsString('WHERE x.ars_linha_contrato = 1', $query);
		$this->assertStringContainsString('ORDER BY x.ars_ordem_evento ASC', $query);
		$this->assertSame(1, substr_count($query, 'ROW_NUMBER()'));
	}

	public function test_financial_details_by_codes_returns_one_row_per_lancamento(): void
	{
		$repository = $this->repository();
		$repository->financialDetails(array(3834260, 3834270));

		$this->assertCount(1, $repository->queries);
		$this->assertStringContainsString('l.CodigoLancamento IN (3834260,3834270)', $repository->queries[0]);
		$this->assertOneRowPerLancamento($repository->queries[0]);
	}

	public function test_financial_details_by_context_returns_one_row_per_lancamento(): void
	{
		$repository = $this->repository();
		$repository->financialDetailsByContext(array('HONORARIOS DE EXITO'), array('SAFRA'), 'IN', 11, 2026);

		$this->assertCount(1, $repository->queries);
		$this->assertStringContainsString("p.Carteira IN ('SAFRA')", $repository->queries[0]);
		$this->assertOneRowPerLancamento($repository->queries[0]);
	}
}
