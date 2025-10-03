<?php
$terreno = $_GET['terreno'];




$sql="

	SELECT 
		comuna_codigo,
		terreno_nombre,
		terreno_direccion,
		terreno_metros2,
		terreno_latitud,
		terreno_longitud,
		terreno_observaciongeografica,
		nombre_contacto,
		direccion_contacto,
		celular_contacto,
		terreno_contactoemail,
		terreno_nombredueno,
		terreno_fonodueno,
		terreno_celulardueno,
		terreno_maildueno,
		terreno_observaciondueno
	FROM terreno	
	WHERE terreno_codigo = $terreno
	";
$data = $base6->GetRow($sql);

$sql="
		SELECT
		comuna_region_nombre,comuna_region
		FROM `comuna`
		GROUP BY comuna.`comuna_region`
		ORDER BY comuna.`comuna_region` ASC
";
$menuRegion=$base6->Execute($sql);

$sql="	SELECT
		GESPRO.comuna.comuna_region_nombre as nombre
		FROM GESPRO.comuna
		WHERE  GESPRO.comuna.comuna_codigo = ".$data['comuna_codigo']."
		GROUP BY GESPRO.comuna.comuna_region";
$nombreRegion=$base6->GetOne($sql);

$script_body="onload='cargarComuna_tres(".$data['comuna_codigo'].");'";

$contenido.='
<div class="well">
<h2>Mantenedor Terrenos</h2><hr>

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
	<td width="20%" align="left"><b>Nombre Terreno :</b></td>
	<td width="30%" align="left"><input type="text" id="nombreTerreno" value="'.$data['terreno_nombre'].'"/>&nbsp;<b>(*)</b></td>
	<td width="20%" align="left"><b>Direccion :</b></td>
	<td width="30%" align="left"><input type="text" id="direccionTerreno" size="25" value="'.$data['terreno_direccion'].'"/>&nbsp;<b>(*)</b></td>
</tr>


<tr>
	<td width="20%" align="left"><b>Mts2 Totales :</b></td>
	<td width="30%" align="left" colspan="3"><input type="text" id="metrosCuadradosTerreno" value="'.$data['terreno_metros2'].'"/>&nbsp;<b>(*)</b></td>
</tr>
</table>
</div>
<br>

<div class="well">
<h4>Detalle Ubicacion</h4><hr>
<table width="100%" align="center">
<tr>
	<td width="20%" align="left"><b>Latitud</b></td>
	<td width="30%" align="left"><input type="text" id="latitudTerreno" value="'.$data['terreno_latitud'].'"/>&nbsp;<b>(*)</b></td>
	<td width="20%" align="left"><b>Longitud</b></td>
	<td width="30%" align="left"><input type="text" id="longitudTerreno" value="'.$data['terreno_longitud'].'"/>&nbsp;<b>(*)</b></td>
</tr>
<tr>
	<td width="20%" align="left" colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td width="20%" align="left" colspan="4"><textarea cols="120" rows="3" id="observacionTerreno" class="input-xxlarge" >'.$data['terreno_observaciongeografica'].'</textarea></td>
</tr>
</table>
</div>
<br>



<div class="well">
<h4>Detalle Corredor Corredor</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td width="20%" align="left"><b>Nombre :</b></td>
	<td width="30%" align="left"><input type="text" id="nombreContacto" value="'.$data['nombre_contacto'].'"/></td>
	<td width="20%" align="left"><b>Fono :</b></td>
	<td width="30%" align="left"><input type="text" id="direccionContacto" value="'.$data['direccion_contacto'].'"/></td>
</tr>

<tr>
	<td width="20%" align="left"><b>Celular :</b></td>
	<td width="30%" align="left"><input type="text" id="celularContacto" value="'.$data['celular_contacto'].'"/></td>
	<td width="20%" align="left"><b>E-Mail :</b></td>
	<td width="30%" align="left"><input type="text" id="correoContacto" value="'.$data['terreno_contactoemail'].'"/></td>
</tr>
</table>
</div>
<br>

<div class="well">
<h4>Detalle Propietario</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td width="20%" align="left"><b>Nombre :</b></td>
	<td width="30%" align="left"><input type="text" id="nombrePropietario" value="'.$data['terreno_nombredueno'].'"/></td>
	<td width="20%" align="left"><b>Fono :</b></td>
	<td width="30%" align="left"><input type="text" id="telefonoPropietario" value="'.$data['terreno_fonodueno'].'"/></td>
</tr>

<tr>
	<td width="20%" align="left"><b>Celular :</b></td>
	<td width="30%" align="left"><input type="text" id="celularPropietario" value="'.$data['terreno_celulardueno'].'"/></td>
	<td width="20%" align="left"><b>E-Mail :</b></td>
	<td width="30%" align="left"><input type="text" id="correoPropietario" value="'.$data['terreno_maildueno'].'"/></td>
</tr>
<tr>
	<td width="20%" align="left" colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td width="20%" align="left" colspan="4"><textarea cols="120" rows="3" id="observacionPropietario" class="input-xxlarge" >'.$data['terreno_observaciondueno'].'</textarea></td>
</tr>
</table>
</div>
<br>


<center>
<button name="" class="btn btn-primary" onclick="actualizarTerreno('.$terreno .');" /><i class="icon-ok icon-white"></i>&nbsp;Guardar Terreno</button> 
<br><br>


</center>
</div>
';





?>