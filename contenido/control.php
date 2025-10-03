<?PHP
//$base6->debug= true;
//$base11->debug= true;
//recuperacion de variables de accion
$operacion=$_REQUEST["operacion"];
$opcion=$_REQUEST["opcion"];
$id_get=$_COOKIE['Proyecto'];
//print 'dddd'.$id_get;
$sql="SELECT p.* FROM proyecto p INNER JOIN moduloproy m ON (m.proyecto_codigo = p.proyecto_codigo) GROUP BY p.proyecto_codigo";
$proyectos= $base11->GetArray($sql);

$contenido.='<center>
             <div STYLE="width:95%">
             <fieldset>
             <legend>Control Proyecto</legend>
			 <br>
			 ';		
			 			 
$contenido.='<center><table width="97%" id="theTable" cellpadding="0" cellspacing="0" >
               <thead>
               <tr>
				  <th colspan="10">BSC: EVALUACIÓN FACTIBILIDAD TÉCNICA</th>
               </tr>
			   <tr>
			   	  <th>Proyecto</th>
				  <th>Nombre del indicador</th>
				  <th>Plazo programado<br/>(días)</th>
				  <th>Plazo proyectado<br/> actividad en ejecución (días)</th>
				  <th>Plazo real actividad<br/> terminada</th>
				  <th>Diferencia</th>
				  <th>Indicie de <br/>eficiencia</th>				  
				  <th>Estado</th>
				  <th>Fecha vencimiento<br/> promesa de compraventa</th>
				  <th>Ingresos Sistema</th>
               </tr>
			   </thead>
               <tbody>';

$x=1;   
foreach($proyectos as $proyecto)
{
$sql="CALL controlProyecto(".$proyecto['proyecto_codigo'].")";
$proyectoIndicadores= $base11->GetArray($sql);
$rowspan=sizeof($proyectoIndicadores)+1;
				foreach($proyectoIndicadores as $proyectoIndicador)
				{
					
					$sql="SELECT DATE_FORMAT(hitoproy_fecha_termino_real,'%d-%m-%Y') FROM calculoProyecto WHERE proyecto_codigo=".$proyectoIndicador['proyecto_codigo']." AND hito_codigo=7";
					$fechaVencimientoPromesaCompraventa=$base6->GetOne($sql);
					
					$sql="SELECT DATEDIFF(
							(SELECT hitoproy_fecha_termino_real FROM calculoProyecto WHERE proyecto_codigo=10030 AND hito_codigo=7),
							(SELECT hitoproy_fecha_termino_real FROM calculoProyecto WHERE proyecto_codigo=10030 AND hito_codigo=16)) diferencia";
					$anteProyecto14dias=$base6->GetOne($sql);

					$contenido.=' <tr height="25" >';
					
					$clase=($x % 2 == 0)? 'total1':'total';
						
					if($x==1) $contenido.='<td class="'.$clase.'" align="left" rowspan="'.$rowspan.'">'.$proyecto['proyecto_nombre'] .' </td>';
					
					if ($proyectoIndicador['hitosIniciados']>0){
						
						if ($proyectoIndicador['indiceEficiencia']<1 ) $color='#090';
						elseif ($proyectoIndicador['indiceEficiencia']>1 ) $color='#FF0000';
						else $color='#FF0';
						
						if ($proyectoIndicador['totalHitos']==$proyectoIndicador['hitosterminados'])$plazoRealTerminado=$proyectoIndicador['plazoReal'];
						elseif ($proyectoIndicador['hitosIniciados']>0)$plazoRealEjecucion=$proyectoIndicador['plazoReal'];
						else { 
							$plazoRealEjecucion='';
							$plazoRealTerminado='';
						}	
					
						$contenido.=' 
								   <td class="'.$clase.'" align="center">'.$proyectoIndicador['indicador'] .' </td>
				  			       <td class="'.$clase.'" align="center">'.$proyectoIndicador['plazoProyectado'] .' </td>
								   <td class="'.$clase.'" align="center">'.$plazoRealEjecucion .' </td>
								   <td class="'.$clase.'" align="center">'.$plazoRealTerminado.' </td>
				  			       <td class="'.$clase.'" align="center">'.$proyectoIndicador['diferencia'] .' </td>
								   <td class="'.$clase.'" align="center">'.$proyectoIndicador['indiceEficiencia'] .' </td>
								   <td class="'.$clase.'" align="center" style="background:'.$color.'"> </td>
								   ';
					}
					else 	
						$contenido.=' 
								   <td class="'.$clase.'" align="center">'.$proyectoIndicador['indicador'] .' </td>
				  			       <td class="'.$clase.'" align="center">'.$proyectoIndicador['plazoProyectado'] .' </td>
								   <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
				  			       <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
								   ';
					if($x==1) $contenido.='
									<td class="'.$clase.'" align="center" rowspan="'.$rowspan.'">'.$fechaVencimientoPromesaCompraventa.'</td>
									<td class="'.$clase.'" align="center" rowspan="'.$rowspan.'"><a href="#">Carta Gantt</a><br /><br /><a href="#">Ingresar Al sistema</a> </td>
							</tr>';
					$x++; 
				   }	   
				   
					if ($anteProyecto14dias>14 ) $color='#090';
					else $color='#FF0000';
				   $contenido.='<tr> 
								   <td class="'.$clase.'" align="center">Termino anteproyecto 14 dias antes de firma de compraventa</td>
				  			       <td class="'.$clase.'" align="center"></td>
								   <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
				  			       <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center" style="background:'.$color.'"> </td>
								   <td class="'.$clase.'" align="center"> </td>
								   <td class="'.$clase.'" align="center"> </td>
								</tr>';
					$x=1; 
}
$contenido .='</tbody>';
$contenido .='</table>
             </fieldset>';	

?>