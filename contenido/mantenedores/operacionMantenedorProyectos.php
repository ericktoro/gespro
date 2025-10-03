<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$proyecto_codigo=$_POST['proyecto_codigo'];
$terreno_codigo = $_POST["terreno_codigo"];
$proyecto_nombre=$_POST['proyecto_nombre'];
$proyecto_nombrecorto=$_POST['proyecto_nombrecorto'];
$proyecto_basesoftland=$_POST['proyecto_basesoftland'];
$proyecto_sigla=$_POST['proyecto_sigla'];
$proyecto_codigocopre=$_POST['proyecto_codigocopre'];
$proyecto_codigoventa=$_POST['proyecto_codigoventa'];
$proyecto_tipo=$_POST['proyecto_tipo'];
$empresa_codigo=$_POST['empresa_codigo'];
$proyecto_profesional=$_POST['proyecto_profesional'];
$proyecto_supervisor=$_POST['proyecto_supervisor'];
$proyecto_bodeguero=$_POST['proyecto_bodeguero'];
$proyecto_administrativo=$_POST['proyecto_administrativo'];
$proyecto_eco=$_POST['proyecto_eco'];
$proyecto_digitador=$_POST['proyecto_digitador'];
$proyecto_direccionobra=$_POST['proyecto_direccionobra'];
$proyecto_comunaobra=$_POST['proyecto_comunaobra'];
$proyecto_firmalibro=$_POST['proyecto_firmalibro'];
$proyecto_firmalibro=$_POST['proyecto_firmalibro'];
$tramo_id=$_POST['tramo_id'];
$proyecto_horario=$_POST['proyecto_horario'];
$centrocosto_proyecto=$_POST['centrocosto_proyecto'];
$proyecto_inicioobra=$_POST['proyecto_inicioobra'];
$proyecto_terminoobra=$_POST['proyecto_terminoobra'];
$proyecto_estado=$_POST['proyecto_estado'];
$proyecto_firmaanticipo=$_POST['proyecto_firmaanticipo'];
$proyecto_inmobiliaria=$_POST['proyecto_inmobiliaria'];
$proyecto_arquitecto=$_POST['proyecto_arquitecto'];
$proyecto_abogado=$_POST['proyecto_abogado'];
$proyecto_jefearquitecto=$_POST['proyecto_jefearquitecto'];
$proyecto_jefeestudio=$_POST['proyecto_jefeestudio'];
$proyecto_mapa=$_POST['proyecto_mapa'];
$proyecto_superficie_terreno=$_POST['proyecto_superficie_terreno'];
$proyecto_departamentos=$_POST['proyecto_departamentos'];
$proyecto_pisos=$_POST['proyecto_pisos'];
$proyecto_estacionamientos=$_POST['proyecto_estacionamientos'];
$proyecto_superficie_permiso_edificacion=$_POST['proyecto_superficie_permiso_edificacion'];
$proyecto_superficie_bajo_losa=$_POST['proyecto_superficie_bajo_losa'];
$proyecto_superficie_venta=$_POST['proyecto_superficie_venta'];
$proyecto_constructora=$_POST['proyecto_constructora'];
$proyecto_mapalatitud=$_POST['proyecto_mapalatitud'];
$proyecto_mapalongitud=$_POST['proyecto_mapalongitud'];
$proyecto_gerente=$_POST['proyecto_gerente'];
$proyecto_coordinador=$_POST['proyecto_coordinador'];
$proyecto_fiscalia=$_POST['proyecto_fiscalia'];
$proyecto_arquitectura_ingenieria=$_POST['proyecto_arquitectura_ingenieria'];
$proyecto_administracion_finanzas=$_POST['proyecto_administracion_finanzas'];
$proyecto_valorcompraterreno=$_POST['proyecto_valorcompraterreno'];

