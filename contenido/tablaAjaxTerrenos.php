<?php
include("../../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	$sql="
	SELECT 
  terreno.terreno_nombre,
  terreno.terreno_direccion,
  comuna.comuna_nombre,
  terreno.terreno_fonodueno
FROM
  comuna
  INNER JOIN terreno ON (comuna.comuna_codigo = terreno.comuna_codigo)
  WHERE terreno_direccion <>'--COMODIN--'
	";
	$resu= $base6->Execute($sql);
    $cuenta_registros=$resu->RecordCount();
	$resultado = $base6->GetArray($sql);
	
	
	
?>

<table width="100%" align="center">
<tr>
	<th>Nombre Terreno</th>
	<th>Comuna</th>
	<th>Direccion</th>
	<th>Fono Contacto</th>
	<th>Ubicacion</th>
	<th>Ficha</th>
	<th></th>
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
	<td align="center"><input type="button" value="ver"></td>	
	<td align="center"><input type="button" value="ver"></td>	
	<td align="center"><input type="button" value="Biblioteca"></td>	
</tr>
<?	
}	
?>	
<tr>
	<td colspan="8" align="center">Registros Encontrados :  <?=$cuenta_registros?></td>
</tr>
</table>	
<?
}
?>