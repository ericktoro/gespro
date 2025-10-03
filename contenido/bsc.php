<?php 
//Inicio la sesi?
session_start();
//COMPRUEBA QUE EL USUARIO ESTA AUTENTIFICADO
//echo "output:".$_SESSION["data_usuario"]["usuario"] ;
if ($_SESSION["datos_user"]["autentificado"] != "SI") {
 	//si no existe, envio a la p?ina de autentificacion
 	header("Location: salir.php");
	//ademas salgo de este script
	exit();
}
include ("../lib/config.php");

$sql="SELECT p.* FROM proyecto p INNER JOIN moduloproy m ON (m.proyecto_codigo = p.proyecto_codigo) GROUP BY p.proyecto_codigo";
$proyectos= $base11->GetArray($sql);

$numeroDecimales=2;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>BSC: EVALUACIÓN FACTIBILIDAD TÉCNICA</title>
<script language="JavaScript" type="text/javascript" src="../lib/js/jquery.js"></script>
<script language="JavaScript" type="text/javascript" src="../lib/js/funciones_sistema.js"></script>
<style type="text/css">
.boton {
	font-family:Arial;
	font-weight:bold;
	color: #000082;
	background-color:#CAEAFF; 
	border:#00007A solid 1px;
	width: 250px;
	height: 60px;
}
.titulos {
	font-family:Arial;
	color: #000082;
	background-color:#CAEAFF; 
}
#tablabsc th{
	font-family:Arial;
	color: #000082;
	border:solid 1px #CCC;
}
#tablabsc td{
	font-family:Arial;
	color: #000082;
	border:solid 1px #CCC;  
}
#tablabsc table{
	font-family:Arial;
	color: #000082;
}
</style>
</head>

<body>
<table align="center" cellpadding="5" cellspacing="0">
  <tr>
    <th colspan="9" class="titulos">BSC: EVALUACIÓN FACTIBILIDAD TÉCNICA</th>
  </tr>
