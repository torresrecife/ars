<?php

include("seguranca.php");
protegePagina(0);

function ars_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

if($_POST['flag']=="E"){
	$id_usu = ars_post_int('id_usu');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM usuarios WHERE id_usu = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $id_usu);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_stmt_close($stmt);
		if($while){
			foreach($while as $w){
				echo $w . "-|-";
			}
		}
	}
}elseif($_POST['flag']=="I"){
	$nome = ars_post_string('nome_usu');
	$login = ars_post_string('login_usu');
	$senha = ars_post_string('senha_usu1');
	$email = ars_post_string('email_usu');
	$nivel = ars_post_string('nivel_usu');
	$setor = ars_post_int('setor_usu');
	$bancoNeo = ars_post_string('banco_neo');
	$dataCad = date("Y-m-d H:i:s");
	$acesso = '0000-00-00 00:00:00';

	if($senha!=""){
		$senhaHash = ars_hash_password($senha);
		$stmt = mysqli_prepare($conexao4, "INSERT INTO usuarios (nome_usu, login_usu, senha_usu, email_usu, nivel_usu, id_setor, id_cliente, acesso_usu, data_cad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
		if($stmt){
			mysqli_stmt_bind_param($stmt, "sssssisss", $nome, $login, $senhaHash, $email, $nivel, $setor, $bancoNeo, $acesso, $dataCad);
			mysqli_stmt_execute($stmt);
			ars_stmt_close($stmt);
		}
	}else{
		$stmt = mysqli_prepare($conexao4, "INSERT INTO usuarios (nome_usu, login_usu, email_usu, nivel_usu, id_setor, id_cliente, acesso_usu, data_cad) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
		if($stmt){
			mysqli_stmt_bind_param($stmt, "ssssisss", $nome, $login, $email, $nivel, $setor, $bancoNeo, $acesso, $dataCad);
			mysqli_stmt_execute($stmt);
			ars_stmt_close($stmt);
		}
	}
	echo 1;
}elseif($_POST['flag']=="U"){
	$id_usu = ars_post_int('id_usu');
	$nome = ars_post_string('nome_usu');
	$login = ars_post_string('login_usu');
	$senha = ars_post_string('senha_usu1');
	$email = ars_post_string('email_usu');
	$nivel = ars_post_string('nivel_usu');
	$setor = ars_post_int('setor_usu');
	$bancoNeo = ars_post_string('banco_neo');

	if($senha!=""){
		$senhaHash = ars_hash_password($senha);
		$stmt = mysqli_prepare($conexao4, "UPDATE usuarios SET nome_usu = ?, login_usu = ?, senha_usu = ?, email_usu = ?, nivel_usu = ?, id_setor = ?, id_cliente = ? WHERE id_usu = ?");
		if($stmt){
			mysqli_stmt_bind_param($stmt, "sssssisi", $nome, $login, $senhaHash, $email, $nivel, $setor, $bancoNeo, $id_usu);
			mysqli_stmt_execute($stmt);
			ars_stmt_close($stmt);
		}
	}else{
		$stmt = mysqli_prepare($conexao4, "UPDATE usuarios SET nome_usu = ?, login_usu = ?, email_usu = ?, nivel_usu = ?, id_setor = ?, id_cliente = ? WHERE id_usu = ?");
		if($stmt){
			mysqli_stmt_bind_param($stmt, "ssssisi", $nome, $login, $email, $nivel, $setor, $bancoNeo, $id_usu);
			mysqli_stmt_execute($stmt);
			ars_stmt_close($stmt);
		}
	}
	echo 1;
}elseif($_POST['flag']=="D"){
	$id_usu = ars_post_int('id_usu');
	$stmt = mysqli_prepare($conexao4, "DELETE FROM usuarios WHERE id_usu = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $id_usu);
		mysqli_stmt_execute($stmt);
		ars_stmt_close($stmt);
	}
	echo 1;
}
?>
