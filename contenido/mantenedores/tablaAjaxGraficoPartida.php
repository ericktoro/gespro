<?php 
include("../../lib/config.php"); 
$proyecto_codigo =$_POST['proyecto'];	
$partidaCodigo =$_POST['partida'];
?>
<!DOCTYPE html >
<html>
<head>
    <script src="<?phpWEB_DIR?>lib/js/grafico/RGraph.common.core.js" ></script>
    <script src="<?phpWEB_DIR?>lib/js/grafico/RGraph.common.dynamic.js" ></script>
    <script src="<?phpWEB_DIR?>lib/js/grafico/RGraph.common.tooltips.js" ></script>
    <script src="<?phpWEB_DIR?>lib/js/grafico/RGraph.common.effects.js" ></script>
    <script src="<?phpWEB_DIR?>lib/js/grafico/RGraph.line.js" ></script>
    <script src="<?phpWEB_DIR?>lib/js/grafico/jquery.min.js" ></script>
</head>
<?php	
$cantidad = count($partidaCodigo);	
$ultimo   = end($partidaCodigo);
for($i=0;$i<$cantidad;$i++)
{
		$or =' OR';
	    if($ultimo==$partidaCodigo[$i])      
	    { $or =' ';}	
		$partida = $partidaCodigo[$i];
	    $par = $par." ".$condicion=' partidascontroldetalle.presuspuestapartida_id="'.$partidaCodigo[$i].'"'.$or;
}
/**************************************************     LINEA DE PLANIFICACION     ******************************************************/
 $sql="SELECT partidascontroldetalle.presuspuestapartida_id,       
       (SELECT SUM(pcd.partidascontroldetalle_cantidadviv) FROM 
        partidascontroldetalle as pcd 
        WHERE pcd.presuspuestapartida_id = partidascontroldetalle.presuspuestapartida_id 
        and pcd.partidascontroldetalle_fecha <= partidascontroldetalle.partidascontroldetalle_fecha ) as partidascontroldetalle_cantidadviv,       
       date_format(partidascontroldetalle.partidascontroldetalle_fecha,
        '%d-%m-%Y') as partidascontroldetalle_fecha,        
        (SELECT SUM(pca.partidacontrolavance_cantidadreal) 
         FROM partidascontrol AS pc
         INNER JOIN partidascontroldetalle AS pcd ON (pc.partidascontrol_id = pcd.partidascontrol_id)
         LEFT OUTER JOIN partidacontrolavance AS pca ON (pcd.partidascontroldetalle_id =pca.partidacontroldetalle_id) 
         WHERE pc.proyecto_codigo = partidascontrol.proyecto_codigo AND
               pcd.presuspuestapartida_id = partidascontroldetalle.presuspuestapartida_id AND 
               pcd.partidascontroldetalle_fecha <= partidascontroldetalle.partidascontroldetalle_fecha    
		     ) 
		     as partidacontrolavance_cantidadreal   
		FROM partidascontrol
		     INNER JOIN partidascontroldetalle ON (partidascontrol.partidascontrol_id = partidascontroldetalle.partidascontrol_id)
		     LEFT OUTER JOIN partidacontrolavance ON (partidascontroldetalle.partidascontroldetalle_id =partidacontrolavance.partidacontroldetalle_id)
		WHERE partidascontrol.proyecto_codigo = $proyecto_codigo AND
		      $par AND 
		      partidascontroldetalle.partidascontroldetalle_fecha >= DATE_SUB(now(), INTERVAL 15 DAY) AND 
		      partidascontroldetalle.partidascontroldetalle_fecha <= NOW()
		ORDER BY partidascontroldetalle.partidascontroldetalle_fecha ASC 
  
";
//print $sql;
$resultado = $base10->GetArray($sql);
$cuenta_registros=0;
foreach($resultado as $result)
{
	$fecha_real[]           = $result['partidascontroldetalle_fecha'];
	$cantidad_planificada[] = $result['partidascontroldetalle_cantidadviv'];
	$cantidad_real[]        = $result['partidacontrolavance_cantidadreal'];	
	$cuenta_registros++;
}
$constante = $cuenta_registros/$cantidad;
$resto = $cuenta_registros%$cantidad;

