<?php

$sql="
		SELECT
		comuna_region_nombre,comuna_region
		FROM `comuna`
		GROUP BY comuna.`comuna_region`
		ORDER BY comuna.`comuna_region` ASC
";
$menuRegion=$base6->Execute($sql);


$sql="
		SELECT 
		   banco.banco_nombre, 
		  banco.banco_id
		FROM
		  banco
		GROUP BY banco.banco_id
		ORDER BY banco.banco_nombre
";
$menuBanco=$base2->Execute($sql);

$sql=" SELECT
		  CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre,
		  remuneracion.personal.personal_usuariosistema
		FROM
		  remuneracion.altabaja
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  remuneracion.personal.personal_usuariosistema <> '0' AND
		  remuneracion.personal.personal_usuariosistema <> '' AND
		  remuneracion.altabaja.cargos_codigo = 214 AND
  		  remuneracion.altabaja.personal_egreso >= '".date('Y-m-d')."'
		GROUP BY
		  remuneracion.personal.personal_usuariosistema
		ORDER BY
		  remuneracion.personal.personal_apaterno,
		  remuneracion.personal.personal_amaterno,
		  remuneracion.personal.personal_nombre";
		  
$menuFiscalia=$base6->Execute($sql);

$sql="  SELECT
		  CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre,
		  remuneracion.personal.personal_usuariosistema
		FROM
		  remuneracion.altabaja
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  remuneracion.personal.personal_usuariosistema <> '0' AND
		  remuneracion.personal.personal_usuariosistema <> '' AND
		  (remuneracion.altabaja.cargos_codigo = 209 OR remuneracion.altabaja.cargos_codigo = 80) AND
  		  remuneracion.altabaja.personal_egreso >= '".date('Y-m-d')."'
		GROUP BY
		  remuneracion.personal.personal_usuariosistema
		ORDER BY
		  remuneracion.personal.personal_apaterno,
		  remuneracion.personal.personal_amaterno,
		  remuneracion.personal.personal_nombre";

$menuArquitecturaIngenieria=$base6->Execute($sql);

$sql="
		SELECT 
	  empresa.empresa_nombre,
	  empresa.empresa_codigo
	FROM
	  empresa
	WHERE
	  empresa.empresa_tipo = 1
	GROUP BY empresa.empresa_codigo
	ORDER BY empresa.empresa_nombre
";

$menuConstructora=$base3->Execute($sql);

$sql="
		SELECT 
	  empresa.empresa_nombre,
	  empresa.empresa_codigo
	FROM
	  empresa
	WHERE
	  empresa.empresa_tipo = 2
	GROUP BY empresa.empresa_codigo
	ORDER BY empresa.empresa_nombre
";
$menuInmobiliaria=$base3->Execute($sql);
$contenido.='



