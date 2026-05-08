<?php

require_once __DIR__ . '/bootstrap.php';

function ars_hash_password($password) {
	if (function_exists('password_hash')) {
		return password_hash($password, PASSWORD_DEFAULT);
	}

	return md5($password);
}

function ars_verify_password($password, $storedHash) {
	if (!is_string($storedHash) || $storedHash === '') {
		return false;
	}

	if (preg_match('/^[a-f0-9]{32}$/i', $storedHash)) {
		return hash_equals(strtolower($storedHash), strtolower(md5($password)));
	}

	if (function_exists('password_verify')) {
		return password_verify($password, $storedHash);
	}

	return false;
}

function ars_password_needs_rehash($storedHash) {
	if (!is_string($storedHash) || $storedHash === '') {
		return false;
	}

	if (preg_match('/^[a-f0-9]{32}$/i', $storedHash)) {
		return true;
	}

	if (function_exists('password_needs_rehash')) {
		return password_needs_rehash($storedHash, PASSWORD_DEFAULT);
	}

	return false;
}

function ars_update_user_password($idUsuario, $password, $conex) {
	$idUsuario = (int) $idUsuario;
	$newHash = ars_hash_password($password);

	$sql = "UPDATE usuarios SET senha_usu = ? WHERE id_usu = ? LIMIT 1";
	$stmt = mysqli_prepare($conex, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'si', $newHash, $idUsuario);
	$updated = mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);

	return $updated;
}

function ars_get_user_by_login($usuario, $conex) {
	global $_SG;
	$sql = "SELECT * FROM `" . $_SG['tabela'] . "` WHERE `login_usu` = ? LIMIT 1";
	$stmt = mysqli_prepare($conex, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 's', $usuario);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$user = $result ? mysqli_fetch_assoc($result) : false;
	mysqli_stmt_close($stmt);

	return $user;
}

function ars_get_user_by_id($idUsuario, $conex) {
	global $_SG;
	$idUsuario = (int) $idUsuario;
	$sql = "SELECT * FROM `" . $_SG['tabela'] . "` WHERE `id_usu` = ? LIMIT 1";
	$stmt = mysqli_prepare($conex, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'i', $idUsuario);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$user = $result ? mysqli_fetch_assoc($result) : false;
	mysqli_stmt_close($stmt);

	return $user;
}

function ars_get_user_access_info($idUsuario, $conex) {
	$idUsuario = (int) $idUsuario;
	$sql = "SELECT acesso_usu FROM usuarios WHERE id_usu = ? LIMIT 1";
	$stmt = mysqli_prepare($conex, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'i', $idUsuario);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$user = $result ? mysqli_fetch_assoc($result) : false;
	mysqli_stmt_close($stmt);

	return $user;
}

function ars_store_user_session($resultado) {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	session_regenerate_id(true);
	$_SESSION['usuarioID'] = $resultado['id_usu'];
	$_SESSION['usuarioNome'] = $resultado['nome_usu'];
	$_SESSION['usuarioNivel'] = $resultado['nivel_usu'];
	$_SESSION['usuarioST'] = $resultado['status_usu'];
	$_SESSION['usuarioSetor'] = $resultado['id_setor'];
	$_SESSION['usuarioCliente'] = $resultado['id_cliente'];
}

function ars_clear_user_session() {
	unset(
		$_SESSION['usuarioID'],
		$_SESSION['usuarioNome'],
		$_SESSION['usuarioNivel'],
		$_SESSION['usuarioST'],
		$_SESSION['usuarioSetor'],
		$_SESSION['usuarioCliente'],
		$_SESSION['usuarioLogin'],
		$_SESSION['usuarioSenha']
	);
}

function ars_refresh_user_access($idUsuario, $conex) {
	$idUsuario = (int) $idUsuario;
	$acesso = date("Y-m-d H:i:s");
	$sql = "UPDATE usuarios SET acesso_usu = ? WHERE id_usu = ?";
	$stmt = mysqli_prepare($conex, $sql);
	if (!$stmt) {
		return false;
	}

	mysqli_stmt_bind_param($stmt, 'si', $acesso, $idUsuario);
	$updated = mysqli_stmt_execute($stmt);
	mysqli_stmt_close($stmt);

	return $updated;
}

function validaUsuario($usuario, $senha, $conex){
	$resultado = ars_get_user_by_login($usuario, $conex);

	if (empty($resultado)) {
		return false;
	}

	if (!ars_verify_password($senha, $resultado['senha_usu'])) {
		return false;
	}

	if (ars_password_needs_rehash($resultado['senha_usu'])) {
		ars_update_user_password($resultado['id_usu'], $senha, $conex);
	}

	ars_store_user_session($resultado);
	return true;
}

function protegePagina($valor = 0){
	global $conexao4;
	if (!isset($_SESSION['usuarioID']) || !isset($_SESSION['usuarioNome'])) {
		expulsaVisitante($valor);
	}

	$usuarioAtual = ars_get_user_by_id($_SESSION['usuarioID'], $conexao4);
	if (empty($usuarioAtual)) {
		expulsaVisitante($valor);
	}

	$_SESSION['usuarioNome'] = $usuarioAtual['nome_usu'];
	$_SESSION['usuarioNivel'] = $usuarioAtual['nivel_usu'];
	$_SESSION['usuarioST'] = $usuarioAtual['status_usu'];
	$_SESSION['usuarioSetor'] = $usuarioAtual['id_setor'];
	$_SESSION['usuarioCliente'] = $usuarioAtual['id_cliente'];
}

function expulsaVisitante($valor) {
	ars_clear_user_session();

	if (session_status() === PHP_SESSION_ACTIVE) {
		session_regenerate_id(true);
		session_destroy();
	}

	$host = $_SERVER['HTTP_HOST'];
	if ($valor == 1) {
		exit('<SCRIPT LANGUAGE="JavaScript">window.location="http://' . $host . '/ars/login.php?alerta=1"</script>');
	} else {
		exit('<SCRIPT LANGUAGE="JavaScript">window.location="http://' . $host . '/ars/login.php"</script>');
	}
}