if($resto==0)
{
	$cantidadP = array_chunk($cantidad_planificada,$constante); 	
	$cantidadR = array_chunk($cantidad_real,$constante); 	
	$contador=count($cantidadP);
	$ultimaLineaP = end($cantidadP);
	$ultimaLineaR = end($cantidadR);
	$x=0;
	for($i=0;$i<$contador;$i++)
	{
				
		$coma=' , ';
		if($ultimaLineaP==$cantidadP[$i] && $ultimaLineaR==$cantidadR[$i])
		{
			$coma =" ";
		}
		
		/******************** lineas fecha, planificada y real *****************************/
			
		    $lineaPlanificada = $lineaPlanificada.''."[" . join(", ", $cantidadP[$i] )."]".$coma;
			
			$lineaReal = $lineaReal.''."[" . join(", ", $cantidadR[$i] )."]".$coma;
	    	
	    	$lineaReal_tooltip = $lineaReal_tooltip.'' . join(", ", $cantidadR[$i] ).$coma;
	    	
	    	$fecha_real_string = "['". join("','",array_unique($fecha_real))."']";	
	    	
	    	$cantidadPlanificada_tooltip ="'Avance Planificado:" . join("','Avance Planificado:",$cantidad_planificada)."'";	
			
			$cantidadReal_tooltip ="'Avance Realizado:" . join("','Avance Realizado:",$cantidad_real)."'";	
			
	    /***********************************************************************************/
	   $x++;
	} 
}
 $sql="
    SELECT 
	  LOGPRE.partida.partida_nombre  
	FROM
	  LOGPRE.presupuestopartida
	  INNER JOIN LOGPRE.partida ON (LOGPRE.partida.partida_codigo = LOGPRE.presupuestopartida.partida_id)
	  INNER JOIN partidascontroldetalle ON (LOGPRE.presupuestopartida.presupuestopartida_id = partidascontroldetalle.presuspuestapartida_id)
	  WHERE $par
	GROUP BY
	  LOGPRE.partida.partida_nombre
    ";
	$partidaNombre = $base10->GetOne($sql);
	
	$titulo = "Curva de Avance Partida : ".$partidaNombre;	

if($cuenta_registros>0)
{
?>
<body>		

		<div style="padding-left: 100px;position: relative:width:300px;">
			<h5 style="color: #FF0000">Linea de Planificacion</h5><h5 style="color: #00FF00">Linea de Avance Real</h5>
			
		</div>	
		<div style="padding-left:78%;position: relative;width:300px;">
				 <button class="btn btn-primary" onClick="descargarGraficoImagen();"><i class=" icon-arrow-down icon-white"></i>&nbsp;Descargar Imagen</button>   
	    </div>	  			
<center>	
	    <script>
	            var line = new RGraph.Line('cvs',<?=$lineaPlanificada.' , '.$lineaReal?>); 
	            line.Set('chart.labels',<?=$fecha_real_string?>);
	            line.Set('chart.background.grid',true);
	            line.Set('chart.title','<?=$titulo?>');
	            line.Set('tooltips', [<?=$cantidadPlanificada_tooltip?>],[<?=$cantidadReal_tooltip?>]);
                line.Set('tooltips.css.class', 'tooltip');
	            line.Set('chart.linewidth', 3);
	            line.Set('chart.hmargin',0);  
	            line.Set('chart.tickmarks', 'circle');
	            line.Draw();	
	            //RGraph.Effects.Line.jQuery.Trace(line);
	    </script>
   		<canvas id="cvs" width="1300" height="250" style="overflow: scroll;">
   			
   		
   				[No canvas support]
   	    
   	    
   	    </canvas>

<?
}
/**************************************************     LINEA DE PLANIFICACION 2    ******************************************************/
$sql="SELECT partidascontroldetalle.presuspuestapartida_id,       
       (SELECT SUM(pcd.partidascontroldetalle_cantidadviv) FROM 
        partidascontroldetalle as pcd 
        WHERE pcd.presuspuestapartida_id = partidascontroldetalle.presuspuestapartida_id 
        and pcd.partidascontroldetalle_fecha <= partidascontroldetalle.partidascontroldetalle_fecha ) as partidascontroldetalle_cantidadviv,       
       date_format(partidascontroldetalle.partidascontroldetalle_fecha,
        '%d-%m-%Y') as partidascontroldetalle_fecha,        
        (SELECT SUM(pca.partidacontrolavance_cantidadreal) 
         FROM partidascontrol AS pc
         INNER JOIN partidascontroldetalle AS pcd ON (pc.partidascontrol_id = pcd.partidascontrol_id)
         LEFT OUTER JOIN partidacontrolavance AS pca ON (pcd.partidascontroldetalle_id =pca.partidacontroldetalle_id) 
         WHERE pc.proyecto_codigo = partidascontrol.proyecto_codigo AND
               pcd.presuspuestapartida_id = partidascontroldetalle.presuspuestapartida_id AND 
               pcd.partidascontroldetalle_fecha <= partidascontroldetalle.partidascontroldetalle_fecha    
		     ) 
		     as partidacontrolavance_cantidadreal
		        
		FROM partidascontrol
		     INNER JOIN partidascontroldetalle ON (partidascontrol.partidascontrol_id = partidascontroldetalle.partidascontrol_id)
		     LEFT OUTER JOIN partidacontrolavance ON (partidascontroldetalle.partidascontroldetalle_id =partidacontrolavance.partidacontroldetalle_id)
		WHERE partidascontrol.proyecto_codigo = $proyecto_codigo AND
		      $par 
		ORDER BY partidascontroldetalle.partidascontroldetalle_fecha ASC
  
