<?php
//$base6->debug= true;
//recuperacion de variables de accion

$operacion=$_REQUEST["operacion"];
$opcion=$_REQUEST["opcion"];
$id_get=$_REQUEST["id_get"];

$sql="SELECT moduloproy_codigo,moduloproy_nombre FROM moduloproy WHERE proyecto_codigo= $id_get ORDER BY moduloproy_orden";
$modulos= $base6->GetArray($sql);


class Proyecto extends ADOdb_Active_Record{}
$ProyectoR = new Proyecto('GESPRO.proyecto'); 
$ProyectoR->Load("proyecto_codigo='$id_get'");

$contenido.='
            
             <div class="well">
             <center>
             <h2>Hitos de Proyecto</h2>
			 <hr>
			 ';		
			 			 
$contenido.='<table  class="table table-bordered table-striped"  >
               
               <tr>
			   	  <td><b>Modulos</b></td>
				  <td colspan="2" style="text-align:center"><b>Hitos</b></td>
               </tr>
			   
               ';
   
foreach($modulos AS $modulo)
{

					$contenido.=' <tr height="25">
                   <td class="total" align="left">'.$modulo['moduloproy_nombre'] .' <a href="#" onclick="ventana(7,\''.$hito['hitoproy_codigo'].'\',\'nuevo\',\''.$modulo['moduloproy_codigo'].'\')" >NUEVO HITO</a> </td>
				   <td class="total" align="left" colspan="3">&nbsp;</td>
					</tr>
				   ';
				   
		$sql="  SELECT hitoproy_codigo,hitoproy_nombre,hitoproy_precede FROM hitoproy WHERE moduloproy_codigo= ".$modulo['moduloproy_codigo'] ." ORDER BY hitoproy_orden ";
		$hitos= $base6->GetArray($sql);				   
				   foreach($hitos AS $hito)
				   {
							
							
							$sql="SELECT  CONCAT(moduloproy_nombre,'-',hitoproy_nombre) FROM hitoproy INNER JOIN moduloproy 
									ON (hitoproy.moduloproy_codigo = moduloproy.moduloproy_codigo)
									WHERE hito_codigo=".$hito['hitoproy_precede'];
							$precede= $base6->GetOne($sql);	
							
							$contenido.=' <tr height="25">
							<td class="total" align="left">&nbsp;</td>
						   <td class="total" align="left">'.$hito['hitoproy_nombre'] .' 
						   <a href="#" onclick="ventana(7,'.$hito['hitoproy_codigo'].',\'modificar\',\''.$modulo['moduloproy_codigo'].'\')" >EDITAR</a>
						   <a href="#" onclick="ventana(7,'.$hito['hitoproy_codigo'].',\'eliminar\',\''.$modulo['moduloproy_codigo'].'\')" >ELIMINAR</a>
						   </td> 
						   <td class="total" align="left">Precesor:'.$precede.'  </td>
						 </tr>';
				   }
		
}
$contenido .='</table>
              </div>';	

?>