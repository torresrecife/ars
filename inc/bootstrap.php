<?php

if (!defined('ARS_BOOTSTRAP_LOADED')) {
	define('ARS_BOOTSTRAP_LOADED', true);

	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	$arsConfig = require __DIR__ . '/config.php';

	date_default_timezone_set($arsConfig['app']['timezone']);
	ini_set('display_errors', $arsConfig['app']['display_errors'] ? '1' : '0');
	error_reporting($arsConfig['app']['display_errors'] ? E_ALL : 0);

	$_SG = array(
		'conectaServidor' => true,
		'caseSensitive' => $arsConfig['auth']['case_sensitive'],
		'validaSempre' => $arsConfig['auth']['validate_always'],
		'paginaLogin' => $arsConfig['auth']['login_page'],
		'tabela' => $arsConfig['auth']['user_table'],
		'servidor' => $arsConfig['db']['mysql']['host'],
		'usuario' => $arsConfig['db']['mysql']['user'],
		'senha' => $arsConfig['db']['mysql']['pass'],
		'banco' => $arsConfig['db']['mysql']['name'],
	);

	$conexao4 = null;
	if ($_SG['conectaServidor'] == true) {
		$conexao4 = mysqli_connect(
			$arsConfig['db']['mysql']['host'],
			$arsConfig['db']['mysql']['user'],
			$arsConfig['db']['mysql']['pass'],
			$arsConfig['db']['mysql']['name']
		);
		if (!$conexao4) {
			die("MySQL: Nao foi possivel conectar-se ao servidor [" . $arsConfig['db']['mysql']['host'] . "].");
		}
	}

	$waitStartMinute = (int) $arsConfig['maintenance']['neo_replica_wait_start_minute'];
	$waitEndMinute = (int) $arsConfig['maintenance']['neo_replica_wait_end_minute'];
	$currentMinute = (int) date('i');
	if ($currentMinute >= $waitStartMinute && $currentMinute < $waitEndMinute) {
		echo "<meta http-equiv='refresh' content='30'>";
		echo "<div align='center' style='margin-top:50px; height:50px;font-size:18pt'>";
		echo "Aguarde a atualizacao do sistema. Tente novamente em 2 minutos";
		echo "</div>";
		exit;
	}

	$sqlSrvConfig = $arsConfig['db']['sqlsrv'];
	$connectionInfo = array(
		'UID' => $sqlSrvConfig['user'],
		'PWD' => $sqlSrvConfig['pass'],
		'Database' => $sqlSrvConfig['name'],
	);
	$conexao1 = sqlsrv_connect($sqlSrvConfig['host'], $connectionInfo);

	if (!$conexao1) {
		echo "Connection could not be established.<br/>";
		die(print_r(sqlsrv_errors(), true));
	}
}
