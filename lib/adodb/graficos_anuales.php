<?
include ('config.php');
//$base->debug=true;
$id_sla=$_GET["id_sla"];

$datos=$base->GetArray("SELECT DISTINCT(ano) AS ano FROM sla_2 WHERE id_sla_princ = '$id_sla' ");
foreach($datos AS $result)
$ano=$result['ano'];

$suma= $base->GetOne("SELECT SUM(cumplim_sla_2) FROM sla_2 WHERE id_sla_princ ='$id_sla' AND ano = '$ano'");
$cuenta= $base->GetOne("SELECT COUNT(cumplim_sla_2) FROM sla_2 WHERE id_sla_princ ='$id_sla' AND ano = '$ano'");
$sla_mesual=$suma/$cuenta;


$fecha=$base->GetCol("SELECT ano FROM sla_2 WHERE id_sla_princ = $id_sla " );
/*$sla_mesual=$base->GetCol("SELECT cumplim_sla_2 FROM sla_2 WHERE id_sla_princ = '$id_sla' GROUP BY ano" );*/
$sla_cumplir=$base->GetOne("SELECT cumplim_sla FROM sla WHERE id_sla = $id_sla");
//$titulo="Proyecto :".$proyecto." - Cliente :".$cliente. "\n SLA :".$descripcion;

$sql="SELECT * FROM sla_2 WHERE id_sla_princ = '$id_sla'"; 
$resultado= $base->Execute($sql);
$cuenta_registros=$resultado->RecordCount();

if($cuenta_registros > 1)
{

$graph = new Graph(660, 350, "auto"); 
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 
$graph->SetScale( "textlin",0,100);

$graph->img->SetMargin(50, 50, 50, 50);
$graph->SetShadow();

$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->xgrid->Show(true,true);

//$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Anos");
$graph->yaxis->title->Set("%");
$graph->yscale->ticks->Set(10 ,5);

// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
//$graph->xaxis->SetFont(FF_ARIAL,FS_NORMAL,11);
//$graph->xaxis->SetLabelAngle(90);

$graph->yaxis->SetTextLabelInterval(1);


$lineplot1 = new LinePlot($sla_mesual);
$lineplot1->SetColor("navy");
$lineplot1->value->SetFormat('%1.2f%%'); 
$lineplot1->value->SetColor("red");
$lineplot1->value ->Show();
$graph->Add($lineplot1);

$sline = new PlotLine (HORIZONTAL,$sla_cumplir, "orange",2);
$graph->Add( $sline);

$graph->Stroke(); 

}
?>