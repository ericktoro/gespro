<?php
include ('config.php');

// funciones JSON
function json_encode_string($in_str)
{
	//$charset = "UTF-8";
	$charset = "ISO-8859-1";
	mb_internal_encoding($charset);
	$convmap = array(0x80, 0xFFFF, 0, 0xFFFF);
	$str = "";
	for($i=mb_strlen($in_str)-1; $i>=0; $i--){
		$mb_char = mb_substr($in_str, $i, 1);
		if(mb_ereg("&#(\\d+);", mb_encode_numericentity($mb_char, $convmap, $charset), $match))
		$str = sprintf("\\u%04x", $match[1]) . $str;
		else
		$str = $mb_char . $str;
	}
	return $str;
}

function php_json_encode($arr){
	$json_str = "";
	if(is_array($arr)){
		$pure_array = true;
		$array_length = count($arr);
		for($i=0;$i<$array_length;$i++){
			if(! isset($arr[$i])){
				$pure_array = false;
				break;
			}
		}
		if($pure_array){
			$json_str ="[";
			$temp = array();
			for($i=0;$i<$array_length;$i++)
			$temp[] = sprintf("%s", php_json_encode($arr[$i]));
			$json_str .= implode(",",$temp);
			$json_str .="]";
		}else{
			$json_str ="{";
			$temp = array();
			foreach($arr as $key => $value)
			$temp[] = sprintf("\"%s\":%s", $key, php_json_encode($value));
			$json_str .= implode(",",$temp);
			$json_str .="}";
		}
	}else{
		if(is_string($arr)){
			$json_str = "\"". json_encode_string($arr) . "\"";
		}elseif(is_numeric($arr)){
			$json_str = $arr;
		}else{
			$json_str = "\"". json_encode_string($arr) . "\"";
		}
	}
	return $json_str;
}

//recupera variables

$datos= array();
$id_funcion=$_POST["id_funcion"];
$datos=unserialize(urldecode(stripslashes($_GET["datos"])));
$idOperacion=$_POST["idOperacion"];
$idMenu=$_POST["idMenu"];
$idCodigoPerfil=$_POST["idCodigoPerfil"];
$fecha=$_POST["fecha"];
$hora=$_POST["hora"];
$idUsuario=$_POST["idUsuario"];
$opcion=$_POST['opcion'];
$idProyecto=$_POST["idProyecto"];
$region = $_POST['region'];
/// MANTENEDOR DE TERRENO
$terrenoCodigo          = $_POST['terrenoCodigo'];
$comuna                 = $_POST['comuna'];
$nombreTerreno          = $_POST['nombreTerreno'];
$direccionTerreno       = $_POST['direccionTerreno'];
$metrosCuadradosTerreno = $_POST['metrosCuadradosTerreno'];
$latitudTerreno         = $_POST['latitudTerreno'];
$longitudTerreno        = $_POST['longitudTerreno'];
$observacionTerreno     = $_POST['observacionTerreno'];
$nombreContacto         = $_POST['nombreContacto'];
$direccionContacto      = $_POST['direccionContacto'];
$celularContacto		= $_POST['celularContacto'];
$correoContacto			= $_POST['correoContacto'];
$nombrePropietario		= $_POST['nombrePropietario'];
$telefonoPropietario	= $_POST['telefonoPropietario'];
$celularPropietario		= $_POST['celularPropietario'];
$correoPropietario		= $_POST['correoPropietario'];
$observacionPropietario	= $_POST['observacionPropietario'];
/// MANTENEDOR DE PROYECTO