//creacion objeto active record
//$base6->debug=true;
//$base11->debug=true;
class Proyecto extends ADOdb_Active_Record{}
$ProyectoR = new Proyecto('GESPRO.proyecto'); 
$ProyectoR->debug=true;
///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$sql = "SELECT MAX(proyecto_codigo) FROM proyecto";
	$maxim=$base6->GetOne($sql)+1;
	$ProyectoR->proyecto_codigo=$maxim;
	$ProyectoR->terreno_codigo = '1';// $terreno_codigo;
	$ProyectoR->proyecto_nombre=$proyecto_nombre;
	$ProyectoR->proyecto_nombrecorto=$proyecto_nombrecorto;
	$ProyectoR->proyecto_basesoftland=$proyecto_basesoftland;
	$ProyectoR->proyecto_sigla=$proyecto_sigla;
	$ProyectoR->proyecto_codigocopre=$proyecto_codigocopre;
	$ProyectoR->proyecto_codigoventa=$proyecto_codigoventa;
	$ProyectoR->proyecto_tipo='P' ; //$proyecto_tipo;
	$ProyectoR->empresa_codigo=$empresa_codigo;
	$ProyectoR->proyecto_profesional=$proyecto_profesional;
	$ProyectoR->proyecto_supervisor=$proyecto_supervisor;
	$ProyectoR->proyecto_bodeguero=$proyecto_bodeguero;
	$ProyectoR->proyecto_administrativo=$proyecto_administrativo;
	$ProyectoR->proyecto_eco=$proyecto_eco;
	$ProyectoR->proyecto_digitador=$proyecto_digitador;
	$ProyectoR->proyecto_direccionobra=$proyecto_direccionobra;
	$ProyectoR->proyecto_comunaobra=$proyecto_comunaobra;
	$ProyectoR->proyecto_firmalibro=$proyecto_firmalibro;
	$ProyectoR->proyecto_firmalibro=$proyecto_firmalibro;
	$ProyectoR->tramo_id=$tramo_id;
	$ProyectoR->proyecto_horario=$proyecto_horario;
	$ProyectoR->centrocosto_proyecto=$centrocosto_proyecto;
	$ProyectoR->proyecto_inicioobra=$proyecto_inicioobra;
	$ProyectoR->proyecto_terminoobra=$proyecto_terminoobra;
	$ProyectoR->proyecto_estado=1;//$proyecto_estado;
	$ProyectoR->proyecto_firmaanticipo=$proyecto_firmaanticipo;
	$ProyectoR->proyecto_inmobiliaria=$proyecto_inmobiliaria;
	$ProyectoR->proyecto_arquitecto=$proyecto_arquitecto;
	$ProyectoR->proyecto_abogado=$proyecto_abogado;
	$ProyectoR->proyecto_jefearquitecto=$proyecto_jefearquitecto;
	$ProyectoR->proyecto_jefeestudio=$proyecto_jefeestudio;
	$ProyectoR->proyecto_mapa=$proyecto_mapa;
	$ProyectoR->proyecto_superficie_terreno=$proyecto_superficie_terreno;
	$ProyectoR->proyecto_departamentos=$proyecto_departamentos;
	$ProyectoR->proyecto_pisos=$proyecto_pisos;
	$ProyectoR->proyecto_estacionamientos=$proyecto_estacionamientos;
	$ProyectoR->proyecto_superficie_permiso_edificacion=$proyecto_superficie_permiso_edificacion;
	$ProyectoR->proyecto_superficie_bajo_losa=$proyecto_superficie_bajo_losa;
	$ProyectoR->proyecto_superficie_venta=$proyecto_superficie_venta;
	$ProyectoR->proyecto_constructora=$proyecto_constructora;	
	$ProyectoR->proyecto_mapalatitud=$proyecto_mapalatitud;	
	$ProyectoR->proyecto_mapalongitud=$proyecto_mapalongitud;
	$ProyectoR->proyecto_gerente=$proyecto_gerente;
	$ProyectoR->proyecto_coordinador=$proyecto_coordinador;
	$ProyectoR->proyecto_fiscalia=$proyecto_fiscalia;
	$ProyectoR->proyecto_arquitectura_ingenieria=$proyecto_arquitectura_ingenieria;
	$ProyectoR->proyecto_administracion_finanzas=$proyecto_administracion_finanzas;
	$ProyectoR->proyecto_valorcompraterreno=$proyecto_valorcompraterreno;
 	$ProyectoR->save();
	
	$sql="call generaProyecto($maxim)";
	$base11->Execute($sql);
	
	
     header("Location: ?go=proyectos");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$ProyectoR->Load("proyecto_codigo='$id_get'");	
	$ProyectoR->proyecto_nombre=$proyecto_nombre;
	//$ProyectoR->proyecto_orden=$proyecto_orden;	
	$ProyectoR->proyecto_mapalatitud=$proyecto_mapalatitud;	
	$ProyectoR->proyecto_mapalongitud=$proyecto_mapalongitud;
	$ProyectoR->proyecto_fiscalia=$proyecto_fiscalia;
	$ProyectoR->proyecto_arquitectura_ingenieria=$proyecto_arquitectura_ingenieria;
	$ProyectoR->proyecto_administracion_finanzas=$proyecto_administracion_finanzas;
	$ProyectoR->proyecto_superficie_terreno=$proyecto_superficie_terreno;
	$ProyectoR->proyecto_departamentos=$proyecto_departamentos;
	$ProyectoR->proyecto_pisos=$proyecto_pisos;
	$ProyectoR->proyecto_estacionamientos=$proyecto_estacionamientos;
	$ProyectoR->proyecto_superficie_permiso_edificacion=$proyecto_superficie_permiso_edificacion;
	$ProyectoR->proyecto_superficie_venta=$proyecto_superficie_venta;
	$ProyectoR->proyecto_superficie_bajo_losa=$proyecto_superficie_bajo_losa;
	$ProyectoR->proyecto_comunaobra=$proyecto_comunaobra;
	$ProyectoR->proyecto_valorcompraterreno=$proyecto_valorcompraterreno;
 	$ProyectoR->save();
	 header("Location: ?go=proyectos");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$ProyectoR->Load("proyecto_codigo='$id_get'");
	$ProyectoR->delete();
     header("Location: ?go=proyectos");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<input type="submit" value="Guardar" class="boton" />
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$ProyectoR->Load("proyecto_codigo='$id_get'");
	$boton='<input type="submit" value="Modificar" class="boton" />
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
				 
    $boton2='<form id="form3" action="?go=mantencionHitosProyectos" method=post >
				<input type="submit" name="eliminar" value="Modificar Hitos" class="boton">
    			<input type="hidden" name="id_get" value="'.$id_get.'">
    		</form>';		 
				 
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";

}
if ($opcion=="eliminar"){
    $ProyectoR->Load("proyecto_codigo='$id_get'");
    $boton='<input type="submit" value="Eliminar" class="boton" />
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}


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