<div class="well">
<h2>Mantenedor Proyecto</h2>
<hr>
		<div class ="well">
		<h4>Identificacion de Proyecto</h4>
		<hr>
		<center>
		<table width="100%" align="center" class="table table-bordered table-striped">
		<tr>
			<td><b>Nombre :</b></td>
			<td><input type="text" id="nombreProyecto" /><b><b>(*)</b></b></td>
			<td><b>Direccion :</b></td>
			<td><input type="text" id="direccionProyecto" /><b><b>(*)</b></b></td>
		<tr>
		
		<tr>
			<td><b>Region :</b></td>
			<td>
				'.$menuRegion->GetMenu('comuna_region',$nombre_region,true,'','"id="regionProyecto" name="regionProyecto""','onchange="cargarComuna_dos();"').'<b>(*)</b>	
			</td>
			<td><b>Comuna :</b></td>
			<td><!--<input type="text" id="comunaProyecto" />-->
			<select name="comunaProyecto" id="comunaProyecto"></select><b><b>(*)</b></b>
			</td>
		<tr>
		
		<tr>
			<td><b>Inmobiliaria :</b></td>
			<td>
				'.$menuInmobiliaria->GetMenu('empresa_codigo',$nombre_inmobiliaria,true,'','"id="inmobiliariaProyecto""','').'<b><b>(*)</b></b>
			<!--<input type="text" id="inmobiliariaProyecto" />-->
			
			</td> 
			<td><b>Rut Inmobiliaria :</b></td>
			<td><input type="text" id="rutInmobiliariaProyecto" /><b><b>(*)</b></b></td>
		<tr>
		
		<tr>
			<td><b>Rol SII :</b></td>
			<td><input type="text" id="rolSImpuestosProyecto" /><b><b>(*)</b></b></td>
			<td><b>Constructora :</b></td>
			<td>
				'.$menuConstructora->GetMenu('empresa_codigo',$nombre_constructora,true,'','"id="contructoraProyecto""','').'<b>(*)</b>
				<!--<input type="text" id="contructoraProyecto" />-->
				
				
			</td>
		<tr>
		
		<tr>
			<td><b>Arquitecto A Cargo :</b></td>
			<td><input type="text" id="arquitectoProyecto" /><b>(*)</b></td>
			<td><b>Revisor Interno :</b></td>
			<td><input type="text" id="revisorInternoProyecto" /><b>(*)</b></td>
		<tr>
		
		<tr>
			<td><b>Revisor Externo :</b></td>
			<td><input type="text" id="revisorExternoProyecto" /><b>(*)</b></td>
			<td><b>Calculista :</b></td>
			<td><input type="text" id="calculistaProyecto" /><b>(*)</b></td>
		<tr>
		
		<tr>
			<td><b>Constructor :</b></td>
			<td><input type="text" id="constructorProyecto" /><b>(*)</b></td>
			<td><b>Banco Proyecto :</b></td>
			<td>
				<!--<input type="text" id="bancoProyecto" />-->
				'.$menuBanco->GetMenu('banco_id',$nombre_banco,true,'','"id="bancoProyecto""','').'	<b>(*)</b>
			</td>
		<tr>
		<tr>
			<td><b>Etapa :</b></td>
			<td><input type="text" id="etapaProyecto" /><b>(*)</b></td>
			<td><b>Fiscalia :</b></td>
			<td>'.$menuFiscalia->GetMenu('proyecto_fiscalia',$nombre_fiscalia,true,'','"id="fiscalia""','').'<b>(*)</b></td>
		<tr>
		
		<tr>
			<td><b>Arquitectura e Ingenieria :</b></td>
			<td>'.$menuArquitecturaIngenieria->GetMenu('proyecto_arquitectura_ingenieria',$nombre_arquitectura_ingenieria,true,'','"id="aingenieria""','').'<b>(*)</b></td>
			<td><b>Valor Compra Terreno :</b></td>
			<td><input type="text" id="valorTerrenoProyecto" /><b>(*)</b></td>
		<tr>
		
		
		<tr>
			<td colspan="4"><b>Observaciones :</b></td>
		</tr>
		<tr>	
			<td colspan="4"><textarea cols="80" rows="3" id="observacionProyecto" class="input-xxlarge" ></textarea></td>
		</tr>
		</table>
		</div>
<br>
		<div class="well">
		<h4>Detalle Ubicacion</h4>
		<hr>
		<table width="100%" class="table table-bordered table-striped">
		<tr>
			<td><b>Latitud (mapa)</b></td>
			<td><input type="text" id="latitudProyecto"/></td>
			<td><b>Longitud (mapa)</b></td>
			<td><input type="text" id="longitudProyecto"/></td>
		</tr>
		<tr>
			<td colspan="4"><b>Observaciones :</b></td>
		</tr>
		<tr>	
			<td colspan="4"><textarea cols="80" rows="3" id="observacionUbicacionProyecto" class="input-xxlarge" ></textarea></td>
		</tr>
		</table>
		</div>
