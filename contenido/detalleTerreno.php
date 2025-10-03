<?php
$terreno = $_GET['terreno_codigo'];

$sql="
SELECT  
  	    comuna.comuna_region_nombre,
        comuna.comuna_nombre,
		terreno.terreno_nombre,
		terreno.terreno_direccion,
		terreno.terreno_metros2,
		terreno.terreno_latitud,
		terreno.terreno_longitud,
		terreno.terreno_observaciongeografica,
		terreno.nombre_contacto,
		terreno.direccion_contacto,
		terreno.celular_contacto,
		terreno.correo_contacto,
		terreno.terreno_nombredueno,
		terreno.terreno_fonodueno,
		terreno.terreno_celulardueno,
		terreno.terreno_maildueno,
		terreno.terreno_observaciondueno
FROM
  terreno
  INNER JOIN comuna ON (terreno.comuna_codigo = comuna.comuna_codigo)
WHERE
  terreno.terreno_codigo =  $terreno";
$data = $base6->GetRow($sql);

$contenido.='
<center>
<div class="well">
<h3>Detalle Terreno</h3><hr>

<table width="100%" align="center">
<tr height="25">
	<td  align="left"><b>Region :</b>  </td>
	<td>'.$data['comuna_region_nombre'].'</td>		

	<td  align="left"><b>Comuna : </b></td>
	<td>'.$data['comuna_nombre'].'</td>	
	
</tr>


<tr height="25">
	<td  align="left"><b>Nombre Terreno :</b></td>
	<td>'.$data['terreno_nombre'].'</td>		
	<td align="left"><b>Direccion : </b></td>
	<td>'.$data['terreno_direccion'].'</td>	
</tr>


<tr height="25">
	<td align="left"><b>Mts2 Totales :</b> </td>
    <td>'.$data['terreno_metros2'].'</td>	 
</tr>
</table>
</div>
<br>

<div class="well">
<h3>Detalle Ubicacion</h3>
<table width="100%" align="center">
<tr height="25">
	<td align="left"><b>Latitud : </b></td>
	<td>'.$data['terreno_latitud'].'</td>
	
	<td align="left"><b>Longitud : </b></td>
	<td>'.$data['terreno_longitud'].'</td>
</tr>
</table>
</div>
<br>
<div class="well">
<h3>Detalle Corredor Corredor</h3>
<table width="100%" align="center">
<tr height="25">

	<td align="left"><b>Nombre : </b></td>
    <td>'.$data['nombre_contacto'].'</td>
	<td  align="left"><b>Fono : </b></td>
    <td>'.$data['direccion_contacto'].'</td> 

</tr>

<tr>
	<td width="20%" align="left"><b>Celular :</b></td>
	<td>'.$data['celular_contacto'].'</td> 
	<td width="20%" align="left"><b>E-Mail : </b></td>
	<td>'.$data['correo_contacto'].'</td> 
</tr>
</table>
</div>
<br>

<div class="well">
<h3>Detalle Propietario</h3>
<table width="100%" align="center">
<tr>
	<td width="20%" align="left"><b>Nombre : </b></td>
    <td>'.$data['terreno_nombredueno'].'</td> 
	<td width="20%" align="left"><b>Fono :</b> </td>
	<td>'.$data['terreno_fonodueno'].'</td>
</tr>

<tr>
	<td width="20%" align="left"><b>Celular : </b></td>
	<td>'.$data['terreno_celulardueno'].'</td>
	<td width="20%" align="left"><b>E-Mail : </b></td>	
	<td>'.$data['terreno_maildueno'].'</td>
</tr>
</table>
</div>
</center>';
?>