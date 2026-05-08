<?php

include("seguranca.php");
protegePagina(0);

function ars_sem_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_sem_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_sem_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

function ars_sem_sanitize_year($value) {
	return str_replace(array('.', ','), '', trim((string) $value));
}

function ars_sem_empty_to_zero($value) {
	$value = trim((string) $value);
	return $value !== '' ? $value : '0';
}

if($_POST['flag']=="E"){
	$semanas_id = ars_sem_post_int('id_sem');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM semanas WHERE semanas_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $semanas_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_sem_stmt_close($stmt);
		if($while){
			foreach($while as $w){
				echo $w . "-|-";
			}
		}
	}
}elseif($_POST['flag']=="I"){
	$mes = ars_sem_post_string('mes_sem');
	$ano = ars_sem_sanitize_year(ars_sem_post_string('ano_sem'));
	$stmtCheck = mysqli_prepare($conexao4, "SELECT 1 FROM semanas WHERE mes = ? AND ano = ? LIMIT 1");
	if($stmtCheck){
		mysqli_stmt_bind_param($stmtCheck, "ss", $mes, $ano);
		mysqli_stmt_execute($stmtCheck);
		$resultCheck = mysqli_stmt_get_result($stmtCheck);
		$exists = $resultCheck ? mysqli_fetch_row($resultCheck) : false;
		ars_sem_stmt_close($stmtCheck);
		if($exists){
			echo 2;
			exit;
		}
	}

	$ini1 = ars_sem_post_string('ini1_sem');
	$fim1 = ars_sem_post_string('fim1_sem');
	$ini2 = ars_sem_post_string('ini2_sem');
	$fim2 = ars_sem_post_string('fim2_sem');
	$ini3 = ars_sem_post_string('ini3_sem');
	$fim3 = ars_sem_post_string('fim3_sem');
	$ini4 = ars_sem_post_string('ini4_sem');
	$fim4 = ars_sem_post_string('fim4_sem');
	$ini5 = ars_sem_empty_to_zero(ars_sem_post_string('ini5_sem'));
	$fim5 = ars_sem_empty_to_zero(ars_sem_post_string('fim5_sem'));
	$agora = date("Y-m-d H:i:s");

	$stmt = mysqli_prepare($conexao4, "INSERT INTO semanas (mes, ano, ini_1, fim_1, ini_2, fim_2, ini_3, fim_3, ini_4, fim_4, ini_5, fim_5, data_cad, data_arlt) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "ssssssssssssss", $mes, $ano, $ini1, $fim1, $ini2, $fim2, $ini3, $fim3, $ini4, $fim4, $ini5, $fim5, $agora, $agora);
		$query = mysqli_stmt_execute($stmt);
		ars_sem_stmt_close($stmt);
		if($query){
			echo 1;
		}else{
			echo 3;
		}
	}
}elseif($_POST['flag']=="U"){
	$semanas_id = ars_sem_post_int('id_sem');
	$mes = ars_sem_post_string('mes_sem');
	$ano = ars_sem_post_string('ano_sem');
	$ini1 = ars_sem_post_string('ini1_sem');
	$fim1 = ars_sem_post_string('fim1_sem');
	$ini2 = ars_sem_post_string('ini2_sem');
	$fim2 = ars_sem_post_string('fim2_sem');
	$ini3 = ars_sem_post_string('ini3_sem');
	$fim3 = ars_sem_post_string('fim3_sem');
	$ini4 = ars_sem_post_string('ini4_sem');
	$fim4 = ars_sem_post_string('fim4_sem');
	$ini5 = ars_sem_post_string('ini5_sem');
	$fim5 = ars_sem_post_string('fim5_sem');
	$agora = date("Y-m-d H:i:s");
	$stmt = mysqli_prepare($conexao4, "UPDATE semanas SET mes = ?, ano = ?, ini_1 = ?, fim_1 = ?, ini_2 = ?, fim_2 = ?, ini_3 = ?, fim_3 = ?, ini_4 = ?, fim_4 = ?, ini_5 = ?, fim_5 = ?, data_arlt = ? WHERE semanas_id = ?");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "sssssssssssssi", $mes, $ano, $ini1, $fim1, $ini2, $fim2, $ini3, $fim3, $ini4, $fim4, $ini5, $fim5, $agora, $semanas_id);
		mysqli_stmt_execute($stmt);
		ars_sem_stmt_close($stmt);
	}
	echo 1;
}elseif($_POST['flag']=="D"){
	$semanas_id = ars_sem_post_int('id_sem');
	$stmt = mysqli_prepare($conexao4, "DELETE FROM semanas WHERE semanas_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $semanas_id);
		mysqli_stmt_execute($stmt);
		ars_sem_stmt_close($stmt);
	}
	echo 1;
}

?>
