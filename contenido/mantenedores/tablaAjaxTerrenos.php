<?php
include("../../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
  	
  $sql="
  SELECT 
  terreno.terreno_codigo,
  terreno.terreno_nombre,
  terreno.terreno_direccion,
  comuna.comuna_nombre,
  terreno.terreno_fonodueno,
  terreno.terreno_longitud,
  terreno.terreno_latitud
  FROM
  comuna
  INNER JOIN terreno ON (comuna.comuna_codigo = terreno.comuna_codigo)
  WHERE terreno_direccion <>'--COMODIN--'
  ORDER BY terreno.terreno_nombre
	";
	
  $resu= $base6->Execute($sql);
  $cuenta_registros=$resu->RecordCount();
  $resultado = $base6->GetArray($sql);
?>

<table width="100%" class="table table-bordered table-striped">
<tr>
	<td style="text-align: center"><b>Nombre Terreno</b></td>
	<td style="text-align: center"><b>Comuna</b></td>
	<td style="text-align: center"><b>Direccion</b></td>
	<td style="text-align: center"><b>Fono Contacto</b></td>
	<td style="text-align: center"></td>
	<td style="text-align: center"></td>
	<td style="text-align: center"></td>
	<td style="text-align: center"></td>
</tr>	
<?
foreach($resultado as $result)
{
?>	
<tr height="30">
	<td align="left"><?=$result['terreno_nombre']?></td>
	<td align="left"><?=$result['comuna_nombre']?></td>
	<td align="left"><?=$result['terreno_direccion']?></td>
	<td align="center"><?=$result['terreno_fonodueno']?></td>
	<td style="text-align:center">
	
	    <button class="btn btn-primary" onclick="irActualizarTerreno(<?=$result['terreno_codigo']?>)" ><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button>
	
	</td>
	
	
	<td style="text-align:center">
		<button class="btn btn-primary" onclick="ventana(12,'<?=$result['terreno_direccion']?>');"><i class="icon-zoom-in icon-white"></i>&nbsp;Mapa</button>
	</td>	
	<td style="text-align:center">
	    <button class="btn btn-primary" onclick="ventana(13,<?=$result['terreno_codigo']?>);"><i class="icon-list-alt icon-white"></i>&nbsp;Ficha</button> 
	</td>	
	<td style="text-align:center">
		<button class="btn btn-primary" onclick=""><i class="icon-book icon-white"></i>&nbsp;Biblioteca</button>
	</td>	
</tr>
<?	
}	
?>	
<tr>
	<td colspan="8" style="text-align:center"><b>Registros Encontrados :  <?=$cuenta_registros?></b></td>
</tr>
</table>	
<?
}
?>