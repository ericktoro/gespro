<?php
include("../../lib/config.php");
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
$proyecto_codigo =$_POST['proyecto'];	
$partidaCodigo =$_POST['partida'];	
  
$sql="
	SELECT
	  DATE_FORMAT(`partidascontrol_fechainicio`,'%d-%m-%Y') as partidascontrol_fechainicio,
      DATE_FORMAT(`partidascontrol_fechatermino`,'%d-%m-%Y') as partidascontrol_fechatermino,
	  DATEDIFF(partidascontrol.partidascontrol_fechatermino, partidascontrol.partidascontrol_fechainicio) AS dias,
	  partidascontrol.partidascontrol_numviviendas AS viviendas,
	  (partidascontrol.partidascontrol_numviviendas / DATEDIFF(partidascontrol.partidascontrol_fechatermino, partidascontrol.partidascontrol_fechainicio)) AS totalDiario,
	  partidascontrol.partidascontrol_id
	FROM
	  partidascontrol 
	WHERE
	  partidascontrol.proyecto_codigo = $proyecto_codigo
	ORDER BY partidascontrol_fechainicio ASC
	";
$data = $base10->GetRow($sql);
	
$fechaInicio  =  strtotime($data['partidascontrol_fechainicio']);
$fechaFin     =  strtotime($data['partidascontrol_fechatermino']);	
for($i=$fechaInicio; $i<=$fechaFin; $i+=86400)
{	
	    $or =' OR';
	    if(date("d-m-Y", $i) == $data['partidascontrol_fechatermino'])     
	    { $or =' ';}        	   
	 	$conn = $conn.' '.$condicion=' DATE_FORMAT(partidacontrolavance.partidacontrolavance_fecha,"%d-%m-%Y") = "'.date("d-m-Y", $i).'"'.$or;				  
}

//OBTENGO RANGO DE FECHAS ENTRE EL INICIO Y TERMINO
$cantidad = count($partidaCodigo);	
$ultimo   = end($partidaCodigo);	

for($i=0;$i<$cantidad;$i++)
{
		$or =' OR';
	    if($ultimo==$partidaCodigo[$i])      
	    { $or =' ';}	
	    	
	    $par = $par." ".$condicion=' LOGPRE.partida.partida_codigo="'.$partidaCodigo[$i].'"'.$or;	
}

$condicion_partida = $par;
$condicion_fechas  = $conn;

$sql="
SELECT
LOGPRE.partida.partida_nombre,
partidacontrolavance.partidacontrolavance_cantidadreal,
partidacontrolavance.partidacontrolavance_fecha
FROM
partidascontroldetalle
INNER JOIN partidacontrolavance ON (partidascontroldetalle.partidascontroldetalle_id = partidacontrolavance.partidacontroldetalle_id)
INNER JOIN LOGPRE.presupuestopartida ON (LOGPRE.presupuestopartida.presupuestopartida_id = partidascontroldetalle.presuspuestapartida_id)
INNER JOIN LOGPRE.partida ON (LOGPRE.presupuestopartida.partida_id = LOGPRE.partida.partida_codigo)
WHERE $condicion_partida";
$resultado = $base10->GetArray($sql);
$x=0;
foreach($resultado as $result)
{	
	//$prueba = array($result['partida_nombre']=>array($result['partidacontrolavance_fecha']=>$result['partidacontrolavance_cantidadreal']),);	
	
	$partidaNombre[$x]= $result['partida_nombre'];
	$avance[$x]       = $result['partidacontrolavance_cantidadreal'];
	$fecha[$x]        = $result['partidacontrolavance_fecha'];
	
	$x++;
}	
											
print_r($fecha);
?>
<br><center>		
<?/*
$chart = new GoogChart();
$color = array( '#95b645', 
				'#7498e9', 
				'#000000',
				'#FF7F50',
				'#00008B',
				'#3CB371',
				'#808000',
				'#2E8B57',
				'#9ACD32',
				'#FFFF00',
				'#008080',
				'#BA55D3',);
							
$chart->setChartAttrs( array(
	'type' => 'sparkline',
	'title' => 'Descripcion Avance de Partidas',
	'data' => $data,
	'size' => array(900,300),
	'color' => $color,
	'labelsXY' => true,
	'fill' => array( '#eeeeee', '#aaaaaa' ),
	));
print $chart;*/
?>
</center>		
<?
}
?>		
		
		
		
