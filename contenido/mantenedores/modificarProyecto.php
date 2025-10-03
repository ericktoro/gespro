<?php
$proyecto_codigo=$_GET['pyt'];

$sql="
SELECT
proyecto_nombre,
proyecto_direccionobra,
proyecto_region,
proyecto_comunaobra,
proyecto_inmobiliaria,
proyecto_rutinmobiliaria,
proyecto_rolservicioii,
proyecto_constructora,
proyecto_arquitecto,
proyecto_revisorinterno,
proyecto_revisorexterno,
proyecto_calculista,
proyecto_constructor,
proyecto_banco,
proyecto_etapa,
proyecto_mapalatitud,
proyecto_mapalongitud,
proyecto_observacionubicaion,
proyecto_superficie_terreno,
proyecto_superficie_bajo_losa,
proyecto_superficie_venta,
proyecto_superficie_espaciocomun,
proyecto_superficie_terraza,
proyecto_superficie_terrazacomun,
proyecto_superficie_subterraneo,
proyecto_superficie_areasverdes,
proyecto_pisos,
proyecto_ocupacionsuelo,
proyecto_constructividad,
proyecto_cantidad1dormitirio,
proyecto_cantidad2dormitirio,
proyecto_cantidad3dormitirio,
proyecto_cantidaddormitirio1ambiente,
proyecto_cantidadloft,
proyecto_cantidadlocal,
proyecto_totaldepartamentos,
proyecto_cantidadbodegas,
proyecto_cantidadestacionamiento,
proyecto_cantidadestacionamiento_minusvalido,
proyecto_cantidadestacionamiento_visita,
proyecto_totalestacionamiento,
proyecto_fiscalia,
proyecto_observaciones,
proyecto_arquitectura_ingenieria,
proyecto_valorcompraterreno
FROM `proyecto`
WHERE `proyecto`.`proyecto_codigo` = $proyecto_codigo
GROUP BY  `proyecto`.`proyecto_codigo`
";
$proyecto = $base6->GetRow($sql);


$sql="
		SELECT
		comuna_region_nombre,comuna_region
		FROM `comuna`
		GROUP BY comuna.`comuna_region`
		ORDER BY comuna.`comuna_region` ASC
";
$menuRegion=$base6->Execute($sql);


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


$sql=" SELECT
		  CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre
		FROM
		  remuneracion.altabaja
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  remuneracion.personal.personal_usuariosistema <> '0' AND
		  remuneracion.personal.personal_usuariosistema <> '' AND
		  remuneracion.altabaja.cargos_codigo = 214 AND
  		  remuneracion.altabaja.personal_egreso >= '".date('Y-m-d')."'
  		  remuneracion.personal.personal_usuariosistema = '".$proyecto['proyecto_fiscalia']."'
		GROUP BY
		  remuneracion.personal.personal_usuariosistema
		ORDER BY
		  remuneracion.personal.personal_apaterno,
		  remuneracion.personal.personal_amaterno,
		  remuneracion.personal.personal_nombre";
		  
$nombre_fiscalia=$base6->GetOne($sql);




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

$sql="  SELECT
		  CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre
		FROM
		  remuneracion.altabaja
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  remuneracion.personal.personal_usuariosistema <> '0' AND
		  remuneracion.personal.personal_usuariosistema <> '' AND
		  (remuneracion.altabaja.cargos_codigo = 209 OR remuneracion.altabaja.cargos_codigo = 80) AND
  		  remuneracion.altabaja.personal_egreso >= '".date('Y-m-d')."' AND 
  		  remuneracion.personal.personal_usuariosistema = '".$proyecto['proyecto_arquitectura_ingenieria']."'
		GROUP BY
		  remuneracion.personal.personal_usuariosistema
		ORDER BY
		  remuneracion.personal.personal_apaterno,
		  remuneracion.personal.personal_amaterno,
		  remuneracion.personal.personal_nombre";

$nombre_arquitectura_ingenieria=$base6->GetOne($sql);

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

$sql="
	SELECT 
	   banco.banco_nombre
	FROM
	  banco
	  WHERE banco_id = ".$proyecto['proyecto_banco']."
	GROUP BY banco.banco_id
	ORDER BY banco.banco_nombre