$nombreProyecto= $_POST['nombreProyecto'];
$direccionProyecto= $_POST['direccionProyecto'];
$regionProyecto= $_POST['regionProyecto'];
$comunaProyecto= $_POST['comunaProyecto'];
$inmobiliariaProyecto= $_POST['inmobiliariaProyecto'];
$rutInmobiliariaProyecto= $_POST['rutInmobiliariaProyecto'];
$rolSImpuestosProyecto= $_POST['rolSImpuestosProyecto'];
$contructoraProyecto= $_POST['contructoraProyecto'];
$arquitectoProyecto= $_POST['arquitectoProyecto'];
$revisorInternoProyecto= $_POST['revisorInternoProyecto'];
$revisorExternoProyecto= $_POST['revisorExternoProyecto'];
$calculistaProyecto= $_POST['calculistaProyecto'];
$constructorProyecto= $_POST['constructorProyecto'];
$bancoProyecto= $_POST['bancoProyecto'];
$etapaProyecto= $_POST['etapaProyecto'];
$latitudProyecto= $_POST['latitudProyecto'];
$longitudProyecto= $_POST['longitudProyecto'];
$observacionUbicacionProyecto= $_POST['observacionUbicacionProyecto'];
$mt2TerrenoProyecto= $_POST['mt2TerrenoProyecto'];
$mt2ContruidosProyecto= $_POST['mt2ContruidosProyecto'];
$mt2VentaProyecto= $_POST['mt2VentaProyecto'];
$mt2ComunProyecto= $_POST['mt2ComunProyecto'];
$mt2TerrazasDeptosProyecto= $_POST['mt2TerrazasDeptosProyecto'];
$mt2TerrazasComunProyecto= $_POST['mt2TerrazasComunProyecto'];
$mt2SubterraneoProyecto= $_POST['mt2SubterraneoProyecto'];
$mt2AreasVerdeProyecto= $_POST['mt2AreasVerdeProyecto'];
$numeroPisosProyecto= $_POST['numeroPisosProyecto'];
$ocupacionSueloProyecto= $_POST['ocupacionSueloProyecto'];
$constructividadProyecto= $_POST['constructividadProyecto'];
$cantidad1DormProyecto= $_POST['cantidad1DormProyecto'];
$cantidad2DormProyecto= $_POST['cantidad2DormProyecto'];
$cantidad3DormProyecto= $_POST['cantidad3DormProyecto'];
$cantidad1AmbProyecto= $_POST['cantidad1AmbProyecto'];
$loftProyecto= $_POST['loftProyecto'];
$localProyecto= $_POST['localProyecto'];
$totalDeptosProyecto= $_POST['totalDeptosProyecto'];
$bodegasProyecto= $_POST['bodegasProyecto'];
$estacionamientosProyecto= $_POST['estacionamientosProyecto'];
$estacionamientosMinProyecto= $_POST['estacionamientosMinProyecto'];
$estacionamientosVisitaProyecto= $_POST['estacionamientosVisitaProyecto'];
$totalEstacionamientoProyecto= $_POST['totalEstacionamientoProyecto'];
$fiscalia = $_POST['fiscalia'];
$observacionProyecto = $_POST['observacionProyecto'];
$arquitectura_ingenieria =$_POST['arquitectura_ingenieria'];
$valorTerrenoProyecto = $_POST['valorTerrenoProyecto'];
$proyecto_codigo = $_POST['proyecto_codigo'];

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////FUNCIONES SISTEMA /////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiaPerfil($json,$base6,$idCodigoPerfil,$idMenu,$idOperacion){
	$respuesta= array();
	//$base->debug=true;
	$base6->SetFetchMode(ADODB_FETCH_NUM);
	if ($idOperacion == 0){
		$sql = "SELECT menu1_codigo FROM menu2 WHERE menu2_codigo = '$idMenu'";
		$menu1=$base6->GetOne($sql);
		$sql = "INSERT INTO acceso (menu1_codigo, menu2_codigo, perfil_codigo) VALUES ('$menu1', '$idMenu', '$idCodigoPerfil')";
		$base6->Execute($sql);
	}
	if ($idOperacion != 0 ){
		$sql = "DELETE FROM acceso WHERE menu2_codigo = '$idMenu' AND perfil_codigo = '$idCodigoPerfil' ";
		$base6->Execute($sql);
	}
	//$respuesta["perfil"]=$perfiles;
	echo $json->encode($respuesta);
}

if ($id_funcion=="cambiaPerfil"){
	cambiaPerfil($json,$base6,$idCodigoPerfil,$idMenu,$idOperacion);
}

function cargar_menus2($json,$base6,$idMenu){
	$respuesta= array();
	//$base2->debug=true;
	$base6->SetFetchMode(ADODB_FETCH_NUM);
	$sql = "SELECT menu2_codigo, menu2_descripcion FROM menu2 WHERE menu1_codigo='$idMenu' ORDER BY menu2_descripcion ASC";
	$menus2=$base6->GetArray($sql);
	$respuesta["menu"]=$menus2;
	echo $json->encode($respuesta);
}

