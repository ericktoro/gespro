<?php
$sql="
SELECT
comuna_region_nombre,comuna_region
FROM `comuna`
GROUP BY comuna.`comuna_region`
ORDER BY comuna.`comuna_region` ASC
";
$menuRegion=$base6->Execute($sql);
$contenido.='
<div class="well">
<h2>Mantenedor Terrenos</h2>
<div class="well">
<h4>Detalle Terreno</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td width="20%" align="left"><b>Region :</b></td>
	<td width="30%" align="left">
		'.$menuRegion->GetMenu('proyecto_region',$nombreRegion,FALSE,'','"id="regionProyecto" name="regionProyecto""','onchange="cargarComuna_dos();"').'<b>(*)</b>
	</td>
	<td width="20%" align="left"><b>Comuna :</b></td>
	<td width="30%" align="left"><select name="comunaProyecto" id="comunaProyecto"></select>&nbsp;<b>(*)</b></td>
</tr>


<tr>
	<td  align="left"><b>Nombre Terreno :</b></td>
	<td align="left"><input type="text" id="nombreTerreno"/>&nbsp;<b>(*)</b></td>
	<td align="left"><b>Direccion :</b></td>
	<td  align="left"><input type="text" id="direccionTerreno" size="25"/>&nbsp;<b>(*)</b></td>
</tr>


<tr>
	<td  align="left" ><b>Mts2 Totales :</b></td>
	<td  align="left" colspan="3"><input type="text" id="metrosCuadradosTerreno"/>&nbsp;<b>(*)</b></td>
</tr>
</table>
</div>

<br>

<div class="well">
<h4>Detalle Ubicacion</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td align="left"><b>Latitud</b></td>
	<td align="left"><input type="text" id="latitudTerreno"/>&nbsp;<b>(*)</b></td>
	<td align="left"><b>Longitud</b></td>
	<td  align="left"><input type="text" id="longitudTerreno"/>&nbsp;<b>(*)</b></td>
</tr>
<tr>
	<td  align="left" colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td  align="left" colspan="4"><textarea cols="120" rows="3" id="observacionTerreno" class="input-xxlarge" ></textarea></td>
</tr>
</table>
</div><br>



<div class="well">
<h4>Detalle Corredor Corredor</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td  align="left"><b>Nombre :</b></td>
	<td align="left"><input type="text" id="nombreContacto"/></td>
	<td  align="left"><b>Fono :</b></td>
	<td align="left"><input type="text" id="direccionContacto"/></td>
</tr>

<tr>
	<td align="left"><b>Celular :</b></td>
	<td  align="left"><input type="text" id="celularContacto"/></td>
	<td  align="left"><b>E-Mail :</b></td>
	<td  align="left"><input type="text" id="correoContacto"/></td>
</tr>
</table>
</div>
<br>

<div class="well">
<h4>Detalle Propietario</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td  align="left"><b>Nombre :</b></td>
	<td align="left"><input type="text" id="nombrePropietario"/></td>
	<td  align="left"><b>Fono :</b></td>
	<td align="left"><input type="text" id="telefonoPropietario"/></td>
</tr>

<tr>
	<td  align="left"><b>Celular :</b></td>
	<td  align="left"><input type="text" id="celularPropietario"/></td>
	<td  align="left"><b>E-Mail :</b></td>
	<td  align="left"><input type="text" id="correoPropietario"/></td>
</tr>
<tr>
	<td  align="left" colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td  align="left" colspan="4"><textarea cols="120" rows="3" id="observacionPropietario" class="input-xxlarge" ></textarea></td>
</tr>
</table>
</div>
<br>


<center>
<button name="" class="btn btn-primary" onclick="guardarTerreno()" /><i class="icon-ok icon-white"></i>&nbsp;Guardar Terreno</button> 

<br><br>



</div>
';





?>