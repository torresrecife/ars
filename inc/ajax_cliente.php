<?php

include("seguranca.php");
protegePagina(0);

function ars_cliente_post_string($key) {
	return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function ars_cliente_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

function ars_cliente_stmt_close($stmt) {
	if ($stmt instanceof mysqli_stmt) {
		mysqli_stmt_close($stmt);
	}
}

function ars_cliente_collect_dados_codigos() {
	$codigos = array();
	$total = ars_cliente_post_int('cartei_num');
	for($n = 1; $n <= $total; $n++){
		$valor = ars_cliente_post_string('dados_name_'.$n);
		if($valor !== ''){
			$codigos[] = $valor;
		}
	}
	return $codigos;
}

if($_POST['flag']=="E"){
	$banco_id  = ars_cliente_post_int('banco_id');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM bancos WHERE banco_id = ? LIMIT 1");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $banco_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		$while = $result ? mysqli_fetch_row($result) : false;
		ars_cliente_stmt_close($stmt);
		header("Content-Type: text/html; charset=ISO-8859-1",true);
		if($while){
			foreach($while as $w){
				echo $w . "-|-";
			}
		}
	}
}elseif($_POST['flag']=="I"){
	$banco_name = ars_cliente_post_string('banco_name');
	$banco_cod = ars_cliente_post_string('banco_cod');
	$banco_area = ars_cliente_post_int('banco_area');
	$banco_status = ars_cliente_post_string('banco_status');
	$banco_class = ars_cliente_post_string('banco_class');
	$simulador = ars_cliente_post_string('simulador');
	$banco_curto = ars_cliente_post_string('banco_curto');
	$agora = date('Y-m-d H:i:s');
	$dadosCodigos = ars_cliente_collect_dados_codigos();

	$stmt = mysqli_prepare($conexao4, "INSERT INTO bancos (banco_name, banco_cod, banco_creator, banco_area, banco_status, banco_class, simulador, banco_curto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "sssissss", $banco_name, $banco_cod, $agora, $banco_area, $banco_status, $banco_class, $simulador, $banco_curto);
		mysqli_stmt_execute($stmt);
		$novoBancoId = mysqli_insert_id($conexao4);
		ars_cliente_stmt_close($stmt);

		$stmtCarteira = mysqli_prepare($conexao4, "INSERT INTO carteira (banco_id, carteira_condicao, carteira_cod, carteira_vinc, carteira_date, carteira_status) VALUES (?, 'Carteira', '1', 'IN', ?, 'Y')");
		if($stmtCarteira){
			mysqli_stmt_bind_param($stmtCarteira, "is", $novoBancoId, $agora);
			mysqli_stmt_execute($stmtCarteira);
			$novaCarteiraId = mysqli_insert_id($conexao4);
			ars_cliente_stmt_close($stmtCarteira);

			if(!empty($dadosCodigos)){
				$stmtDados = mysqli_prepare($conexao4, "INSERT INTO dados (carteira_id, banco_id, dados_cod, dados_date, dados_status) VALUES (?, ?, ?, ?, 'Y')");
				if($stmtDados){
					foreach($dadosCodigos as $dadosCodigo){
						mysqli_stmt_bind_param($stmtDados, "iiss", $novaCarteiraId, $novoBancoId, $dadosCodigo, $agora);
						mysqli_stmt_execute($stmtDados);
					}
					ars_cliente_stmt_close($stmtDados);
				}
			}
		}
	}
	echo 1;
}elseif($_POST['flag']=="U"){
	$banco_id = ars_cliente_post_int('banco_id');
	$banco_name = ars_cliente_post_string('banco_name');
	$banco_cod = ars_cliente_post_string('banco_cod');
	$banco_area = ars_cliente_post_int('banco_area');
	$banco_status = ars_cliente_post_string('banco_status');
	$banco_class = ars_cliente_post_string('banco_class');
	$simulador = ars_cliente_post_string('simulador');
	$banco_curto = ars_cliente_post_string('banco_curto');
	$agora = date('Y-m-d H:i:s');
	$dadosCodigos = ars_cliente_collect_dados_codigos();

	$stmt = mysqli_prepare($conexao4, "UPDATE bancos SET banco_name = ?, banco_cod = ?, banco_creator = ?, banco_area = ?, banco_status = ?, banco_class = ?, simulador = ?, banco_curto = ? WHERE banco_id = ?");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "sssissssi", $banco_name, $banco_cod, $agora, $banco_area, $banco_status, $banco_class, $simulador, $banco_curto, $banco_id);
		mysqli_stmt_execute($stmt);
		ars_cliente_stmt_close($stmt);
	}

	$stmtDeleteDados = mysqli_prepare($conexao4, "DELETE FROM dados WHERE banco_id = ?");
	if($stmtDeleteDados){
		mysqli_stmt_bind_param($stmtDeleteDados, "i", $banco_id);
		mysqli_stmt_execute($stmtDeleteDados);
		ars_cliente_stmt_close($stmtDeleteDados);
	}

	$carteiraId = 0;
	$stmtCarteira = mysqli_prepare($conexao4, "SELECT c.carteira_id as ncart FROM carteira as c WHERE c.banco_id = ? LIMIT 1");
	if($stmtCarteira){
		mysqli_stmt_bind_param($stmtCarteira, "i", $banco_id);
		mysqli_stmt_execute($stmtCarteira);
		$resultCarteira = mysqli_stmt_get_result($stmtCarteira);
		$wcr = $resultCarteira ? mysqli_fetch_array($resultCarteira) : false;
		ars_cliente_stmt_close($stmtCarteira);
		if($wcr){
			$carteiraId = (int) $wcr['ncart'];
		}
	}

	if($carteiraId > 0 && !empty($dadosCodigos)){
		$stmtDados = mysqli_prepare($conexao4, "INSERT INTO dados (carteira_id, banco_id, dados_cod, dados_date, dados_status) VALUES (?, ?, ?, ?, 'Y')");
		if($stmtDados){
			foreach($dadosCodigos as $dadosCodigo){
				mysqli_stmt_bind_param($stmtDados, "iiss", $carteiraId, $banco_id, $dadosCodigo, $agora);
				mysqli_stmt_execute($stmtDados);
			}
			ars_cliente_stmt_close($stmtDados);
		}
	}
	echo 1;
}elseif($_POST['flag']=="D"){
	$banco_id = ars_cliente_post_int('banco_id');
	$stmtBanco = mysqli_prepare($conexao4, "DELETE FROM bancos WHERE banco_id = ? LIMIT 1");
	if($stmtBanco){
		mysqli_stmt_bind_param($stmtBanco, "i", $banco_id);
		mysqli_stmt_execute($stmtBanco);
		ars_cliente_stmt_close($stmtBanco);
	}
	$stmtCarteira = mysqli_prepare($conexao4, "DELETE FROM carteira WHERE banco_id = ? LIMIT 1");
	if($stmtCarteira){
		mysqli_stmt_bind_param($stmtCarteira, "i", $banco_id);
		mysqli_stmt_execute($stmtCarteira);
		ars_cliente_stmt_close($stmtCarteira);
	}
	$stmtDados = mysqli_prepare($conexao4, "DELETE FROM dados WHERE banco_id = ?");
	if($stmtDados){
		mysqli_stmt_bind_param($stmtDados, "i", $banco_id);
		mysqli_stmt_execute($stmtDados);
		ars_cliente_stmt_close($stmtDados);
	}
	echo 1;
}
?>
