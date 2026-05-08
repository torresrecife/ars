<?php

function ars_report_post_string($key, $default = '') {
	return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

function ars_report_post_int($key, $default = 0) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : $default;
}

function ars_report_parse_period() {
	$mes = ars_report_post_int('mes', (int) date('m'));
	$ano = ars_report_post_int('ano', (int) date('Y'));

	if ($mes < 1 || $mes > 12) {
		$mes = (int) date('m');
	}

	if ($ano < 2000 || $ano > 2100) {
		$ano = (int) date('Y');
	}

	return array(
		'mes' => $mes,
		'mes_pad' => str_pad((string) $mes, 2, '0', STR_PAD_LEFT),
		'ano' => $ano,
	);
}

function ars_report_fetch_banco($conexao, $bancoId, $onlyActive = false) {
	$bancoId = (int) $bancoId;
	$sql = "SELECT banco_id, banco_cod, banco_name, banco_area, banco_status FROM bancos WHERE banco_id = ?";
	if ($onlyActive) {
		$sql .= " AND banco_status = 'Y'";
	}
	$sql .= " LIMIT 1";

	$stmt = mysqli_prepare($conexao, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'i', $bancoId);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$row = $result ? mysqli_fetch_assoc($result) : false;
	mysqli_stmt_close($stmt);

	return $row;
}

function ars_report_fetch_semana($conexao, $mes, $ano) {
	$mes = str_pad((string) ((int) $mes), 2, '0', STR_PAD_LEFT);
	$ano = (string) ((int) $ano);

	$stmt = mysqli_prepare($conexao, "SELECT * FROM semanas WHERE mes = ? AND ano = ? LIMIT 1");
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'ss', $mes, $ano);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$row = $result ? mysqli_fetch_assoc($result) : false;
	mysqli_stmt_close($stmt);

	return $row;
}

function ars_report_week_layout($semana) {
	$hasWeekFive = !empty($semana) && !empty($semana['ini_5']) && !empty($semana['fim_5']) && $semana['ini_5'] != 0 && $semana['fim_5'] != 0;

	return array(
		'nsem' => $hasWeekFive ? 5 : 4,
		'ncol_index' => $hasWeekFive ? 17 : 14,
		'ncol_geral' => $hasWeekFive ? 15 : 12,
	);
}