<br>

		<div class="well">
		<h4>Detalle de Superficie</h4><hr>
		<table width="100%" class="table table-bordered table-striped">
		<tr>
			<td><b>Mts2 Terreno :</b></td>
			<td><input type="text" id="mt2TerrenoProyecto" /></td>
			<td><b>Mts2 Construidos :</b></td>
			<td><input type="text" id="mt2ContruidosProyecto" /></td>
		<tr>
		
		<tr>
			<td><b>Mts2 Venta :</b></td>
			<td><input type="text" id="mt2VentaProyecto" /></td>
			<td><b>Mts2 Comun :</b></td>
			<td><input type="text" id="mt2ComunProyecto" /></td>
		<tr>
		
		<tr>
			<td><b>Mts2 Terrazas deptos. :</b></td>
			<td><input type="text" id="mt2TerrazasDeptosProyecto" /></td>
			<td><b>Mts2 Terrazas comun :</b></td>
			<td><input type="text" id="mt2TerrazasComunProyecto" /></td>
		<tr>
		
		<tr>
			<td><b>Mts2 Subterraneo :</b></td>
			<td><input type="text" id="mt2SubterraneoProyecto" /></td>
			<td><b>Mts2 Areas Verdes :</b></td>
			<td><input type="text" id="mt2AreasVerdeProyecto" /></td>
		<tr>
		
		<tr>
			<td><b>N pisos :</b></td>
			<td><input type="text" id="numeroPisosProyecto" /></td>
			<td><b>Ocupacion Suelo :</b></td>
			<td><input type="text" id="ocupacionSueloProyecto" /></td>
		<tr>
		
		<tr>
			<td><b>Constructividad:</b></td>
			<td><input type="text" id="constructividadProyecto" /></td>
			<td></td>
			<td></td>
		<tr>
		</table>
		</div>
<br>

<div class="well">
<h4>Detalle Recinto</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td><b>Cantidad 1 Dorm. :</b></td>
	<td><input type="text" id="cantidad1DormProyecto" /></td>
	<td><b>Cantidad 2 Dorm. :</b></td>
	<td><input type="text" id="cantidad2DormProyecto" /></td>
<tr>

<tr>
	<td><b>Cantidad 3 Dorm. :</b></td>
	<td><input type="text" id="cantidad3DormProyecto" /></td>
	<td><b>Cantidad 1 Ambiente :</b></td>
	<td><input type="text" id="cantidad1AmbProyecto" /></td>
<tr>

<tr>
	<td><b>Loft :</b></td>
	<td><input type="text" id="loftProyecto" /></td>
	<td><b>Local</b></td>
	<td><input type="text" id="localProyecto" /></td>
<tr>

<tr>
	<td><b>Total Deptos. :</b></td>
	<td><input type="text" id="totalDeptosProyecto" /></td>
	<td><b>Bodegas :</b></td>
	<td><input type="text" id="bodegasProyecto" /></td>
<tr>

<tr>
	<td><b>Estacionamientos :</b></td>
	<td><input type="text" id="estacionamientosProyecto" /></td>
	<td><b>Estacionamientos Minusvalidos :</b></td>
	<td><input type="text" id="estacionamientosMinProyecto" /></td>
<tr>

<tr>
	<td><b>Estacionamientos Visitas :</b></td>
	<td><input type="text" id="estacionamientosVisitaProyecto" /></td>
	<td><b>Total Estacionamiento :</b></td>
	<td><input type="text" id="totalEstacionamientoProyecto" /></td>
<tr>
<tr height="35">
	<td colspan="4" style="text-align:center">
	
		
	    <button name="" class="btn btn-primary" onclick="guardarProyecto()" /><i class="icon-ok icon-white"></i>&nbsp;Guardar Proyecto</button> 
	</td>
</tr>
</table>
</div>


</div>
<br><br>
</fieldset>';
?>