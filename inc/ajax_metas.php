<?php

include("seguranca.php");
protegePagina(0);

function ars_meta_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_meta_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_meta_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

function ars_meta_convert_moeda($valor) {
	$valor = trim((string) $valor);
	if ($valor === '') {
		return null;
	}

	$valor1 = str_replace(".", "", $valor);
	$valor2 = str_replace(",", ".", $valor1);
	return $valor2;
}

if($_POST['flag']=="E"){
	$meta_id = ars_meta_post_int('meta_id');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM metas_andamentos WHERE meta_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $meta_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_meta_stmt_close($stmt);
		header("Content-Type: text/html; charset=ISO-8859-1",true);
		if($while){
			foreach($while as $w){
				echo $w . "-|-";
			}
		}
	}
}elseif($_POST['flag']=="I"){
	$numes = ars_meta_post_int('numes');
	$bancoId = ars_meta_post_string('banco_id');
	$metaMes = ars_meta_post_string('meta_mes');
	$metaAno = ars_meta_post_string('meta_ano');
	$stmt = mysqli_prepare($conexao4, "INSERT INTO metas_andamentos (banco_id, meta_mes, meta_ano, anda_id, def_sem, sem_1, sem_2, sem_3, sem_4, sem_5, meta_valor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
	if($stmt){
		for($s = 1; $s <= $numes; $s++){
			$andaId = ars_meta_post_string('meta_name_'.$s);
			$defSem = ars_meta_post_string('def_sem_'.$s);
			$sem1 = ars_meta_convert_moeda(ars_meta_post_string('sem1_valor_'.$s));
			$sem2 = ars_meta_convert_moeda(ars_meta_post_string('sem2_valor_'.$s));
			$sem3 = ars_meta_convert_moeda(ars_meta_post_string('sem3_valor_'.$s));
			$sem4 = ars_meta_convert_moeda(ars_meta_post_string('sem4_valor_'.$s));
			$sem5 = ars_meta_convert_moeda(ars_meta_post_string('sem5_valor_'.$s));
			$metaValor = ars_meta_convert_moeda(ars_meta_post_string('meta_valor_'.$s));

			mysqli_stmt_bind_param($stmt, "sssssssssss", $bancoId, $metaMes, $metaAno, $andaId, $defSem, $sem1, $sem2, $sem3, $sem4, $sem5, $metaValor);
			mysqli_stmt_execute($stmt);
		}
		ars_meta_stmt_close($stmt);
	}
	echo 1;
}elseif($_POST['flag']=="U"){
	$numes = ars_meta_post_int('numes');
	$metaId = ars_meta_post_int('meta_id');
	$bancoId = ars_meta_post_string('banco_id');
	$metaMes = ars_meta_post_string('meta_mes');
	$metaAno = ars_meta_post_string('meta_ano');
	$stmt = mysqli_prepare($conexao4, "UPDATE metas_andamentos SET banco_id = ?, meta_mes = ?, meta_ano = ?, anda_id = ?, def_sem = ?, sem_1 = ?, sem_2 = ?, sem_3 = ?, sem_4 = ?, sem_5 = ?, meta_valor = ? WHERE meta_id = ?");
	if($stmt){
		for($s = 1; $s <= $numes; $s++){
			$andaId = ars_meta_post_string('meta_name_'.$s);
			$defSem = ars_meta_post_string('def_sem_'.$s);
			$sem1 = ars_meta_convert_moeda(ars_meta_post_string('sem1_valor_'.$s));
			$sem2 = ars_meta_convert_moeda(ars_meta_post_string('sem2_valor_'.$s));
			$sem3 = ars_meta_convert_moeda(ars_meta_post_string('sem3_valor_'.$s));
			$sem4 = ars_meta_convert_moeda(ars_meta_post_string('sem4_valor_'.$s));
			$sem5 = ars_meta_convert_moeda(ars_meta_post_string('sem5_valor_'.$s));
			$metaValor = ars_meta_convert_moeda(ars_meta_post_string('meta_valor_'.$s));

			mysqli_stmt_bind_param($stmt, "sssssssssssi", $bancoId, $metaMes, $metaAno, $andaId, $defSem, $sem1, $sem2, $sem3, $sem4, $sem5, $metaValor, $metaId);
			mysqli_stmt_execute($stmt);
		}
		ars_meta_stmt_close($stmt);
	}
	echo 1;
}elseif($_POST['flag']=="D"){
	$meta_id = ars_meta_post_int('meta_id');
	$stmt = mysqli_prepare($conexao4, "DELETE FROM metas_andamentos WHERE meta_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $meta_id);
		mysqli_stmt_execute($stmt);
		ars_meta_stmt_close($stmt);
	}
	echo 1;
}
?>