</table>
<br /><br />
<?php 
foreach($proyectos as $proyecto)
{
	$sql="CALL calculaProyecto3(".$proyecto['proyecto_codigo'].");";
	$proyectos= $base11->Execute($sql);	

	$sql="SELECT b.fechaVencimientoPromesa, ADDDATE( b.fechaVencimientoPromesa,-5) firmaCompraventa, 
	DATEDIFF( b.fechaVencimientoPromesa,NOW()) fechaVencimientoPromesaDiasFaltantes, 	
	DATEDIFF(ADDDATE( b.fechaVencimientoPromesa,-5),NOW()) firmaCompraventaDiasFaltantes 
	FROM  hitoproy AS hp
	INNER JOIN hito AS h ON (hp.hito_codigo = h.hito_codigo)
	INNER JOIN bitacorahito AS b ON (b.hitoproy_codigo = hp.hitoproy_codigo)
	INNER JOIN moduloproy m ON (hp.moduloproy_codigo = m.moduloproy_codigo)
	WHERE h.hito_codigo=3 AND  m.proyecto_codigo=".$proyecto['proyecto_codigo']." ORDER BY b.bitacorahito_codigo DESC";
	$fechasVencimientosPromesa=$base11->GetRow($sql);
	
	if($fechasVencimientosPromesa){
		$fechaVencimientoPromesa=$fechasVencimientosPromesa['fechaVencimientoPromesa'];
		$firmaCompraventa=$fechasVencimientosPromesa['firmaCompraventa'];
		$fechasVencimientosPromesaDiasFaltantes=$fechasVencimientosPromesa['fechaVencimientoPromesaDiasFaltantes'];
		$firmaConpraventaDiasFaltantes=$fechasVencimientosPromesa['firmaCompraventaDiasFaltantes'];
	}
	else{
		$fechaVencimientoPromesa='No se ha ingresado fecha';
		$firmaCompraventa='No se ha ingresado fecha';
		$fechasVencimientosPromesaDiasFaltantes='';
		$firmaConpraventaDiasFaltantes='';
	}

?>
				<table align="center" cellpadding="5" cellspacing="0" id="tablabsc">  
				  <tr>
				    <th colspan="9" class="titulos"><a id="<?=$proyecto['proyecto_codigo']?>" name="<?=$proyecto['proyecto_codigo']?>"></a> PROYECTO <?=strtoupper($proyecto['proyecto_nombre']) ?></th>
				  </tr>
				  <tr>
				    <th colspan="2" align="center" class="titulos">INDICADOR</th>
				    <th colspan="2" align="center" class="titulos">FECHA DE <br />VENCIMIENTO</th>
				    <th colspan="2" align="center" class="titulos">DIAS FALTANTES</th>
				    <td colspan="3" rowspan="3" align="center" valign="middle"><img src="../imagenes/clip_image003.gif" alt="" width="49" height="19" /><br />
				     		<input name="button" type="button" class="boton" id="button" onClick="javascript:IntroducirCookie5(<?=$proyecto['proyecto_codigo']?>); " value="INGRESAR AL  SISTEMA" />
				      </td>
				  </tr>
				  <tr>
				    <td colspan="2" align="center"><strong>Vencimiento Promesa de Compraventa</strong></td>
				    <td colspan="2" align="center"><strong><?=$fechaVencimientoPromesa?></strong></td>
				    <td colspan="2" align="center" bgcolor="#FFDDDD"><strong><?=$fechasVencimientosPromesaDiasFaltantes?></strong></td>
				  </tr>
				  <tr>
				    <td colspan="2" align="center"><strong>Firma Copraventa</strong></td>
				    <td colspan="2" align="center"><strong><?=$firmaCompraventa?></strong></td>
				    <td colspan="2" align="center" bgcolor="#FFDDDD"><strong><?=$firmaConpraventaDiasFaltantes?></strong></td>
				  </tr>
				  <tr class="titulos">
				    <th colspan="2" align="center" class="titulos">INDICADOR</th>
				    <th width="83" align="center" class="titulos">Resultado</th>
				    <th width="98" align="center">Plazo Programado (dias)</th>
				    <th width="97" align="center">% Avance<br/>Real</th>
				    <th width="96" align="center">Plazo Transcurrido Real</th>
				    <th width="90" align="center">Plazo Real Actividad Terminada (dias)</th>
				    <th width="90" align="center">Diferencia</th>
				    <th width="90" align="center">Indice de    Eficiencia</th>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=4 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>				 
				  <tr>
				    <th width="123" rowspan="2" align="center" class="titulos">FISCALIA</th>
				    <td width="195" <?=$estadoAvanceClase?>>Estudio de Titulos</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=9 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Egreso Compraventa CBR</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=11 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <th rowspan="18" align="center" class="titulos">ARQUITECTURA<br />E<br />INGENIERIA</th>
				    <td <?=$estadoAvanceClase?>>Estudio de Cabida</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=12 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Topografia</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=13 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Factibilidades</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=14 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Mecanica Preliminar de Suelo</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=15 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Eistu</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=20 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Anteproyecto Aprobado</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=32 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Mecanica de Suelo</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=33 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto de Calculo</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=35 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto de Arquitectura</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=23 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Sanitario</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=24 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto de Electricidad</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=25 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Gas Exterior</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=26 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Gas Interior</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=27 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Basura</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=28 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Ascensores</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=29 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Piscina</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=30 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Proyecto Arquitectura</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
<?php 
				$sql="SELECT  hitoproy_nombre,  hitoproy_estado,estado_hito_anterior, hitoproy_plazo plazoProgramado, (hitoproy_porcentaje_avance * 100) avance,  
  				DATEDIFF(NOW(),hitoproy_fecha_inicio_real) plazoTranscurrido,  DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real) diasPlazoReal,
  				(DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)- hitoproy_plazo) diferencia,  (DATEDIFF(hitoproy_fecha_termino_real,hitoproy_fecha_inicio_real)/ hitoproy_plazo) indiceEficiencia
  				FROM GESPRO.calculoProyecto WHERE hito_codigo=39 AND proyecto_codigo=".$proyecto['proyecto_codigo'];
				$hito= $base11->GetRow($sql);	
				$semaforo='';
				$estadoAvanceClase='';
				if ($hito['estado_hito_anterior']==0){
					$semaforo='Sin Comenzar';
				}	
				else{
						if ($hito['hitoproy_estado']==1){	
							if ($hito['indiceEficiencia']>=1)$semaforo='<img src="../imagenes/clip_image006.gif" alt="" width="30" height="24" />';
							else $semaforo='<img src="../imagenes/clip_image008.gif" alt="" width="30" height="24" />';
						}
						else{	
							if (($hito['plazoProgramado']*$hito['avance'])>$hito['plazoTranscurrido'] || ($hito['plazoProgramado']*$hito['avance'])==0 ){ $semaforo='Atrasada'; $estadoAvanceClase='bgcolor="#FFDDDD"';}
							else{ $semaforo='En Plazo'; $estadoAvanceClase='bgcolor="#C2D69A"';}
						}	
				}
				
?>					  
				  <tr>
				    <td <?=$estadoAvanceClase?>>Permiso de Edificacion</td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$semaforo?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=$hito['plazoProgramado']?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==1)?$hito['avance']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['estado_hito_anterior']==0 || $hito['hitoproy_estado']==1 )?'':$hito['plazoTranscurrido'];?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diasPlazoReal']:'';?></td>
				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)?$hito['diferencia']:'';?></td>
   				    <td align="center" <?=$estadoAvanceClase?>>&nbsp;<?=($hito['hitoproy_estado']==1)? number_format($hito['indiceEficiencia'], $numeroDecimales):'';?></td>
				  </tr>
				</table>
				<br/><br/>
<?php 
}
?>

</body>
</html>

