<?php

include("../lib/config.php");
//$base6->debug=true;
//$base11->debug=true;

			
			////Correos //////////
			$sql=" SELECT proyecto_nombre,hitoproy_nombre,
					DATE_FORMAT(hitoproy_fecha_inicio_real,'%d-%m-%Y') hitoproy_fecha_inicio_real,
					DATE_FORMAT(hitoproy_fecha_inicio_real,'%d-%m-%Y') hitoproy_fecha_termino_real,
					hitoproy_porcentaje_avance,hitoproy_plazo,hitoproy_dias_atraso,
					CASE c.moduloproy_orden
					WHEN  2 THEN  p.proyecto_fiscalia
					WHEN  3 THEN  p.proyecto_arquitectura_ingenieria
					WHEN  4 THEN  p.proyecto_administracion_finanzas
					END usuario
					FROM calculoProyecto c
					INNER JOIN proyecto p ON (c.proyecto_codigo = p.proyecto_codigo)
					WHERE hitoproy_dias_atraso > 0 AND hitoproy_estado=0	
					ORDER BY p.proyecto_codigo,c.moduloproy_orden,c.hitoproy_orden
								";	
			$results= $base6->GetArray($sql);


			
							$headers= "MIME-Version: 1.0\r\n"; 
							$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
							$headers.= "From: Sistema Gespro  <robot@maestra.cl>\r\n";
							 	
						//echo ($hitoproy_porcentaje_avance/100).'-'. $HitoR->hitoproy_porcentaje_avance. '--'. $HitoR->hitoproy_relevante;	
						//If (($hitoproy_porcentaje_avance/100)> $HitoR->hitoproy_porcentaje_avance /*&& $HitoR->hitoproy_relevante==1 */){
							$asunto="Hitos Atrasados";
							$cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
										 <html xmlns="http://www.w3.org/1999/xhtml">
											 <head>
											 <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
											 <title>'.$asunto.'</title>
											 </head>
											 <body><center>Le informamos que los siguientes hitos estan atrasados:<br><br>
										 <div STYLE="width:800px">';
						    $cuerpo.='<table width="100%" border="1" cellspacing="0" cellpadding="0">
										  <tr bgcolor="#878988">
										     <th width="25%" height="10">Proyecto</th>
											 <th width="25%">Hito</th>
											 <th width="15%">Responsable</th>
											 <th width="10%">Fecha Inicio Real</th>
											 <th width="10%">Fecha Termino Real</th>
											 <th width="5%">Avance</th>
											 <th width="5%">Plazo</th>
											 <th width="5%">Dias Atraso</th>
										  </tr>';
						    foreach($results as $result)
									{			
						    
									$cuerpo.='<tr height="25px">
										     <td >'.$result['proyecto_nombre'].'</td>
											 <td >'.$result['hitoproy_nombre'].'</td>
											 <td >'.$result['usuario'].'</td>
											 <td align="center">'.$result['hitoproy_fecha_inicio_real'].'</td>
											 <td align="center">'.$result['hitoproy_fecha_termino_real'].'</td>
 											 <td align="center">'.($result['hitoproy_porcentaje_avance']*100).'%</td>
 											 <td align="center">'.$result['hitoproy_plazo'].'</td>
											 <td align="center">'.$result['hitoproy_dias_atraso'].'</td>
									 	  </tr>'; 
									}					 
							$cuerpo.='</table>
								      </body>
								      </html>';
							
							$sql="SELECT GROUP_CONCAT(mailHitoRelevante_correo) mail FROM mailHitoRelevante";
							$mails=$base6->GetOne($sql);
							
							mail($mails,$asunto,$cuerpo,$headers);
						//}
			
						
						


?>
