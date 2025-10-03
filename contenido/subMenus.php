<?php

$sql="SELECT menu2.*, menu1.menu1_etiqueta FROM menu2 JOIN menu1 ON menu2.menu1_codigo = menu1.menu1_codigo ";
$resultado= $base6->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base6->GetArray($sql);

$contenido.='
<div class="well">

             
             <h2>Listado de SubMenus</h2>
			 <hr>
			 <table width="97%"><tr><td align="left">
             <form id="form5" action="?go=operacionSubMenus" method="post" >
            <button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr></table>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped" >
               <tr>
				  <td ><b>Codigo</b></td>
                  <td ><b>Descripcion</b></td>
				  <td ><b>Menu</b></td>
				  <td ></td>
				  <td ></td>
               </tr>
			   ';
   
foreach($results AS $result)
{
$contenido.=' <tr class="alt" height="25">
                   <td class="total" align="center">'.$result['menu2_codigo'].' </td>
                   <td class="total" align="left">'.$result['menu2_etiqueta'] .' </td>
				   <td class="total" align="left">'.$result['menu1_etiqueta'] .' </td>
				   <form id="form3" action="?go=operacionSubMenus" method=post >
				   <td style="text-align:center">
				   <button name="modificar" value="Modificar" class="btn btn-primary"><i class="icon-repeat icon-white"></i>&nbsp;Modificar</btn>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['menu2_codigo'].'">
				   </td>
				   </form>
				   <form id="form4" action="?go=operacionSubMenus" method=post >
                   <td style="text-align:center">
			   	   <button name="eliminar" value="Eliminar" class="btn btn-primary "><i class="icon-remove icon-white"></i>&nbsp;Eliminar</button>
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['menu2_codigo'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr><td colspan="5" align="center" height="25">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
</div>';	

?>