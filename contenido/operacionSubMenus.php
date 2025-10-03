<?php

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$menu2_codigo=$_POST['menu2_codigo'];
$menu1_codigo=$_POST['menu1_codigo'];
$menu2_descripcion = $_POST["menu2_descripcion"];
$menu2_pagina=$_POST['menu2_pagina'];

//creacion objeto active record
//$base->debug=true;
class Menus2 extends ADOdb_Active_Record{}
$Menu2R = new Menus2('GESPRO.menu2');

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
	$sql = "SELECT MAX(menu2_codigo) FROM menu2";
	$maxim=$base6->GetOne($sql)+5;
	$Menu2R->menu2_codigo=$maxim;
	$Menu2R->menu1_codigo=$menu1_codigo;
	$Menu2R->menu2_etiqueta=$menu2_descripcion;
	$Menu2R->menu2_descripcion=$menu2_descripcion;
	$Menu2R->menu2_pagina=$menu2_pagina;
	$Menu2R->menu2_tipo=1;
 	$Menu2R->save();
     header("Location: ?go=subMenus");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$Menu2R->Load("menu2_codigo='$menu2_codigo'");
	$Menu2R->menu1_codigo=$menu1_codigo;	
	$Menu2R->menu2_etiqueta=$menu2_descripcion;
	$Menu2R->menu2_descripcion=$menu2_descripcion;
	$Menu2R->menu2_pagina=$menu2_pagina;
	$Menu2R->menu2_tipo=1;	
 	$Menu2R->save();
	 header("Location: ?go=subMenus");
}
//eliminacion Usuario
if($operacion=="Eliminar"){
	$Menu2R->Load("menu2_codigo='$menu2_codigo'");
	$Menu2R->delete();
     header("Location: ?go=subMenus");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton=' <button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Guardar</button>
		         <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
}
if ($opcion=="modificar"){
	$Menu2R->Load("menu2_codigo='$id_get'");
	$boton='<button name="nuevo" class="btn btn-primary" /><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button>
			     <input name="operacion" type="hidden" class="boton" value="Modificar" />';
	$disabled='disabled="disabled"';		
	$titulo="Modificacion de ";
}
if ($opcion=="eliminar"){
    $Menu2R->Load("menu2_codigo='$id_get'");
    $boton='<button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Eliminar</button>
                 <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='disabled="disabled"';			
    $titulo="Eliminar ";
}

$sql = "SELECT menu1_etiqueta, menu1_codigo FROM menu1 ORDER BY menu1_etiqueta";
		$menu_menu1 = $base6->Execute($sql);	
if ($opcion!="nuevo"){		
$sql = "SELECT menu1_etiqueta FROM menu1 WHERE menu1_codigo = ".$Menu2R->menu1_codigo;		
		$nombreMenu=$base6->GetOne($sql);		}		
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='
             <div class="well">
             <h2>'.$titulo.'Sub Menu</h2>
             <hr>
             <center>
             <form id="validacion" name="form1" method="post" action="?go=operacionSubMenus" >
	         <table style="width:550px;" class="table table-bordered table-striped">
	       
				<input name="menu2_codigo" type="hidden"  value="'.$Menu2R->menu2_codigo.'" />
			 
			 <tr>
   	            <td widtd="50%" align="left"><b>Menu Nivel 1 *</b></td>
	            <td widtd="50%" align="left">'.$menu_menu1->GetMenu('menu1_codigo',$nombreMenu,true,'','','class="validate-selection"').'</td>
	         </tr>
	         <tr>
	            <td widtd="50%" align="left"><b>Nombre *</b></td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="menu2_descripcion" type="text"  value="'.$Menu2R->menu2_etiqueta.'" class="required"/></div></td>
	         </tr>
			  <tr>
	            <td widtd="50%" align="left"><b>Link Pagina *</b></td>
	            <td widtd="50%" align="left">
			    <div class="field-label"><input name="menu2_pagina" type="text"  value="'.$Menu2R->menu2_pagina.'" class="required"/></div></td>
	         </tr>

	         <tr>
	            <td colspan="2"  style="text-align:center"><b>Los Campos con (*) son Obligatorios</b></td>
	         </tr>
	         <tr>
	            <td colspan="2" style="text-align:center">
				'.$boton.'
	            
	            <button name="nuevo" class="btn btn-primary" onclick="javascript:history.go(-1);" /><i class="icon-remove icon-white"></i>&nbsp;Cancelar</button>
	            </td>
	         </tr>
	         </table>
	         </form>
	         </div>';
  
?>
