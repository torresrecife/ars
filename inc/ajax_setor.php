<?php

include("seguranca.php");
protegePagina(0);

function ars_setor_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_setor_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_setor_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

if($_POST['flag']=="E")
{
	$area_id = ars_setor_post_int('area_id');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM area WHERE area_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $area_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_setor_stmt_close($stmt);
		if($while){
			foreach($while as $w){
				echo utf8_encode($w) . "-|-";
			}
		}
	}
}
elseif($_POST['flag']=="I")
{
	$area_nome = ars_setor_post_string('area_nome');
	$area_date = date("Y-m-d H:i:s");
	$stmt = mysqli_prepare($conexao4, "INSERT INTO area (area_nome, area_date) VALUES (?, ?)");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "ss", $area_nome, $area_date);
		mysqli_stmt_execute($stmt);
		ars_setor_stmt_close($stmt);
	}
	echo 1;
}
elseif($_POST['flag']=="U")
{
	$area_id = ars_setor_post_int('area_id');
	$area_nome = ars_setor_post_string('area_nome');
	$stmt = mysqli_prepare($conexao4, "UPDATE area SET area_nome = ? WHERE area_id = ?");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "si", $area_nome, $area_id);
		mysqli_stmt_execute($stmt);
		ars_setor_stmt_close($stmt);
	}
	echo 1;
}
elseif($_POST['flag']=="D")
{
	$area_id = ars_setor_post_int('area_id');
	$stmt = mysqli_prepare($conexao4, "DELETE FROM area WHERE area_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $area_id);
		mysqli_stmt_execute($stmt);
		ars_setor_stmt_close($stmt);
	}
	echo 1;
}
?>