if ($id_funcion=="cargar_menus2"){
	cargar_menus2($json,$base6,$idMenu);
}

function crearTempChat($json,$base5,$idUsuario,$fecha,$hora){
	$respuesta= array();
	//$base5->debug=true;
	$base5->SetFetchMode(ADODB_FETCH_NUM);
	$sql="SELECT COUNT(temp_usuario_id) FROM temp WHERE temp_usuario_id = '$idUsuario'";
	$existe=$base5->GetOne($sql);
	if ($existe == 0) {
		$sql="INSERT INTO temp (temp_usuario_id, temp_fecha, temp_hora) VALUES ('$idUsuario', '$fecha', '$hora')";
		$base5->Execute($sql);
	}
	else {
		$sql="UPDATE temp SET temp_fecha = '$fecha', temp_hora = '$hora' WHERE temp_usuario_id = '$idUsuario' ";
		$base5->Execute($sql);
	}
	$respuesta["menu"]=$menus2;
	echo $json->encode($respuesta);
}

if ($id_funcion=="crearTempChat"){
	crearTempChat($json,$base5,$idUsuario,$fecha,$hora);
}

function enviarMsg($json,$base5,$mensaje,$fecha,$hora,$idUsuario,$destino){
	$respuesta= array();
	//$base5->debug=true;
	$base5->SetFetchMode(ADODB_FETCH_NUM);
	$sql="INSERT INTO msg (usuario_id, chat_msg, chat_fecha, chat_hora, chat_destino) VALUES ('$idUsuario', '$mensaje', '$fecha', '$hora', '$destino')";
	$base5->Execute($sql);
	$respuesta["menu"]=$menus2;
	echo $json->encode($respuesta);
}

if ($id_funcion=="enviarMsg"){
	enviarMsg($json,$base5,$mensaje,$fecha,$hora,$idUsuario,$destino);
}


function realizarInicioProyecto($json,$base6,$idProyecto){
	//$respuesta= array();
	$base6->debug=true;
	$base6->SetFetchMode(ADODB_FETCH_NUM);
	$fechaActual=date('Y-m-d h:i:s');
	
	$sql="  SELECT 
			  `hitoproy`.hitoproy_codigo
			FROM
			  `hitoproy`
			  INNER JOIN `moduloproy` ON (`hitoproy`.moduloproy_codigo = `moduloproy`.moduloproy_codigo)
			WHERE
			  `moduloproy`.moduloproy_orden = 0 AND 
			  `moduloproy`.proyecto_codigo = $idProyecto AND 
			  `hitoproy`.hitoproy_orden = 1";
	$hitoproy_codigo=$base6->GetOne($sql);
	
	$sql = "UPDATE hitoproy SET 
	 		  hitoproy_fecha_inicio_presupuestada= '$fechaActual',
			  hitoproy_fecha_termino_presupuestada= '$fechaActual',
			  hitoproy_fecha_inicio_real= '$fechaActual',
			  hitoproy_fecha_termino_real= '$fechaActual',
	          hitoproy_estado = 1,
	          hitoproy_porcentaje_avance=1 
	        WHERE hitoproy.hitoproy_codigo = $hitoproy_codigo";
	$base6->Execute($sql);
	
	$respuesta=$idProyecto;
	echo $json->encode($respuesta);
}

if ($id_funcion=="realizarInicioProyecto"){
	realizarInicioProyecto($json,$base6,$idProyecto);
}

function cargarComuna($json,$base6,$region)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	$respuesta = array();	
	$sql="SELECT comuna_codigo,comuna_nombre FROM comuna WHERE comuna_region = $region";
	$comunas=$base6->GetArray($sql);
	$respuesta["menu"]=$comunas;
	echo $json->encode($respuesta);
}
if ($id_funcion=="cargarComuna")
{
	cargarComuna($json,$base6,$region);
}
function cargarComunaDos($json,$base6,$comuna)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	$respuesta = array();	
	$sql="SELECT comuna_codigo,comuna_nombre FROM comuna WHERE comuna_codigo=$comuna";
	$comunas=$base6->GetArray($sql);
	$respuesta["menu"]=$comunas;
	echo $json->encode($respuesta);
}
if ($id_funcion=="cargarComunaDos")
{
	cargarComunaDos($json,$base6,$comuna);
}