";
$nombre_banco=$base2->GetOne($sql);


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


$sql="
		SELECT 
	  empresa.empresa_nombre
	FROM
	  empresa
	WHERE
	  empresa.empresa_tipo = 1 and empresa_codigo = ".$proyecto['proyecto_constructora']."
	GROUP BY empresa.empresa_codigo
	ORDER BY empresa.empresa_nombre
";

$nombre_constructora=$base3->GetOne($sql);
$sql="
		SELECT 
	  empresa.empresa_nombre
	FROM
	  empresa
	WHERE
	  empresa.empresa_tipo = 2 and empresa_codigo = ".$proyecto['proyecto_inmobiliaria']."
	GROUP BY empresa.empresa_codigo
	ORDER BY empresa.empresa_nombre
";

$nombre_inmobiliaria=$base3->GetOne($sql);

$sql="	SELECT
		GESPRO.comuna.comuna_region_nombre as nombre
		FROM GESPRO.comuna
		WHERE GESPRO.comuna.comuna_region = ".$proyecto['proyecto_region']."
		AND GESPRO.comuna.comuna_codigo = ".$proyecto['proyecto_comunaobra']."
		GROUP BY GESPRO.comuna.comuna_region";
$nombreRegion=$base6->GetOne($sql);




$script_body="onload='cargarComuna_tres(".$proyecto['proyecto_comunaobra'].");'";

$contenido.='

<div class="well">
<h2>Actualizacion Proyecto</h2><hr>
<div class="well">
<h4>Identificacion de Proyecto</h4><hr>
<table width="100%" align="center" class="table table-bordered table-striped">
<tr>
	<td><b>Nombre :</b></td>
	<td><input type="text" id="nombreProyecto" value="'.$proyecto['proyecto_nombre'].'"/><b>(*)</b></td>
	<td><b>Direccion :</b></td>
	<td><input type="text" id="direccionProyecto" value="'.$proyecto['proyecto_direccionobra'].'" /><b>(*)</b></td>
<tr>

<tr>
	<td><b>Region :</b></td>
	<td>
		'.$menuRegion->GetMenu('proyecto_region',$nombreRegion,FALSE,'','"id="regionProyecto" name="regionProyecto""','onchange="cargarComuna_dos();"').'<b>(*)</b>
	</td>
	<td><b>Comuna :</b></b></td>
	<td>
		  <select name="comunaProyecto" id="comunaProyecto"></select><b>(*)</b>
	</td>
<tr>

<tr>
	<td><b>Inmobiliaria :</b></b></td>
	<td>
		'.$menuInmobiliaria->GetMenu('proyecto_inmobiliaria',$nombre_inmobiliaria,FALSE,'','"id="inmobiliariaProyecto""','').'<b>(*)</b>
	</td>
	<td><b>Rut Inmobiliaria :</b></td>
	<td><input type="text" id="rutInmobiliariaProyecto"  value="'.$proyecto['proyecto_rutinmobiliaria'].'" /><b>(*)</b></td>
<tr>

<tr>
	<td><b>Rol SII :</b></td>
	<td><input type="text" id="rolSImpuestosProyecto" value="'.$proyecto['proyecto_rolservicioii'].'"/><b>(*)</b></td>
	<td><b>Constructora :</b></td>
	<td>'.$menuConstructora->GetMenu('proyecto_constructora',$nombre_constructora,FALSE,'','"id="contructoraProyecto""','').'<b>(*)</b></td>
<tr>

<tr>
	<td><b>Arquitecto A Cargo :</b></td>
	<td><input type="text" id="arquitectoProyecto" value="'.$proyecto['proyecto_arquitecto'].'"/><b>(*)</b></td>
	<td><b>Revisor Interno :</b></td>
	<td><input type="text" id="revisorInternoProyecto" value="'.$proyecto['proyecto_revisorinterno'].'"/><b>(*)</b></td>
<tr>

