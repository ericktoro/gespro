<?php
$sql="SELECT * FROM menu1 ";
$resultado= $base6->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base6->GetArray($sql);
	 	 
$contenido.='
             <div class="well">
             
             <h2>Listado de Menus</h2>
			 <hr>
			 <table width="97%"><tr><td align="left">
             <form id="form5" action="?go=operacionMenus" method="post" >
             <button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Nuevo</button>
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td></tr>
			 </table>
			 ';		
			 			 
$contenido.='<center>
<table class="table table-bordered table-striped" >
               <thead>
               <tr>
				  <td style="text-align:center"><b>Codigo</b></td>
                  <td><b>Descripcion</b></td>
				  <td style="text-align:center"><b>Sub Menus</b></td>
				  <td></td>
				  <td></td>
               </tr>
			   </thead>
               <tbody>';
   
foreach($results AS $result)
{
$sql="SELECT COUNT(menu1_codigo) AS suma FROM menu2 WHERE menu1_codigo = ".$result['menu1_codigo']." AND menu2_codigo >= '50'";
$suma=$base6->GetOne($sql);
$contenido.=' <tr height="25">
                   <td style="text-align:center">'.$result['menu1_codigo'].' </td>
                   
                   <td  align="left">'.$result['menu1_etiqueta'] .' </td>
                   
				   <td style="text-align:center">'.$suma.' </td>
				   <form id="form3" action="?go=operacionMenus" method=post >
				   
				   <td style="text-align:center">
				   <button name="modificar" value="Modificar" class="btn btn-primary"><i class="icon-repeat icon-white"></i>&nbsp;Modificar</btn>
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['menu1_codigo'].'">
				   </td>
				   
				   </form>
				   <form id="form4" action="?go=operacionMenus" method=post >
                   <td style="text-align:center">
			   	   <button name="eliminar" value="Eliminar" class="btn btn-primary "><i class="icon-remove icon-white"></i>&nbsp;Eliminar</button>
				   <input type="hidden" name="opcion" value="eliminar">
                   <input type="hidden" name="id_get" value="'.$result['menu1_codigo'].'">
				   </td> 
				   </form>
				   </tr>';
}
$contenido .='</tbody>';

$contenido .='<tr height="25"><td colspan="7" style="text-align:center">Numero de registros encontrados:  '. $cuenta_registros . '</td></tr></table>
              </fieldset>
              <center>
             </div>';	

?>