$sql=" SELECT
		  CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre,
		  remuneracion.personal.personal_usuariosistema
		FROM
		  remuneracion.altabaja
		  INNER JOIN remuneracion.personal ON (remuneracion.altabaja.personal_codigo = remuneracion.personal.personal_codigo)
		WHERE
		  remuneracion.personal.personal_usuariosistema <> '0' AND
		  remuneracion.personal.personal_usuariosistema <> '' AND
		  (remuneracion.altabaja.cargos_codigo = 194 OR remuneracion.altabaja.cargos_codigo = 174) AND
  		  remuneracion.altabaja.personal_egreso >= '".date('Y-m-d')."'
		GROUP BY
		  remuneracion.personal.personal_usuariosistema
		ORDER BY
		  remuneracion.personal.personal_apaterno,
		  remuneracion.personal.personal_amaterno,
		  remuneracion.personal.personal_nombre";

$menuAdministracionFinanzas=$base6->Execute($sql);

$sql="  SELECT `lambda`.`comuna`.ComNom, `lambda`.`comuna`.ComCod FROM `lambda`.`comuna` ORDER BY `lambda`.`comuna`.ComNom";
$menuComuna=$base6->Execute($sql);



$sql="  SELECT CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre, remuneracion.personal.personal_usuariosistema
		FROM remuneracion.personal WHERE remuneracion.personal.personal_usuariosistema = '".$ProyectoR->proyecto_fiscalia."'";
$nombre_fiscalia=$base6->GetOne($sql);
$sql="  SELECT CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre, remuneracion.personal.personal_usuariosistema
		FROM remuneracion.personal WHERE remuneracion.personal.personal_usuariosistema = '".$ProyectoR->proyecto_arquitectura_ingenieria."'";