function guardarTerreno($json,$base6,$comuna,$nombreTerreno,$direccionTerreno,$metrosCuadradosTerreno,$latitudTerreno,$longitudTerreno,$observacionTerreno,
$nombreContacto,$direccionContacto,$celularContacto,$correoContacto,$nombrePropietario,$telefonoPropietario,$celularPropietario,$correoPropietario,$observacionPropietario)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	
	$sql="INSERT INTO terreno 
	(comuna_codigo,terreno_nombre,terreno_direccion,terreno_metros2,terreno_latitud,terreno_longitud,terreno_observaciongeografica,
	 nombre_contacto,direccion_contacto,celular_contacto,correo_contacto,terreno_nombredueno,terreno_fonodueno,terreno_celulardueno,
	 terreno_maildueno,terreno_observaciondueno) 
	 VALUES 
	(
		$comuna,'$nombreTerreno','$direccionTerreno','$metrosCuadradosTerreno',$latitudTerreno,$longitudTerreno,'$observacionTerreno',
	    '$nombreContacto','$direccionContacto','$celularContacto','$correoContacto','$nombrePropietario','$telefonoPropietario','$celularPropietario',
	    '$correoPropietario','$observacionPropietario'
    )";
	$base6->Execute($sql);
	
	//print $sql;
	
    
    $respuesta=1;
    echo $json->encode($respuesta);
}
if($id_funcion=="guardarTerreno")
{
	guardarTerreno($json,$base6,$comuna,$nombreTerreno,$direccionTerreno,$metrosCuadradosTerreno,$latitudTerreno,$longitudTerreno,$observacionTerreno,
	$nombreContacto,$direccionContacto,$celularContacto,$correoContacto,$nombrePropietario,$telefonoPropietario,$celularPropietario,$correoPropietario,$observacionPropietario);
}


function actualizarTerreno($json,$base6,$terrenoCodigo,$comuna,$nombreTerreno,$direccionTerreno,$metrosCuadradosTerreno,$latitudTerreno,$longitudTerreno,$observacionTerreno,
$nombreContacto,$direccionContacto,$celularContacto,$correoContacto,$nombrePropietario,$telefonoPropietario,$celularPropietario,$correoPropietario,$observacionPropietario)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	/*
	$sql="INSERT INTO terreno 
	(comuna_codigo,terreno_nombre,terreno_direccion,terreno_metros2,terreno_latitud,terreno_longitud,terreno_observaciongeografica,
	 nombre_contacto,direccion_contacto,celular_contacto,correo_contacto,terreno_nombredueno,terreno_fonodueno,terreno_celulardueno,
	 terreno_maildueno,terreno_observaciondueno) 
	 VALUES 
	(
		$comuna,'$nombreTerreno','$direccionTerreno','$metrosCuadradosTerreno',$latitudTerreno,$longitudTerreno,'$observacionTerreno',
	    '$nombreContacto','$direccionContacto','$celularContacto','$correoContacto','$nombrePropietario','$telefonoPropietario','$celularPropietario',
	    '$correoPropietario','$observacionPropietario'
    )";
	*/
	$sql="
	UPDATE terreno SET 
		comuna_codigo =$comuna,
		terreno_nombre ='$nombreTerreno',
		terreno_direccion ='$direccionTerreno',
		terreno_metros2 ='$metrosCuadradosTerreno',
		terreno_latitud =$latitudTerreno,
		terreno_longitud =$longitudTerreno,
		terreno_observaciongeografica ='$observacionTerreno',
		nombre_contacto = '$nombreContacto',
		direccion_contacto ='$direccionContacto',
		celular_contacto ='$celularContacto',
		terreno_contactoemail ='$correoContacto',
		terreno_nombredueno ='$nombrePropietario',
		terreno_fonodueno ='$telefonoPropietario',
		terreno_celulardueno ='$celularPropietario',
		terreno_maildueno ='$correoPropietario',
		terreno_observaciondueno ='$observacionPropietario'
	WHERE terreno_codigo = $terrenoCodigo
	";

	$base6->Execute($sql);
	
	//print $sql;
    $respuesta=1;
    echo $json->encode($respuesta);
}

