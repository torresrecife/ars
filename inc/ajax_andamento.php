<?php

include("seguranca.php");
protegePagina(0);

function ars_andamento_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_andamento_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_andamento_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

if($_POST['flag']=="E"){
	$anda_id = ars_andamento_post_int('anda_id');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM andamentos WHERE anda_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $anda_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_andamento_stmt_close($stmt);
		header("Content-Type: text/html; charset=ISO-8859-1",true);
		if($while){
			foreach($while as $w){
				echo $w . "-|-";
			}
		}
	}
}elseif($_POST['flag']=="I"){
	$nome = ars_andamento_post_string('nome');
	$chave = ars_andamento_post_string('chave');
	$andaNeo = ars_andamento_post_string('anda_neo');
	$especie = ars_andamento_post_string('especie');
	$painel = ars_andamento_post_string('painel');
	$titulo = ars_andamento_post_string('titulo');
	$stmt = mysqli_prepare($conexao4, "INSERT INTO andamentos (nome, chave, anda_neo, especie, painel, titulo) VALUES (?, ?, ?, ?, ?, ?)");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "ssssss", $nome, $chave, $andaNeo, $especie, $painel, $titulo);
		mysqli_stmt_execute($stmt);
		ars_andamento_stmt_close($stmt);
	}
	echo 1;
}elseif($_POST['flag']=="U"){
	$anda_id = ars_andamento_post_int('anda_id');
	$nome = ars_andamento_post_string('nome');
	$chave = ars_andamento_post_string('chave');
	$andaNeo = ars_andamento_post_string('anda_neo');
	$especie = ars_andamento_post_string('especie');
	$painel = ars_andamento_post_string('painel');
	$titulo = ars_andamento_post_string('titulo');
	$stmt = mysqli_prepare($conexao4, "UPDATE andamentos SET nome = ?, chave = ?, anda_neo = ?, especie = ?, painel = ?, titulo = ? WHERE anda_id = ?");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "ssssssi", $nome, $chave, $andaNeo, $especie, $painel, $titulo, $anda_id);
		mysqli_stmt_execute($stmt);
		ars_andamento_stmt_close($stmt);
	}
	echo 1;
}elseif($_POST['flag']=="D"){
	$anda_id = ars_andamento_post_int('anda_id');
	$stmt = mysqli_prepare($conexao4, "DELETE FROM andamentos WHERE anda_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $anda_id);
		mysqli_stmt_execute($stmt);
		ars_andamento_stmt_close($stmt);
	}
	echo 1;
}
?>