<tr>
	<td><b>Revisor Externo :</b></td>
	<td><input type="text" id="revisorExternoProyecto" value="'.$proyecto['proyecto_revisorexterno'].'"/><b>(*)</b></td>
	<td><b>Calculista :</b></td>
	<td><input type="text" id="calculistaProyecto" value="'.$proyecto['proyecto_calculista'].'"/><b>(*)</b></td>
<tr>

<tr>
	<td><b>Constructor :</b></td>
	<td><input type="text" id="constructorProyecto" value="'.$proyecto['proyecto_constructor'].'"/><b>(*)</b></td>
	<td><b>Banco Proyecto :</b></td>
	<td>
	<!--<input type="text" id="bancoProyecto" />-->
		'.$menuBanco->GetMenu('proyecto_banco',$nombre_banco,true,'','"id="bancoProyecto""','').'<b>(*)</b>
	
	</td>
<tr>
<tr>
	<td><b>Etapa :</b></td>
	<td><input type="text" id="etapaProyecto" value="'.$proyecto['proyecto_etapa'].'"/><b>(*)</b></td>
	<td><b>Fiscalia</td>
	<td>'.$menuFiscalia->GetMenu('proyecto_fiscalia',$nombre_fiscalia,FALSE,'','"id="fiscalia""','').'<b>(*)</b></td>
<tr>

<tr>
	<td><b>Arquitectura e Ingenieria :</b></td>
	<td>'.$menuArquitecturaIngenieria->GetMenu('proyecto_arquitectura_ingenieria',$nombre_arquitectura_ingenieria,true,'','"id="aingenieria""','').'<b>(*)</b></td>
	<td><b>Valor Compra Terreno :</td>
	<td><input type="text" id="valorTerrenoProyecto" value="'.$proyecto['proyecto_valorcompraterreno'].'"/><b>(*)</b></td>
<tr>


<tr>
	<td colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td colspan="4"><textarea cols="80" rows="3" id="observacionProyecto" class="input-xxlarge" >'.$proyecto['proyecto_observaciones'].'</textarea></td>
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
	<td><b><input type="text" id="latitudProyecto" value="'.$proyecto['proyecto_mapalatitud'].'" /></td>
	<td><b>Longitud (mapa)</b></td>
	<td><input type="text" id="longitudProyecto" value="'.$proyecto['proyecto_mapalongitud'].'" /></td>
</tr>
<tr>
	<td colspan="4"><b>Observaciones :</b></td>
</tr>
<tr>	
	<td colspan="4"><textarea cols="80" rows="3" id="observacionUbicacionProyecto" class="input-xxlarge" >'.$proyecto['proyecto_observacionubicaion'].'</textarea></td>
</tr>
</table>
</div>
<br>



<div class="well">
<h4>Detalle de Superficie</h4><hr>
<table width="100%" class="table table-bordered table-striped">
<tr>
	<td><b>Mts2 Terreno :</b></td>
	<td><input type="text" id="mt2TerrenoProyecto" value="'.$proyecto['proyecto_superficie_terreno'].'"/></td>
	<td><b>Mts2 Construidos :</b></td>
	<td><input type="text" id="mt2ContruidosProyecto" value="'.$proyecto['proyecto_superficie_bajo_losa'].'"/></td>
<tr>

<tr>
	<td><b>Mts2 Venta :</b></td>
	<td><input type="text" id="mt2VentaProyecto" value="'.$proyecto['proyecto_superficie_venta'].'"/></td>
	<td><b>Mts2 Comun :</b></td>
	<td><input type="text" id="mt2ComunProyecto" value="'.$proyecto['proyecto_superficie_espaciocomun'].'"/></td>
<tr>

<tr>
	<td><b>Mts2 Terrazas deptos. :</b></td>
	<td><input type="text" id="mt2TerrazasDeptosProyecto" value="'.$proyecto['proyecto_superficie_terraza'].'"/></td>
	<td><b>Mts2 Terrazas comun :</b></td>
	<td><input type="text" id="mt2TerrazasComunProyecto" value="'.$proyecto['proyecto_superficie_terrazacomun'].'"/></td>
<tr>

