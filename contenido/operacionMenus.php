<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$menu1_codigo=$_POST['menu1_codigo'];
$menu1_descripcion = $_POST["menu1_descripcion"];

//creacion objeto active record
//$base2->debug=true;
class Menus1 extends ADOdb_Active_Record{}
$Menu1R = new Menus1('GESPRO.menu1');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$Menu1R->menu1_etiqueta=$menu1_descripcion;	
	$Menu1R->menu1_oculto='N';	
 	$Menu1R->save();
     header("Location: ?go=menus");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$Menu1R->Load("menu1_codigo='$menu1_codigo'");
	$Menu1R->menu1_etiqueta=$menu1_descripcion;
 	$Menu1R->save();
	 header("Location: ?go=menus");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$Menu1R->Load("menu1_codigo='$menu1_codigo'");
	$Menu1R->delete();
     header("Location: ?go=menus");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='      <input name="operacion" type="hidden" class="boton" value="Guardar" />
		         <button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Guardar</button>
		         ';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$Menu1R->Load("menu1_codigo='$id_get'");
	$boton='
	<button name="nuevo" class="btn btn-primary" /><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $Menu1R->Load("menu1_codigo='$id_get'");
    $boton='<button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='
             <div class="well">
             
             <h3>'.$titulo.'Menu</h3>
             <hr>  
             <center>
             <form id="validacion" name="form1" method="post" action="?go=operacionMenus" >
	         <table  style="width:550px;" class="table table-bordered table-striped">
 
				<input name="menu1_codigo" type="hidden"  value="'.$Menu1R->menu1_codigo.'" />
			 
	         <tr>
	            <td widtd="50%" align="left"><b>Nombre *</b></td>
	            <td widtd="50%" >
			    <div class="field-label"><input name="menu1_descripcion" type="text"  value="'.$Menu1R->menu1_etiqueta.'"/></div></td>
	         </tr>
	         <tr>
	            <td colspan="2"  style="text-align:center"><b>Los Campos con (*) son Obligatorios</b></td>
	         </tr>
	         <tr>
	            <td colspan="2"  style="text-align:center">
				'.$boton.'
	           
	            <button name="nuevo" class="btn btn-primary" onclick="javascript:history.go(-1);" /><i class="icon-remove icon-white"></i>&nbsp;Cancelar</button>
	            </td>
	         </tr>
	         </table>
	         </form>
	         </fieldset>
	         </div>';
  
?>
