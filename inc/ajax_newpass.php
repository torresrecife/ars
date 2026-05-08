<?php

include("seguranca.php");
protegePagina(0);

function ars_newpass_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_newpass_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_newpass_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

if($_POST['flag']=="U")
{
	$idUsuario = ars_newpass_post_int('id_usu');
	$senha = ars_newpass_post_string('senha_usu1');

	if($senha !== '')
	{
		$senhaHash = ars_hash_password($senha);
		$stmt = mysqli_prepare($conexao4, "UPDATE usuarios SET senha_usu = ? WHERE id_usu = ?");
		if($stmt){
			mysqli_stmt_bind_param($stmt, "si", $senhaHash, $idUsuario);
			$query = mysqli_stmt_execute($stmt);
			ars_newpass_stmt_close($stmt);
			if($query){
				ars_refresh_user_access($idUsuario, $conexao4);
			}
		}
		echo 1;
	}
	else
	{
		echo 2;
	}
}
else
{
	echo 2;
}

?>
