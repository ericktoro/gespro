<?php

include("../lib/config.php");
//$base6->debug=true;
//$base11->debug=true;

			
			////Correos //////////
			$sql="SELECT MAX( b.bitacorahito_codigo),fechaVencimientoPromesa,p.*
					FROM  hitoproy AS hp
					INNER JOIN hito AS h ON (hp.hito_codigo = h.hito_codigo)
					INNER JOIN bitacorahito AS b ON (b.hitoproy_codigo = hp.hitoproy_codigo)
					INNER JOIN moduloproy m ON (hp.moduloproy_codigo = m.moduloproy_codigo)
					INNER JOIN proyecto p ON (m.proyecto_codigo = p.proyecto_codigo)
					WHERE h.hito_codigo=3 AND DATEDIFF( b.fechaVencimientoPromesa,NOW()) < 15 GROUP BY p.proyecto_codigo";	
			$results= $base6->GetArray($sql);
			$sql="SELECT GROUP_CONCAT(mailHitoRelevante_correo) mail FROM mailHitoRelevante";
			$mails=$base6->GetOne($sql);
			foreach($results as $result){	
				$headers= "MIME-Version: 1.0\r\n"; 
				$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
				$headers.= "From: Sistema Gespro  <robot@maestra.cl>\r\n";
				$asunto="Vencimiento promesa compraventa";
				$cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
							 <html xmlns="http://www.w3.org/1999/xhtml">
								 <head>
								 <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
								 <title>'.$asunto.'</title>
								 </head>
								 <body><center>Le informamos que en el proyecto '.$result['proyecto_nombre'].', la promesa compraventa vence en 15 días.</center>
					      </body>
					      </html>';
				mail($mails,$asunto,$cuerpo,$headers);
			}
			
			////Correos //////////
			$sql="SELECT MAX( b.bitacorahito_codigo),fechaVencimientoPromesa,p.*
				FROM  hitoproy AS hp
				INNER JOIN hito AS h ON (hp.hito_codigo = h.hito_codigo)
				INNER JOIN bitacorahito AS b ON (b.hitoproy_codigo = hp.hitoproy_codigo)
				INNER JOIN moduloproy m ON (hp.moduloproy_codigo = m.moduloproy_codigo)
				INNER JOIN proyecto p ON (m.proyecto_codigo = p.proyecto_codigo)
				WHERE h.hito_codigo=3 AND DATEDIFF(ADDDATE( b.fechaVencimientoPromesa,-5),NOW()) <5 GROUP BY p.proyecto_codigo";	
			$results= $base6->GetArray($sql);
			foreach($results as $result){
				$headers= "MIME-Version: 1.0\r\n"; 
				$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
				$headers.= "From: Sistema Gespro  <robot@maestra.cl>\r\n";
				$asunto="Vencimiento firma compraventa";
				$cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
							 <html xmlns="http://www.w3.org/1999/xhtml">
								 <head>
								 <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
								 <title>'.$asunto.'</title>
								 </head>
								 <body><center>Le informamos que en el proyecto '.$result['proyecto_nombre'].', el plazo para la firma de la compraventa vence en 5 días . </center>
					      </body>
					      </html>';
				mail($mails,$asunto,$cuerpo,$headers);			
			}					

								


?>
