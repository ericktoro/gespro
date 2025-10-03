<?PHP
//$base6->debug= true;

$sql="SELECT modulo_codigo,modulo_nombre FROM modulo ORDER BY modulo_orden";
$modulos= $base6->GetArray($sql);

$contenido.='<center>
             <div class="well">
            
             <h2>Plantilla de Proyectos</h2>
			 <hr>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped" >
               
               <tr>
			   	  <td><b>Modulos</b></td>
				  <td style="text-align:center"><b>Hitos</b></td>
               </tr>
			  ';
   
foreach($modulos AS $modulo)
{

	$contenido.=' <tr height="25">
                   	<td width="15%"><b>'.$modulo['modulo_nombre'] .' </b></td>
				   	<td  colspan="2">&nbsp;</td>
				  </tr>
				   ';
				   
		$sql="  SELECT hito_codigo,hito_nombre,hito_precede FROM hito WHERE modulo_codigo= ".$modulo['modulo_codigo'] ." ORDER BY hito_orden ";
		$hitos= $base6->GetArray($sql);				   
				   foreach($hitos AS $hito)
				   {
							
							
							$sql="SELECT  CONCAT(modulo_nombre,'-',hito_nombre) FROM hito INNER JOIN modulo 
									ON (hito.modulo_codigo = modulo.modulo_codigo)
									WHERE hito_codigo=".$hito['hito_precede'];
							$precede= $base6->GetOne($sql);	
							
							$contenido.=' <tr height="25">
							<td class="total" align="left">&nbsp;</td>
						   <td width="60%">'.$hito['hito_nombre'] .' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;* Precesor:'.$precede.'</td> 
						   
						   </td>
						   <td style="text-align:center">
						   	<button name="nuevo" class="btn btn-primary" onclick="ventana(3,'.$hito['hito_codigo'].')"/><i class="icon-edit icon-white"></i>&nbsp;Editar</button>
						   <!--<a href="#" onclick="ventana(3,'.$hito['hito_codigo'].')" >EDITAR</a>-->
						   
						   
						   </td>
							</tr>
						   ';
						   
	   
				   }
		
}

$contenido .='</table>
             </div>';	

?>