<?php

include("seguranca.php");
protegePagina(0);

function ars_select_post_int($key) {
	return isset($_POST[$key]) ? (int) $_POST[$key] : 0;
}

?>
<option value="">  </option>
<?php
if(ars_select_post_int('dados')==0){
	if(ars_select_post_int('flag')==1){
		$Qand = sqlsrv_query($conexao1,"SELECT a.TipoAndamentoProcesso FROM Andamento_Processo AS a WITH (NOLOCK) GROUP BY a.TipoAndamentoProcesso ORDER BY a.TipoAndamentoProcesso ASC");
		while($Wand = sqlsrv_fetch_array($Qand, SQLSRV_FETCH_ASSOC)){
			?>
			<option value="<?php echo utf8_encode($Wand['TipoAndamentoProcesso']); ?>"> <?php echo utf8_encode($Wand['TipoAndamentoProcesso']); ?></option>
			<?php
		}
	}elseif(ars_select_post_int('flag')==2){
		$Qlan = sqlsrv_query($conexao1,"SELECT l.TipoLancamento FROM Lancamento_Processo AS l WITH (NOLOCK) WHERE l.ClassificaoLancamento='".utf8_decode('HonorÃ¡rio')."' GROUP BY l.TipoLancamento ORDER BY l.TipoLancamento ASC");
		while($Wlan = sqlsrv_fetch_array($Qlan, SQLSRV_FETCH_ASSOC)){
			?>
			<option value="<?php echo utf8_encode($Wlan['TipoLancamento']); ?>"> <?php echo utf8_encode($Wlan['TipoLancamento']); ?></option>
			<?php
		}
	}
}elseif(ars_select_post_int('dados')==1){
	$area_id = ars_select_post_int('flag');
	$stmt = mysqli_prepare($conexao4, "SELECT * FROM bancos WHERE banco_area = ? ORDER BY banco_name");
	if($stmt){
		mysqli_stmt_bind_param($stmt, "i", $area_id);
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);
		while($wcli = $result ? mysqli_fetch_array($result) : false){
			?>
			<option value="<?php echo $wcli['banco_id']; ?>"> <?php echo utf8_encode($wcli['banco_name']); ?></option>
			<?php
		}
		mysqli_stmt_close($stmt);
	}
}
?>
