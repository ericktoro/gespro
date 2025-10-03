<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_REQUEST["operacion"];
$opcion=$_REQUEST["opcion"];
$id_get=$_REQUEST["id_get"];

//recuperacion de variables
$id_get = $_REQUEST['id_get'];
$hito_nombre = $_POST["hito_nombre"];
$hito_orden = $_POST["hito_orden"];
$hito_precede = $_POST["hito_precede"];
$modulo_codigo = $_REQUEST["modulo_codigo"];

//creacion objeto active record
//$base6->debug=true;
class Hitos extends ADOdb_Active_Record{}
$HitoR = new Hitos('GESPRO.hito');
class HitosV extends ADOdb_Active_Record{}
$HitoVR = new HitosV('GESPRO.hitovisacion');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$HitoR->hito_nombre=$hito_nombre;	
	$HitoR->hito_orden=$hito_orden;	
	$HitoR->hito_precede=$hito_precede;	
 	$HitoR->save();
     //header("Location: ?go=mantenedorHitos");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$HitoR->Load("hito_codigo='$id_get'");
	$HitoR->hito_nombre=$hito_nombre;
	$HitoR->hito_orden=$hito_orden;
	$HitoR->hito_precede=$hito_precede;
 	$HitoR->save();
	 //header("Location: ?go=mantenedorHitos");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$HitoR->Load("hito_codigo='$id_get'");
	$HitoR->delete();
	$HitoVR->Load("hito_codigo='$id_get'");
	$HitoVR->delete();
     //header("Location: ?go=mantenedorHitos");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<input type="submit" value="Guardar" class="boton" />
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$HitoR->Load("hito_codigo='$id_get'");
	$boton='<input type="submit" value="Modificar" class="boton" />
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $HitoR->Load("hito_codigo='$id_get'");
    $boton='<input type="submit" value="Eliminar" class="boton" />
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}


		
			
if ($opcion=="nuevo"){		
$sql = "SELECT modulo_nombre FROM modulo WHERE modulo_codigo = ".$modulo_codigo;		
		$modulo_nombre=$base6->GetOne($sql);		
$sql_hitos_dependiente = "SELECT hito_nombre, hito_codigo FROM hito";
}	
else 
{
$sql_hitos_dependiente = "SELECT hito_nombre, hito_codigo FROM hito WHERE hito_codigo != ".$HitoR->hito_codigo;
}

$menu_hitos_dependiente=$base6->Execute($sql_hitos_dependiente);	

/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:400px">
             <fieldset>
             <legend>'.$titulo.'Hito</legend>
             <form id="validacion" name="form1" method="post" action="?go=operacionPrecedeHitos" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="id_get" type="hidden"  value="'.$HitoR->hito_codigo.'" />
				<input name="modulo_codigo" type="hidden"  value="'.$modulo_codigo.'" />
			    </td>
	         <tr>
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="hito_nombre" type="text"  value="'.$HitoR->hito_nombre.'" class="required"/></div></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Orden *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="hito_orden" type="text"  value="'.$HitoR->hito_orden.'" class="required validate-number"/></div></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Precede *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$menu_hitos_dependiente->GetMenu2('hito_precede',$HitoR->hito_precede,true,'','','class="validate-selection"').'</div></td>
	         </tr>
		     <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">Los Campos con (*) son Obligatorios</td>
	         </tr>
	         <tr>
	            <td widtd="50%" >&nbsp;</td>
	            <td widtd="50%" >&nbsp;</td>
	         </tr>
	         <tr>
	            <td colspan="2"  align="center">
				'.$boton.'
	            <input type="button" name="Submit2" class="boton" value="Cancelar" onclick="javascript:history.go(-1);" />
	            </td>
	         </tr>
	         <tr>
	            <td colspan="2">&nbsp;</td>
	         </tr>
	         </table>
	         </form>
	         </fieldset>
	         </div>';
  
?>
