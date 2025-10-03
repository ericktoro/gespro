<?php
include("../../lib/config.php");
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

    $capituloCodigo=$_POST['capituloCodigo'];
	$proyecto=$_POST['proyecto'];
	
$sql=
"
	SELECT 
	  LOGPRE.partida.partida_nombre,
	  LOGPRE.presupuestopartida.presupuestopartida_id 
	FROM
	  LOGOBR.partidascontrol
	  INNER JOIN LOGOBR.partidascontroldetalle ON (LOGOBR.partidascontrol.partidascontrol_id = LOGOBR.partidascontroldetalle.partidascontrol_id)
	  INNER JOIN LOGPRE.presupuestopartida ON (LOGOBR.partidascontroldetalle.presuspuestapartida_id = LOGPRE.presupuestopartida.presupuestopartida_id)
	  INNER JOIN LOGPRE.presupuestocapitulo ON (LOGPRE.presupuestopartida.presupuestocapitulo_id = LOGPRE.presupuestocapitulo.presupuestocapitulo_id)
	  INNER JOIN LOGPRE.capitulo ON (LOGPRE.presupuestocapitulo.capitulo_id = LOGPRE.capitulo.capitulo_codigo)
	  INNER JOIN LOGPRE.partida ON (LOGPRE.presupuestopartida.partida_id = LOGPRE.partida.partida_codigo)
	WHERE
	  LOGOBR.partidascontrol.proyecto_codigo = $proyecto AND 
	  LOGPRE.capitulo.capitulo_codigo = $capituloCodigo
	GROUP BY
	LOGPRE.partida.partida_nombre,
	LOGPRE.partida.partida_codigo   
	ORDER BY
	  LOGPRE.capitulo.capitulo_nombre
";
	$resultado= $base6->Execute($sql);
    $cuenta_registros = $resultado->RecordCount();
	$resultado = $base4->GetArray($sql);
?>	
	<div style="width: 95%">
	<div class="well">
	<h6>Seleccione Partida :</h6>	
	<center>
	<table width="100%" align="center">
<?	    $x=0;$y=0;
		foreach($resultado as $result)
		{
			if($x==0)
			{?>
				<tr height="25">
			<?	
			}
?>			
			<td width="4%"><input type="radio"" value="<?=$result['presupuestopartida_id'];?>" onclick="cargarGrafico(<?=$proyecto?>,0,'');" name="partida" id="partida"/>&nbsp;&nbsp;<?=$result['partida_nombre']?></td>
			
<?	 		$x++;
			if($x==4)
			{
				 $x=0;
			?>
				</tr>
			<?	
			}
			$y++;
		}
?>	
		<tr>
	</table>
	</div>
	</div>
	</center>
	<div id="mantenedorGrafico"></div>	

<?

}
?>