<tr>
	<td><b>Mts2 Subterraneo :</b></td>
	<td><input type="text" id="mt2SubterraneoProyecto" value="'.$proyecto['proyecto_superficie_subterraneo'].'"/></td>
	<td><b>Mts2 Areas Verdes :</b></td>
	<td><input type="text" id="mt2AreasVerdeProyecto" value="'.$proyecto['proyecto_superficie_areasverdes'].'"/></td>
<tr>

<tr>
	<td><b>N pisos :</b></td>
	<td><input type="text" id="numeroPisosProyecto" value="'.$proyecto['proyecto_pisos'].'"/></td>
	<td><b>Ocupacion Suelo :</b></td>
	<td><input type="text" id="ocupacionSueloProyecto" value="'.$proyecto['proyecto_ocupacionsuelo'].'"/></td>
<tr>

<tr>
	<td><b>Constructividad:</b></td>
	<td><input type="text" id="constructividadProyecto" value="'.$proyecto['proyecto_constructividad'].'"/></td>
	<td></td>
	<td></td>
<tr>


</table>

</div>
<br>

<div class="well">
<h4>Detalle Recinto</h4><hr>
<table width="100%" align="center">
<tr>
	<td><b>Cantidad 1 Dorm. :</b></td>
	<td><input type="text" id="cantidad1DormProyecto" value="'.$proyecto['proyecto_cantidad1dormitirio'].'"/></td>
	<td><b>Cantidad 2 Dorm. :</b></td>
	<td><input type="text" id="cantidad2DormProyecto" value="'.$proyecto['proyecto_cantidad2dormitirio'].'"/></td>
<tr>

<tr>
	<td><b>Cantidad 3 Dorm. :</b></td>
	<td><input type="text" id="cantidad3DormProyecto" value="'.$proyecto['proyecto_cantidad3dormitirio'].'"/></td>
	<td><b>Cantidad 1 Ambiente :</b></td>
	<td><input type="text" id="cantidad1AmbProyecto" value="'.$proyecto['proyecto_cantidaddormitirio1ambiente'].'"/></td>
<tr>

<tr>
	<td><b>Loft :</b></td>
	<td><input type="text" id="loftProyecto" value="'.$proyecto['proyecto_cantidadloft'].'"/></td>
	<td><b>Local</b></td>
	<td><input type="text" id="localProyecto" value="'.$proyecto['proyecto_cantidadlocal'].'"/></td>
<tr>

<tr>
	<td><b>Total Deptos. :</b></td>
	<td><input type="text" id="totalDeptosProyecto" value="'.$proyecto['proyecto_totaldepartamentos'].'"/></td>
	<td><b>Bodegas</b></td>
	<td><input type="text" id="bodegasProyecto" value="'.$proyecto['proyecto_cantidadbodegas'].'"/></td>
<tr>

<tr>
	<td><b>Estacionamientos :</b></td>
	<td><input type="text" id="estacionamientosProyecto" value="'.$proyecto['proyecto_cantidadestacionamiento'].'"/></td>
	<td><b>Estacionamientos Minusvalidos </b></td>
	<td><input type="text" id="estacionamientosMinProyecto" value="'.$proyecto['proyecto_cantidadestacionamiento_minusvalido'].'"/></td>
<tr>

<tr>
	<td><b>Estacionamientos Visitas:</b></td>
	<td><input type="text" id="estacionamientosVisitaProyecto" value="'.$proyecto['proyecto_cantidadestacionamiento_visita'].'"/></td>
	<td><b>Total Estacionamiento</b></td>
	<td><input type="text" id="totalEstacionamientoProyecto" value="'.$proyecto['proyecto_totalestacionamiento'].'"/></td>
<tr>
<tr height="35">

	
	<td colspan="4" align="center">
		
		 <button name="" class="btn btn-primary" onclick="actualizarProyecto('.$proyecto_codigo.')" /><i class="icon-ok icon-white"></i>&nbsp;Modificar Proyecto</button> 
	
	</td>
</tr>

<tr height="35">

	<td colspan="4" align="center">
		
		 <button name="" class="btn btn-primary" onclick="irMantencionHitos('.$proyecto_codigo.');" /><i class="icon-ok icon-white"></i>&nbsp;Modificar Hitos</button> 
	
	</td>
</tr>


</table>
</div>
</div>
<br>
</div>';
?>