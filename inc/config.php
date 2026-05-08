<?php

$arsDefaultConfig = array(
	'app' => array(
		'timezone' => 'America/Recife',
		'display_errors' => false,
	),
	'auth' => array(
		'case_sensitive' => false,
		'validate_always' => true,
		'login_page' => 'index.php',
		'user_table' => 'usuarios',
	),
	'db' => array(
		'mysql' => array(
			'host' => getenv('ARS_MYSQL_HOST') ? getenv('ARS_MYSQL_HOST') : '',
			'user' => getenv('ARS_MYSQL_USER') ? getenv('ARS_MYSQL_USER') : '',
			'pass' => getenv('ARS_MYSQL_PASS') ? getenv('ARS_MYSQL_PASS') : '',
			'name' => getenv('ARS_MYSQL_DB') ? getenv('ARS_MYSQL_DB') : '',
		),
		'sqlsrv' => array(
			'host' => getenv('ARS_SQLSRV_HOST') ? getenv('ARS_SQLSRV_HOST') : '',
			'user' => getenv('ARS_SQLSRV_USER') ? getenv('ARS_SQLSRV_USER') : '',
			'pass' => getenv('ARS_SQLSRV_PASS') ? getenv('ARS_SQLSRV_PASS') : '',
			'name' => getenv('ARS_SQLSRV_DB') ? getenv('ARS_SQLSRV_DB') : '',
		),
	),
	'maintenance' => array(
		'neo_replica_wait_start_minute' => 0,
		'neo_replica_wait_end_minute' => 3,
	),
);

$arsLocalConfig = array();
$arsLocalConfigFile = __DIR__ . '/config.local.php';
if (file_exists($arsLocalConfigFile)) {
	$arsLocalConfig = include $arsLocalConfigFile;
	if (!is_array($arsLocalConfig)) {
		$arsLocalConfig = array();
	}
}

return array_replace_recursive($arsDefaultConfig, $arsLocalConfig);
