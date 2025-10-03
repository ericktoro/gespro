<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_REQUEST["operacion"];
$opcion=$_REQUEST["opcion"];
$id_get=$_REQUEST["id_get"];

//recuperacion de variables
$hitoproy_codigo = $_POST['id_get'];
$hitoproy_nombre = $_POST["hitoproy_nombre"];
$hitoproy_orden = $_POST["hitoproy_orden"];
$hitoproy_precede = $_POST["hitoproy_precede"];
$moduloproy_codigo = $_REQUEST["moduloproy_codigo"];
$hitoproy_relevante =($_POST["hitoproy_relevante"])?$_POST["hitoproy_relevante"]:0;
$hitoproy_gesdoc = ($_POST["hitoproy_gesdoc"])?$_POST["hitoproy_gesdoc"]:0;
$hitoproy_plazo = $_POST["hitoproy_plazo"];
$perfil_codigo = $_POST["perfil_codigo"];

//creacion objeto active record
//$base6->debug=true;
class Hitos extends ADOdb_Active_Record{}
$HitoR = new Hitos('GESPRO.hitoproy');


///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$HitoR->hitoproy_nombre=$hitoproy_nombre;	
	$HitoR->hitoproy_orden=$hitoproy_orden;	
	$HitoR->moduloproy_codigo=$moduloproy_codigo;
	$HitoR->hitoproy_precede=$hitoproy_precede;	
	$HitoR->hitoproy_relevante=$hitoproy_relevante;	
	$HitoR->hitoproy_gesdoc=$hitoproy_gesdoc;
	$HitoR->hitoproy_plazo=$hitoproy_plazo;	
	$HitoR->perfil_codigo=$perfil_codigo;	
	
 	$HitoR->save();
    $script_body='onload="parent.win.close();"';
}
//modificacion Usuario
if($operacion=="Modificar"){
	$HitoR->Load("hitoproy_codigo='$id_get'");
	$HitoR->hitoproy_nombre=$hitoproy_nombre;
	$HitoR->hitoproy_orden=$hitoproy_orden;
	$HitoR->modulo_codigo=$modulo_codigo;
	$HitoR->hitoproy_precede=$hitoproy_precede;
	$HitoR->hitoproy_relevante=$hitoproy_relevante;	
	$HitoR->hitoproy_gesdoc=$hitoproy_gesdoc;
	$HitoR->hitoproy_plazo=$hitoproy_plazo;	
	$HitoR->perfil_codigo=$perfil_codigo;	
 	$HitoR->save();
    $script_body='onload="parent.win.close();"';
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$HitoR->Load("hitoproy_codigo='$id_get'");
	$HitoR->delete();
	$HitoVR->Load("hitoproy_codigo='$id_get'");
	$HitoVR->delete();
    $script_body='onload="parent.win.close();"';
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<input type="submit" value="Guardar" class="boton" />
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$HitoR->Load("hitoproy_codigo='$id_get'");
	$boton='<input type="submit" value="Modificar" class="boton" />
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $HitoR->Load("hitoproy_codigo='$id_get'");
    $boton='<input type="submit" value="Eliminar" class="boton" />
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}


		
			
if ($opcion=="nuevo"){		
$sql = "SELECT moduloproy_nombre FROM moduloproy WHERE moduloproy_codigo = ".$moduloproy_codigo;		
		$modulo_nombre=$base6->GetOne($sql);		
$sql_hitos_dependiente = "SELECT hitoproy_nombre, hito_codigo FROM hitoproy";
}	
else 
{
$sql_hitos_dependiente = "SELECT hitoproy_nombre, hito_codigo FROM hitoproy WHERE hito_codigo != ".$HitoR->hito_codigo;
}

$menu_hitos_dependiente=$base6->Execute($sql_hitos_dependiente);	
$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil=$base6->Execute($sql);
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:400px">
             <fieldset>
             <legend>'.$titulo.'Hito</legend>
             <form id="validacion" name="form1" method="post" action="?go=operacionPrecedeHitosProy" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="id_get" type="hidden"  value="'.$HitoR->hitoproy_codigo.'" />
				<input name="moduloproy_codigo" type="hidden"  value="'.$moduloproy_codigo.'" />
			    </td>
	         <tr>
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="hitoproy_nombre" type="text"  value="'.$HitoR->hitoproy_nombre.'" class="required"/></div></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Orden *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="hitoproy_orden" type="text"  value="'.$HitoR->hitoproy_orden.'" class="required validate-number"/></div></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Precede *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label">'.$menu_hitos_dependiente->GetMenu2('hitoproy_precede',$HitoR->hitoproy_precede,true,'','','class="validate-selection"').'</div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Plazo *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="hitoproy_plazo" type="text"  value="'.$HitoR->hitoproy_plazo.'" class="required validate-number"/></div></td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Hito Relevante *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input type="checkbox" name="hitoproy_relevante" id="hitoproy_relevante"'.(($HitoR->hitoproy_relevante==1)?'checked="checked"':'').' value="1" /></div></td>
	         </tr> 
   	         <tr>
	            <td widtd="50%" align="left">Hito Gesdoc *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input type="checkbox" name="hitoproy_gesdoc" id="hitoproy_gesdoc"'.(($HitoR->hitoproy_gesdoc==1)?'checked="checked"':'').' value="1" /></div></td>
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