";
    $resu= $base10->Execute($sql);
	$cuenta_registro=$resu->RecordCount();
	$resultado = $base10->GetArray($sql);
	foreach($resultado as $result)
	{
		$fecha_real2[]           = $result['partidascontroldetalle_fecha'];
		$cantidad_planificada2[] = $result['partidascontroldetalle_cantidadviv'];
		$cantidad_real2[]        = $result['partidacontrolavance_cantidadreal'];	
	}
	$cantidadP2 = array_chunk($cantidad_planificada2,$cuenta_registro); 	
	$cantidadR2 = array_chunk($cantidad_real2,$cuenta_registro); 	
	$contador2=count($cantidadP2);
	$ultimaLineaP2 = end($cantidadP2);
	$ultimaLineaR2 = end($cantidadR2);
	for($i=0;$i<$contador2;$i++)
	{	
		$coma=' , ';
		if($ultimaLineaP2==$cantidadP2[$i] && $ultimaLineaR2==$cantidadR2[$i])
		{
			$coma =" ";
		}
		/******************** lineas fecha, planificada y real *****************************/
		$lineaPlanificada2 = $lineaPlanificada2.''."[" . join(", ", $cantidadP2[$i] )."]".$coma;
			
		$lineaReal2 = $lineaReal2.''."[" . join(", ", $cantidadR2[$i] )."]".$coma;
	    	
	    $lineaReal_tooltip2 = $lineaReal_tooltip2.'' . join(", ", $cantidadR2[$i] ).$coma;
	    	
	    $fecha_real_string2 = "['". join("','",array_unique($fecha_real2))."']";	
	    	
	    $fecha_tooltip2 ="'" . join("','",array_unique($fecha_real2))."'";	
	    /***********************************************************************************/
	} 

 $sql="
    SELECT 
	  LOGPRE.partida.partida_nombre
	FROM
	  LOGPRE.presupuestopartida
	  INNER JOIN LOGPRE.partida ON (LOGPRE.partida.partida_codigo = LOGPRE.presupuestopartida.partida_id)
	  INNER JOIN partidascontroldetalle ON (LOGPRE.presupuestopartida.presupuestopartida_id = partidascontroldetalle.presuspuestapartida_id)
	  WHERE $par
	GROUP BY
	  LOGPRE.partida.partida_nombre
    ";
	$partidaNombre = $base10->GetOne($sql);
	
	$titulo = "Curva de Avance Partida : ".$partidaNombre;	

if($cuenta_registros>0)
{
		
		if($cuenta_registros<=30)
		{
			$dimension ='width="2000" height="300"';
		}
		
		if($cuenta_registros<=70)
		{
			$dimension ='width="10000" height="300"';
		}
		
		
		
	
	
?>
  			
<center>	
	    <script>
	            var line2 = new RGraph.Line('cvs2',<?=$lineaPlanificada2.' , '.$lineaReal2?>); 
	            line2.Set('chart.labels',<?=$fecha_real_string2?>);
	            line2.Set('chart.background.grid',true);
	            line2.Set('chart.title','<?=$titulo?>');
 				line2.Set('chart.tickmarks', 'circle');
	            line2.Set('chart.linewidth', 3);
	            line2.Set('chart.hmargin',0);  
                line2.Draw();		        
	           // RGraph.Effects.Line.jQuery.Trace(line);
	           //  var image_data = line2.canvas.toDataURL("image/png");
	    </script>
        <div style="display: none">
   		<canvas id="cvs2" <?=$dimension?> > 			
   		
   				[No canvas support]
   	       	    
   	    </canvas>
        </div>

</center>
</body>
<?
}

    
?>
</html>