if($id_funcion=="actualizarTerreno")
{
	actualizarTerreno($json,$base6,$terrenoCodigo,$comuna,$nombreTerreno,$direccionTerreno,$metrosCuadradosTerreno,$latitudTerreno,$longitudTerreno,$observacionTerreno,
$nombreContacto,$direccionContacto,$celularContacto,$correoContacto,$nombrePropietario,$telefonoPropietario,$celularPropietario,$correoPropietario,$observacionPropietario);
}


function guardarProyecto($json,$base6,$nombreProyecto,$direccionProyecto,$regionProyecto,$comunaProyecto,$inmobiliariaProyecto,$rutInmobiliariaProyecto,$rolSImpuestosProyecto,
$contructoraProyecto,$arquitectoProyecto,$revisorInternoProyecto,$revisorExternoProyecto,$calculistaProyecto,$constructorProyecto,$bancoProyecto,$etapaProyecto,$latitudProyecto,
$longitudProyecto,$observacionUbicacionProyecto,$mt2TerrenoProyecto,$mt2ContruidosProyecto,$mt2VentaProyecto,$mt2ComunProyecto,$mt2TerrazasDeptosProyecto,$mt2TerrazasComunProyecto,
$mt2SubterraneoProyecto,$mt2AreasVerdeProyecto,$numeroPisosProyecto,$ocupacionSueloProyecto,$constructividadProyecto,$cantidad1DormProyecto,$cantidad2DormProyecto,$cantidad3DormProyecto,
$cantidad1AmbProyecto,$loftProyecto,$localProyecto,$totalDeptosProyecto,$bodegasProyecto,$estacionamientosProyecto,$estacionamientosMinProyecto,$estacionamientosVisitaProyecto,$totalEstacionamientoProyecto,
$fiscalia,$observacionProyecto,$arquitectura_ingenieria,$valorTerrenoProyecto)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$sql="INSERT INTO proyecto (proyecto_nombre,proyecto_direccionobra,proyecto_region,proyecto_comunaobra,proyecto_inmobiliaria,proyecto_rutinmobiliaria,proyecto_rolservicioii,
	proyecto_constructora,proyecto_arquitecto,proyecto_revisorinterno,proyecto_revisorexterno,proyecto_calculista,proyecto_constructor,proyecto_banco,proyecto_etapa,proyecto_mapalatitud,
	proyecto_mapalongitud,proyecto_observacionubicaion,proyecto_superficie_terreno,proyecto_superficie_bajo_losa,proyecto_superficie_venta,proyecto_superficie_espaciocomun,proyecto_superficie_terraza,proyecto_superficie_terrazacomun,
	proyecto_superficie_subterraneo,proyecto_superficie_areasverdes,proyecto_pisos,proyecto_ocupacionsuelo,proyecto_constructividad,proyecto_cantidad1dormitirio,proyecto_cantidad2dormitirio,proyecto_cantidad3dormitirio,
	proyecto_cantidaddormitirio1ambiente,proyecto_cantidadloft,proyecto_cantidadlocal,proyecto_totaldepartamentos,proyecto_cantidadbodegas,proyecto_cantidadestacionamiento,proyecto_cantidadestacionamiento_minusvalido,
	proyecto_cantidadestacionamiento_visita,proyecto_totalestacionamiento,proyecto_fiscalia,proyecto_observaciones,proyecto_arquitectura_ingenieria,proyecto_valorcompraterreno,
	proyecto_fechacreacion,usuario_codigo)
	values
	('$nombreProyecto','$direccionProyecto',$regionProyecto,$comunaProyecto,'$inmobiliariaProyecto','$rutInmobiliariaProyecto','$rolSImpuestosProyecto',
	 '$contructoraProyecto','$arquitectoProyecto','$revisorInternoProyecto','$revisorExternoProyecto','$calculistaProyecto','$constructorProyecto',$bancoProyecto,$etapaProyecto,$latitudProyecto,
	  $longitudProyecto,'$observacionUbicacionProyecto',$mt2TerrenoProyecto,$mt2ContruidosProyecto,$mt2VentaProyecto,$mt2ComunProyecto,$mt2TerrazasDeptosProyecto,$mt2TerrazasComunProyecto,
	  $mt2SubterraneoProyecto,$mt2AreasVerdeProyecto,$numeroPisosProyecto,$ocupacionSueloProyecto,$constructividadProyecto,$cantidad1DormProyecto,$cantidad2DormProyecto,$cantidad3DormProyecto,
	  $cantidad1AmbProyecto,$loftProyecto,$localProyecto,$totalDeptosProyecto,$bodegasProyecto,$estacionamientosProyecto,$estacionamientosMinProyecto,$estacionamientosVisitaProyecto,$totalEstacionamientoProyecto,
	  '$fiscalia','$observacionProyecto','$arquitectura_ingenieria',$valorTerrenoProyecto,now(),'$nombreUsuario'
	)";
	$base6->Execute($sql);
	$resultado=$base6->Affected_Rows();
	if($resultado>0)
	{
		$respuesta=1;
	}
	echo $json->encode($respuesta);
}
if($id_funcion=='guardarProyecto')
{
	guardarProyecto($json,$base6,$nombreProyecto,$direccionProyecto,$regionProyecto,$comunaProyecto,$inmobiliariaProyecto,$rutInmobiliariaProyecto,$rolSImpuestosProyecto,
	$contructoraProyecto,$arquitectoProyecto,$revisorInternoProyecto,$revisorExternoProyecto,$calculistaProyecto,$constructorProyecto,$bancoProyecto,$etapaProyecto,$latitudProyecto,
	$longitudProyecto,$observacionUbicacionProyecto,$mt2TerrenoProyecto,$mt2ContruidosProyecto,$mt2VentaProyecto,$mt2ComunProyecto,$mt2TerrazasDeptosProyecto,$mt2TerrazasComunProyecto,
	$mt2SubterraneoProyecto,$mt2AreasVerdeProyecto,$numeroPisosProyecto,$ocupacionSueloProyecto,$constructividadProyecto,$cantidad1DormProyecto,$cantidad2DormProyecto,$cantidad3DormProyecto,
	$cantidad1AmbProyecto,$loftProyecto,$localProyecto,$totalDeptosProyecto,$bodegasProyecto,$estacionamientosProyecto,$estacionamientosMinProyecto,$estacionamientosVisitaProyecto,$totalEstacionamientoProyecto,
	$fiscalia,$observacionProyecto,$arquitectura_ingenieria,$valorTerrenoProyecto);
}


