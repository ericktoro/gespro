<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

class Proyecto extends ADOdb_Active_Record{}
$ProyectoR = new Proyecto('GESPRO.proyecto'); 

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_REQUEST["id_get"];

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

$ProyectoR->Load("proyecto_codigo='$id_get'");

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
             <div STYLE="width:700px">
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
			    <div class="field-label">'.$ProyectoR->proyecto_nombre.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Direccion </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_direccionobra.'</div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Comuna </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$nombre_Comuna.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Terreno </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_superficie_terreno.'</div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nº Departamentos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_departamentos.'</div></td>
   				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Nº Pisos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_pisos.'</div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nº Estacionamientos </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_estacionamientos.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Permiso Edificacion </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_superficie_permiso_edificacion.'</div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Superficie Bajo Losa </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_superficie_bajo_losa.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Superficie Venta </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_superficie_venta.'</div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
			  <tr>
	            <td widtd="50%" align="left">Longitud (Mapa) </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_mapalongitud.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Latitud (Mapa) </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$ProyectoR->proyecto_mapalatitud.'</div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
 			 <tr>
	            <td widtd="50%" align="left">Valor Compra Terreno </td>
	            <td widtd="50%" align="left">'.$ProyectoR->proyecto_valorcompraterreno.'</td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Fiscalia </td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$nombre_fiscalia.'</div></td>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Arquitectura e Ingenieria</td>
	            <td widtd="50%" align="left">
			   <div class="field-label">'.$nombre_arquitectura_ingenieria.'</div></td>
				<td>&nbsp;</td>
	            <td widtd="50%" align="left">Administracion y Finanzas</td>
	            <td widtd="50%" >
				<div class="field-label">'.$nombre_administracion_finanzas.'</div></td>
	            <td widtd="50%" >&nbsp;</td>
				<td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="6">&nbsp;</td>
	         </tr>
			 '.$contenidoModulos.'
	         </table>

	         </fieldset>
	         </div>';
  
?>
