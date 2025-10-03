<?PHP

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//creacion objeto active record
//$base->debug=true;
class Menus2 extends ADOdb_Active_Record{}
$Menu2R = new Menus2('GESPRO.menu2');

///////////////////////////////////// Opciones ////////////////////////////////////

$sql = "SELECT menu1_etiqueta, menu1_codigo FROM menu1 ORDER BY menu1_etiqueta";
		$menu_menu1 = $base6->Execute($sql);	
		
$sql = "SELECT menu2_etiqueta, menu2_codigo FROM menu2 WHERE menu2_codigo=-1 ORDER BY menu2_etiqueta";
		$menu_menu2 = $base6->Execute($sql);			
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido.='

             <div class="well">
             <h2>Permisos</h2>
			 <hr>
             <center>
	         <table align="center" class="table table-bordered table-striped" >
	      
				<input name="menu2_codigo" type="hidden"  value="'.$Menu2R->menu2_codigo.'" />
			
			 <tr>
   	            <td widtd="50%" align="left"><b>Menu Nivel 1</b> </td>
	            <td widtd="50%" style="text-align:center">'.$menu_menu1->GetMenu('menu1_codigo',$nombreMenu,true,'','','OnChange="cargar_menus2(this.options[this.selectedIndex].value)"').'</td>
	         </tr>
	          <tr>
   	            <td widtd="50%" align="left"><b>Menu Nivel 2</b> </td>
	            <td widtd="50%" style="text-align:center">'.$menu_menu2->GetMenu('idmenu2',$nombreMenu2,true,'','','OnChange="refrescarPerfilesPermisos(this.options[this.selectedIndex].value)"').'</td>
	         </tr>
	         </table>
			 <div id="divPerfilesPagos"></div>
	       
	         </div>';
  
?>