$nombre_arquitectura_ingenieria=$base6->GetOne($sql);
$sql="  SELECT CONCAT(TRIM(remuneracion.personal.personal_apaterno), ' ', TRIM(remuneracion.personal.personal_nombre)) AS nombre, remuneracion.personal.personal_usuariosistema
		FROM remuneracion.personal WHERE remuneracion.personal.personal_usuariosistema = '".$ProyectoR->proyecto_administracion_finanzas."'";
$nombre_administracion_finanzas=$base6->GetOne($sql);

$sql="  SELECT `lambda`.`comuna`.ComNom FROM `lambda`.`comuna`	WHERE `lambda`.`comuna`.ComCod = ".$ProyectoR->proyecto_comunaobra;
$nombre_Comuna=$base6->GetOne($sql);


/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////
$contenido.='<center>
             <div STYLE="width:1000px">
             <fieldset>
             <legend>'.$titulo.'Proyecto</legend>
             <form id="validacion" name="form1" method="post" action="?go=operacionMantenedorProyectos" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr> <input type="hidden" name="id_get" value="'.$id_get.'">
	         <tr>
	            <td widtd="50%" align="left">Nombre *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_nombre" type="text"  value="'.$ProyectoR->proyecto_nombre.'" class="required"/></div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Direccion </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_direccionobra" type="text"  value="'.$ProyectoR->proyecto_direccionobra.'" /></div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Comuna </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><div class="field-label">'.$menuComuna->GetMenu('proyecto_comunaobra',$nombre_Comuna,false,'','','').'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Terreno </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_superficie_terreno" type="text"  value="'.$ProyectoR->proyecto_superficie_terreno.'" /></div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">N� Departamentos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_departamentos" type="text"  value="'.$ProyectoR->proyecto_departamentos.'" /></div></td>
   				<td>&nbsp;</td>
	            <td widtd="50%" align="left">N� Pisos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_pisos" type="text"  value="'.$ProyectoR->proyecto_pisos.'" /></div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">N� Estacionamientos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_estacionamientos" type="text"  value="'.$ProyectoR->proyecto_estacionamientos.'" /></div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Permiso Edificacion </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_superficie_permiso_edificacion" type="text"  value="'.$ProyectoR->proyecto_superficie_permiso_edificacion.'" /></div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Superficie Bajo Losa </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_superficie_bajo_losa" type="text"  value="'.$ProyectoR->proyecto_superficie_bajo_losa.'" /></div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Venta </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_superficie_venta" type="text"  value="'.$ProyectoR->proyecto_superficie_venta.'" /></div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
			  <tr>
	            <td widtd="50%" align="left">Longitud (Mapa) </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_mapalongitud" type="text"  value="'.$ProyectoR->proyecto_mapalongitud.'" /></div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Latitud (Mapa) </td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="proyecto_mapalatitud" type="text"  value="'.$ProyectoR->proyecto_mapalatitud.'" /></div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>

			 <tr>
	            <td widtd="50%" align="left">Valor Compra Terreno </td>
	            <td widtd="50%" align="left"> <input name="proyecto_valorcompraterreno" type="text"  value="'.$ProyectoR->proyecto_valorcompraterreno.'" /> </td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Fiscalia </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$menuFiscalia->GetMenu('proyecto_fiscalia',$nombre_fiscalia,true,'','','').'</div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Arquitectura e Ingenieria</td>
	            <td widtd="50%" align="left">
			   <div class="field-label">'.$menuArquitecturaIngenieria->GetMenu('proyecto_arquitectura_ingenieria',$nombre_arquitectura_ingenieria,true,'','','').'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Administracion y Finanzas</td>
	            <td widtd="50%" >
				<div class="field-label">'.$menuAdministracionFinanzas->GetMenu('proyecto_administracion_finanzas',$nombre_administracion_finanzas,true,'','','').'</div></td>
	            <td widtd="50%" >&nbsp;</td>
				<td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="6"  align="center">Los Campos con (*) son Obligatorios</td>
	         </tr>
	         <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="6"  align="center">
				'.$boton.'
	            <input type="button" name="Submit2" class="boton" value="Cancelar" onclick="javascript:history.go(-1);" />
  	            </form>
				'.$boton2.'
	            </td>
	         </tr>
	         <tr>
	            <td colspan="6">&nbsp;</td>
	         </tr>
			 '.$contenidoModulos.'
	         </table>

	         </fieldset>
	         </div>';
  
?>
