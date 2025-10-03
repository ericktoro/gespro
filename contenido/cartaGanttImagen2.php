<?PHP
error_reporting(E_ALL);
ini_set('display_errors', 0);
//$base6->debug=true;
//$base11->debug=true;

$id_get=$_COOKIE['Proyecto'];

$sql="  SELECT * FROM proyecto WHERE proyecto_codigo=$id_get";
$proyecto= $base6->GetRow($sql);


$data = array();
$constrains = array(); 
$sql="SELECT m.moduloproy_nombre, MIN(hitoproy_fecha_inicio_real) fecha_inicio ,MAX(hitoproy_fecha_termino_real) fecha_termino,m.moduloproy_codigo,m.moduloproy_orden
     FROM GESPRO.calculoProyecto AS c INNER JOIN GESPRO.moduloproy AS m ON (c.moduloproy_codigo = m.moduloproy_codigo)
	 WHERE m.proyecto_codigo=$id_get  GROUP BY m.modulo_codigo ORDER BY m.moduloproy_orden";
$modulos= $base6->GetArray($sql);
$x=0;
/*
$colores[1]='black';
$colores[2]='red';
$colores[3]='green';
$colores[4]='purple';
$colores[5]='blue';
$colores[6]='brown';
$colores[7]='orange';
$colores[8]='yellow';
*/

foreach($modulos AS $modulo)
{

		$data[]=array(++$x,ACTYPE_GROUP,$modulo['moduloproy_nombre'], $modulo['fecha_inicio'],$modulo['fecha_termino'],'');
		
		$sql="SELECT  hito_codigo,hitoproy_nombre,hitoproy_precede, hitoproy_fecha_inicio_real fecha_inicio ,  hitoproy_fecha_termino_real fecha_termino,
			  hitoproy_fecha_inicio_presupuestada,hitoproy_fecha_termino_presupuestada, hitoproy_codigo,hitoproy_orden,hitoproy_porcentaje_avance
		 	  FROM calculoProyecto WHERE moduloproy_codigo= ".$modulo['moduloproy_codigo'] ." ORDER BY modulo_codigo,hitoproy_orden ";
		$hitos= $base6->GetArray($sql);	
				   foreach($hitos AS $hito)
				   {
					   ++$x;
					   $hitoActual=$x;
					   $sql="SELECT * FROM calculoProyecto WHERE proyecto_codigo=$id_get and hito_codigo= ".$hito['hitoproy_precede'] ;
					   $hitoPrecedesor= $base6->GetRow($sql);
					   $hitoPrecede=$hito['hitoproy_precede']+$hitoPrecedesor['moduloproy_orden']+1;
					   $data[]=array($x,ACTYPE_NORMAL,$hito['hitoproy_nombre'], $hito['fecha_inicio'],$hito['fecha_termino'],'['.($hito['hitoproy_porcentaje_avance']*100).'%]','',$hito['hitoproy_fecha_inicio_presupuestada'],$hito['hitoproy_fecha_termino_presupuestada']);
					   $progress[] = array($x,$hito['hitoproy_porcentaje_avance']);
					   $constrains[] = array($hitoPrecede,$hitoActual,CONSTRAIN_ENDSTART,'blue');

				   }
}


// Create the basic graph
$graph = new GanttGraph();
$graph->title->Set($proyecto['proyecto_nombre']);

// Setup scale
//$graph->ShowHeaders(GANTT_HYEAR | GANTT_HMONTH | GANTT_HWEEK  |  GANTT_HDAY );

$vline = new GanttVLine(date('d-m-Y'), 'Hoy','darkred',4 );
$graph->Add( $vline );
$graph->scale->day->SetStyle ( DAYSTYLE_SHORTDATE4 );
$graph->scale->week->SetStyle(WEEKSTYLE_FIRSTDAYWNBR);
$graph->scale->SetDateLocale('es_CL');
$graph->scale->UseWeekendBackground(false);
// 1.5 line spacing to make more room
$graph->SetVMarginFactor(0.5);
 
// Setup some nonstandard colors
$graph->SetMarginColor('darkgreen@0.95');
$graph->SetBox(true,'yellow:0.6',2);
$graph->SetFrame(true,'darkgreen',4);
$graph->scale->divider->SetColor('yellow:0.6');
$graph->scale->dividerh->SetColor('yellow:0.6');

// Display month and year scale with the gridlines
$graph->ShowHeaders(GANTT_HYEAR | GANTT_HMONTH | GANTT_HDAY);
$graph->scale->day->grid->SetColor('gray');
$graph->scale->day->grid->Show(false);
$graph->scale->month->grid->SetColor('gray');
$graph->scale->month->grid->Show(false);
$graph->scale->year->grid->SetColor('gray');
$graph->scale->year->grid->Show(false);

// Add the specified activities
$graph->CreateSimple($data,$constrains,$progress);
$graph->SetColor('white');

$imagenOrigen='tmp/carataGantt_'.$proyecto['proyecto_codigo'].'.png';
$imagenActividades='tmp/carataGanttActividades_'.$proyecto['proyecto_codigo'].'.png';
$imagenFechas='tmp/carataGanttFechas_'.$proyecto['proyecto_codigo'].'.png';
$imagenActividades2='tmp/carataGanttActividades_'.$proyecto['proyecto_codigo'].'2.png';
$imagenFechas2='tmp/carataGanttFechas_'.$proyecto['proyecto_codigo'].'2.png';
// .. and stroke the graph

$graph->Stroke($imagenOrigen);

//ancho actividades
$anchoActividades=305;
$altoFechas=105;


// Obtener nuevas dimensiones
list($ancho, $alto) = getimagesize($imagenOrigen);
// Redimensionar
$imagen_a1 = imagecreatetruecolor($anchoActividades, $alto);
$imagen_a = imagecreatetruecolor($anchoActividades, $alto);
$imagen_f1 = imagecreatetruecolor($ancho-$anchoActividades, $alto);
$imagen_f = imagecreatetruecolor($ancho-$anchoActividades, $alto);
$imagen = imagecreatefrompng($imagenOrigen);
imagecopyresampled($imagen_a1, $imagen, 0, 0, 0, 0, $ancho, $altoFechas, $ancho, $altoFechas);
imagecopyresampled($imagen_f1, $imagen, 0, 0, $anchoActividades, 0, $ancho, $altoFechas, $ancho, $altoFechas);

imagecopyresampled($imagen_a, $imagen, 0, 0, 0, $altoFechas, $ancho, $alto, $ancho, $alto-$altoFechas);
imagecopyresampled($imagen_f, $imagen, 0, 0, $anchoActividades, $altoFechas, $ancho, $alto, $ancho, $alto-$altoFechas);

// Imprimir
imagepng($imagen_a, $imagenActividades, 1);
imagepng($imagen_f, $imagenFechas, 1);
imagepng($imagen_a1, $imagenActividades2, 1);
imagepng($imagen_f1, $imagenFechas2, 1);
?>


