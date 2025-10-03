<?php

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fecha=date('Y-m-d');
$hora=date('H:i:s');

$sql="SELECT * FROM calculoProyecto AS c 
		INNER JOIN modulo AS m  ON (c.modulo_codigo = m.modulo_codigo)
		INNER JOIN proyecto AS p  ON (p.proyecto_codigo = c.proyecto_codigo)
		WHERE estado_hito_anterior=1 AND hitoproy_estado=0 AND
		CASE 
		    WHEN c.moduloproy_orden = 2 THEN  p.proyecto_fiscalia='cmori'
		    WHEN c.moduloproy_orden = 3 THEN  p.proyecto_arquitectura_ingenieria='cmori'
		    WHEN c.moduloproy_orden = 3 THEN  p.proyecto_administracion_finanzas='cmori'
		    END
		ORDER BY modulo_orden,hitoproy_orden	";
$obras=$base6->GetArray($sql);
//print $sql;
$contenido.='<div class="well">
             	 <h3>Mis Pendientes</h3></hr>
				<table width="97%" class="table table-bordered table-striped">
				 ';
$proyectoNombre='';

foreach($obras as $obra)
{

		$clasecolor=0;	

		//style="display:none"
		
		if($proyectoNombre!=$obra['proyecto_nombre'])
		{
		  $contenido.='<table width="97%" class="table table-bordered table-striped">
 						
		  					<tr height="25" >
                   				<td class="'.$clase.'" align="left" width="40%" colspan="7">Proyecto:'.$obra['proyecto_nombre'].'</td>
				   			</tr>	   
				   			<tr>
						   	<tr>
							  	<th>Modulo</th>
							  	<th>Hito</th>
							  	<th>Fecha Comienzo</th>
							  	<th>Dias Plazo</th>
							  	<th>Fecha Termino</th>
							  	<th>Dias de Atraso</th>
							  	<th>Porcentaje de avance</th>
						   	</tr>
					
						';
		}
			$fecha1 = new DateTime($obra['hitoproy_fecha_inicio_real']);
			$fecha2 = new DateTime($obra['hitoproy_fecha_termino_real']);
			$contenido.=' <tr height="25">
							<td class="total" align="left">'.$obra['modulo_nombre'].'</td>
							<td class="total" align="left">'.$obra['hitoproy_nombre'].'</td>
							<td class="total" align="center">'.$fecha1->format('d-m-Y').'</td>
							<td class="total" align="center">'.$obra['hitoproy_plazo'].'</td>
						    <td class="total" align="center">'.$fecha2->format('d-m-Y').'</td>
						    <td class="total" align="center">'.$obra['hitoproy_dias_atraso'].'</td>
						    <td class="total" align="center">'.$obra['hitoproy_porcentaje_avance'].'</td>
						  </tr>';
		
		if($proyectoNombre!=$obra['proyecto_nombre'] && $proyectoNombre!='')
		{ 
		  	$proyectoNombre=$obra['proyecto_nombre']; 
			$contenido .=' 
				   </table></div>';
		}
		if($proyectoNombre=='')$proyectoNombre=$obra['proyecto_nombre']; 

}
$contenido .=' 
				   </table></div>';
	

?>
