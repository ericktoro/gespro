<?php
//$base->debug= true;
//recuperacion de variables
$operacion=$_POST["operacion"];
$id_get=$_SESSION["datos_user"]["usuario_id"];
$id=$_POST["id"];
$contrasena=$_POST["contrasena_2"];
$contrasena=md5($contrasena);
	$boton='<input type="button" name="operacion2" class="boton" value="Modificar" onclick="valida_cambio_pass()" />
			<input type="hidden" name="operacion" class="boton" value="Modificar" />';
	$titulo="Modificacion de ";
	
//creacion objeto active record
//$base->debug=true;
class Usuarios extends ADOdb_Active_Record{}
$UsuariosR = new Usuarios('usuario');	

//modificacion Usuario
if($operacion=="Modificar"){
   $UsuariosR->Load("usuario_id=$id");
   $UsuariosR->usuario_clave=$contrasena;
   $UsuariosR->usuario_passw=0;
   $UsuariosR->save();
	header("Location: ./salir.php");
}

//////////////////////////////////////////CONTENIDO /////////////////////////////////////////
if ($_SESSION["datos_user"]["cambioPass"] == 1)
$bienvenida="Para Utilizar el Sistema debe cambiar su contrasena";
$contenido.='<br><br><br><br><br><center>
             <div STYLE="width:350px">
             <fieldset>
             <legend>'.$titulo.'Contrasena</legend>
             <form id="form1" name="form1" method="post" action="?go=cambioPassword" >
	         <table widtd="50%" border="0" cellpadding="1" cellspacing="1" align="center">
             <tr>
                <td colspan="2" height="15" align="center" >'.$bienvenida.'</td>
             </tr>
             <tr>
                <td widtd="30%" align="left"></td>
                <td widtd="70%" align="left">
			    <input name="id" type="hidden"  value="'.$id_get.'" />
		        </td>
             </tr>
		     <tr><br><br>
	            <td widtd="50%" align="left">Contrasena*</td>
	            <td widtd="50%" align="left"><input name="contrasena" type="password" /></td>
	         </tr>
		     <tr>
	            <td widtd="50%" align="left">Contrasena*</td>
	            <td widtd="50%" align="left"><input name="contrasena_2" type="password" /></td>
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