function actualizarProyecto($json,$base6,$nombreProyecto,$direccionProyecto,$regionProyecto,$comunaProyecto,$inmobiliariaProyecto,$rutInmobiliariaProyecto,$rolSImpuestosProyecto,
	$contructoraProyecto,$arquitectoProyecto,$revisorInternoProyecto,$revisorExternoProyecto,$calculistaProyecto,$constructorProyecto,$bancoProyecto,$etapaProyecto,$latitudProyecto,
	$longitudProyecto,$observacionUbicacionProyecto,$mt2TerrenoProyecto,$mt2ContruidosProyecto,$mt2VentaProyecto,$mt2ComunProyecto,$mt2TerrazasDeptosProyecto,$mt2TerrazasComunProyecto,
	$mt2SubterraneoProyecto,$mt2AreasVerdeProyecto,$numeroPisosProyecto,$ocupacionSueloProyecto,$constructividadProyecto,$cantidad1DormProyecto,$cantidad2DormProyecto,$cantidad3DormProyecto,
	$cantidad1AmbProyecto,$loftProyecto,$localProyecto,$totalDeptosProyecto,$bodegasProyecto,$estacionamientosProyecto,$estacionamientosMinProyecto,$estacionamientosVisitaProyecto,$totalEstacionamientoProyecto,
	$fiscalia,$observacionProyecto,$arquitectura_ingenieria,$valorTerrenoProyecto,$proyecto_codigo)
{
	$base6->SetFetchMode(ADODB_FETCH_ASSOC);
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$sql="
	UPDATE proyecto SET
			proyecto_nombre = '$nombreProyecto',
			proyecto_direccionobra = '$direccionProyecto',
			proyecto_region=$regionProyecto,
			proyecto_comunaobra=$comunaProyecto,
			proyecto_inmobiliaria='$inmobiliariaProyecto',
			proyecto_rutinmobiliaria='$rutInmobiliariaProyecto',
			proyecto_rolservicioii='$rolSImpuestosProyecto',
			proyecto_constructora='$contructoraProyecto',
			proyecto_arquitecto='$arquitectoProyecto',
			proyecto_revisorinterno='$revisorInternoProyecto',
			proyecto_revisorexterno='$revisorExternoProyecto',
			proyecto_calculista='$calculistaProyecto',
			proyecto_constructor='$constructorProyecto',
			proyecto_banco=$bancoProyecto,
			proyecto_etapa=$etapaProyecto,
			proyecto_mapalatitud=$latitudProyecto,
			proyecto_mapalongitud=$longitudProyecto,
			proyecto_observacionubicaion='$observacionUbicacionProyecto',
			proyecto_superficie_terreno=$mt2TerrenoProyecto,
			proyecto_superficie_bajo_losa=$mt2ContruidosProyecto,
			proyecto_superficie_venta=$mt2VentaProyecto,
			proyecto_superficie_espaciocomun=$mt2ComunProyecto,
			proyecto_superficie_terraza=$mt2TerrazasDeptosProyecto,
			proyecto_superficie_terrazacomun=$mt2TerrazasComunProyecto,
			proyecto_superficie_subterraneo=$mt2SubterraneoProyecto,
			proyecto_superficie_areasverdes=$mt2AreasVerdeProyecto,
			proyecto_pisos=$numeroPisosProyecto,
			proyecto_ocupacionsuelo=$ocupacionSueloProyecto,
			proyecto_constructividad=$constructividadProyecto,
			proyecto_cantidad1dormitirio=$cantidad1DormProyecto,
			proyecto_cantidad2dormitirio=$cantidad2DormProyecto,
			proyecto_cantidad3dormitirio=$cantidad3DormProyecto,
			proyecto_cantidaddormitirio1ambiente=$cantidad1AmbProyecto,
			proyecto_cantidadloft=$loftProyecto,
			proyecto_cantidadlocal=$localProyecto,
			proyecto_totaldepartamentos=$totalDeptosProyecto,
			proyecto_cantidadbodegas=$bodegasProyecto,
			proyecto_cantidadestacionamiento=$estacionamientosProyecto,
			proyecto_cantidadestacionamiento_minusvalido=$estacionamientosMinProyecto,
			proyecto_cantidadestacionamiento_visita=$estacionamientosVisitaProyecto,
			proyecto_totalestacionamiento=$totalEstacionamientoProyecto,
			proyecto_fiscalia='$fiscalia',
			proyecto_observaciones='$observacionProyecto',
			proyecto_arquitectura_ingenieria='$arquitectura_ingenieria',
			proyecto_valorcompraterreno=$valorTerrenoProyecto,
			proyecto_fechaactualizacion =NOW(),
			proyecto_usuario_ultimaactualizacion = '$nombreUsuario'
	 WHERE proyecto_codigo = $proyecto_codigo		
	";
	$base6->Execute($sql);
	$resultado=$base6->Affected_Rows();
	if($resultado>0)
	{
		$respuesta=1;
	}
	
	echo $json->encode($respuesta);
}

