<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$usuario_codigo=$_POST['usuario_codigo'];
$usuario_nombre = $_POST["usuario_nombre"];
$usuario_email = $_POST["usuario_email"];
$usuario_codigo2 = $_POST["usuario_codigo2"];
$perfil_codigo = $_POST["perfil_codigo"];
$contrasena = md5(1234);
$contraseReset=$_POST["contraseReset"];
if ($contraseReset == 1) { $contrasena = md5(1234); $cambioPass = 1; }
//else { $cambioPass = 0; }
//print_r($_POST);
//creacion objeto active record
//$base->debug=true;
class Usuarios extends ADOdb_Active_Record{}
$UsuariosR = new Usuarios('usuario');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$UsuariosR->usuario_codigo=$usuario_codigo2;	
	$UsuariosR->usuario_nombre=$usuario_nombre;
	$UsuariosR->usuario_email=$usuario_email;
	$UsuariosR->perfil_codigo=$perfil_codigo;
	$UsuariosR->usuario_clave=$contrasena;
	$UsuariosR->usuario_passw=1;
 	$UsuariosR->save();
     header("Location: ?go=usuarios");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$UsuariosR->Load("usuario_codigo='$usuario_codigo'");
	$UsuariosR->usuario_nombre=$usuario_nombre;
	$UsuariosR->usuario_email=$usuario_email;
	$UsuariosR->perfil_codigo=$perfil_codigo;
	$UsuariosR->usuario_clave=$contrasena;
    $UsuariosR->usuario_passw=$cambioPass;
 	$UsuariosR->save();
	 header("Location: ?go=usuarios");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$UsuariosR->Load("usuario_codigo='$usuario_codigo'");
	$UsuariosR->delete();
     header("Location: ?go=usuarios");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<input type="submit" value="Guardar" class="boton" />
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$UsuariosR->Load("usuario_codigo='$id_get'");
	$boton='<input type="submit" value="Modificar" class="boton" />
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $UsuariosR->Load("usuario_codigo='$id_get'");
    $boton='<input type="submit" value="Eliminar" class="boton" />
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}

$sql = "SELECT perfil_nombre, perfil_codigo FROM perfil ORDER BY perfil_codigo";
		$menu_acceso = $base->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT perfil_nombre FROM perfil WHERE perfil_codigo = ".$UsuariosR->perfil_codigo;		
		$nombre=$base->GetOne($sql);		}		
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='<center>
             <div STYLE="width:400px">
             <fieldset>
             <legend>'.$titulo.'Usuario</legend>
             <form id="validacion" name="form1" method="post" action="?go=operacionUsuario" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" ></td>
             </tr>
	         <tr>
	            <td widtd="30%" align="left"></td>
	            <td widtd="70%" align="left">
				<input name="usuario_codigo" type="hidden"  value="'.$UsuariosR->usuario_codigo.'" />
			    </td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left">Nombres*</td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="usuario_nombre" type="text"  value="'.$UsuariosR->usuario_nombre.'" class="required"/></div></td>
	         </tr>
		     <tr>
	            <td widtd="50%" align="left">Email*</td>
	            <td widtd="50%" align="left">
				<div class="field-label"><input name="usuario_email" type="text"  value="'.$UsuariosR->usuario_email.'" class="validate-email"/></div></td>
	         </tr>
		     <tr>
	            <td widtd="50%" align="left">Usuario*</td>
	            <td widtd="50%" align="left">
				<div class="field-label"><input name="usuario_codigo2" type="text" '.$disabled.'  value="'.$UsuariosR->usuario_codigo.'" class="required"/></div></td>
	         </tr>';
		  if ($opcion=="modificar"){
$contenido.='<tr>
	            <td widtd="50%" align="left">Reset Contrasena</td>
	            <td widtd="50%" align="left"><input type="checkbox" name="contrase_reset" onchange="cambia_password();" />
				<input name="contraseReset" type="hidden"  value="" /></td>
	         </tr>';	  
		  }
$contenido.='<tr>
   	            <td widtd="50%" align="left">Nivel*</td>
	            <td widtd="50%" align="left">'.$menu_acceso->GetMenu('perfil_codigo',$nombre,true,'','','class="validate-selection"').'</td>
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
