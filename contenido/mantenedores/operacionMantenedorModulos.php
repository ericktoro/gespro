<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$modulo_codigo = $_POST['modulo_codigo'];
$modulo_nombre = $_POST["modulo_nombre"];
$modulo_orden = $_POST["modulo_orden"];

//creacion objeto active record
//$base2->debug=true;
class Modulo extends ADOdb_Active_Record{}
$ModuloR = new Modulo('GESPRO.modulo');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$ModuloR->modulo_nombre=$modulo_nombre;	
	$ModuloR->modulo_orden=$modulo_orden;	
 	$ModuloR->save();
     header("Location: ?go=mantenedorModulos");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$ModuloR->Load("modulo_codigo='$modulo_codigo'");
	$ModuloR->modulo_nombre=$modulo_nombre;
	$ModuloR->modulo_orden=$modulo_orden;
 	$ModuloR->save();
	 header("Location: ?go=mantenedorModulos");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$ModuloR->Load("modulo_codigo='$modulo_codigo'");
	$ModuloR->delete();
     header("Location: ?go=mantenedorModulos");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<input type="submit" value="Guardar" class="boton" />
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$ModuloR->Load("modulo_codigo='$id_get'");
	$boton='<input type="submit" value="Modificar" class="boton" />
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $ModuloR->Load("modulo_codigo='$id_get'");
    $boton='<input type="submit" value="Eliminar" class="boton" />
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:400px">
             <fieldset>
             <legend>'.$titulo.'Modulo</legend>
             <form id="validacion" name="form1" method="post" action="?go=operacionMantenedorModulos" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="modulo_codigo" type="hidden"  value="'.$ModuloR->modulo_codigo.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Descripcion *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="modulo_nombre" type="text"  value="'.$ModuloR->modulo_nombre.'" class="required"/></div></td>
	         </tr>
			 <tr>
	            <td widtd="50%" align="left">Orden *</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="modulo_orden" type="text"  value="'.$ModuloR->modulo_orden.'" class="required validate-number"/></div></td>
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