if($id_funcion=='actualizarProyecto')
{
				
	actualizarProyecto($json,$base6,$nombreProyecto,$direccionProyecto,$regionProyecto,$comunaProyecto,$inmobiliariaProyecto,$rutInmobiliariaProyecto,$rolSImpuestosProyecto,
	$contructoraProyecto,$arquitectoProyecto,$revisorInternoProyecto,$revisorExternoProyecto,$calculistaProyecto,$constructorProyecto,$bancoProyecto,$etapaProyecto,$latitudProyecto,
	$longitudProyecto,$observacionUbicacionProyecto,$mt2TerrenoProyecto,$mt2ContruidosProyecto,$mt2VentaProyecto,$mt2ComunProyecto,$mt2TerrazasDeptosProyecto,$mt2TerrazasComunProyecto,
	$mt2SubterraneoProyecto,$mt2AreasVerdeProyecto,$numeroPisosProyecto,$ocupacionSueloProyecto,$constructividadProyecto,$cantidad1DormProyecto,$cantidad2DormProyecto,$cantidad3DormProyecto,
	$cantidad1AmbProyecto,$loftProyecto,$localProyecto,$totalDeptosProyecto,$bodegasProyecto,$estacionamientosProyecto,$estacionamientosMinProyecto,$estacionamientosVisitaProyecto,$totalEstacionamientoProyecto,
	$fiscalia,$observacionProyecto,$arquitectura_ingenieria,$valorTerrenoProyecto,$proyecto_codigo);		
		
	
}



?>