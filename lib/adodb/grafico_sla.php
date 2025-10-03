<?
include ('config.php');
//$base->debug=true;
$opcion=$_GET["opcion"];
if ($opcion == "sla" || $opcion == "sla_2") {
$id_sla=$_GET["cod_doc"];
$datos=$base->GetRow("SELECT a.*, b.*, if( c.sigla IS NULL , c2.sigla, c.sigla ) AS sigla FROM sla AS a, proyecto AS b, gestion_operaciones.clientes AS c, adminproy.clientes AS c2 WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente OR b.idcliente = c2.id AND a.id_sla= '$id_sla'" );

//print_r($datos);

$ADODB_FETCH_MODE = ADODB_FETCH_NUM;
$fecha=$base->GetCol("SELECT CONCAT(mes,'/',ano) FROM sla_2 WHERE sla_2.id_sla_princ = '$id_sla' ORDER BY ano,mes ASC"  );
$sla_mesual=$base->GetCol("SELECT cumplim_sla_2 FROM sla_2 WHERE sla_2.id_sla_princ = '$id_sla' ORDER BY ano,mes ASC" );
$sla_cumplir=$base->GetOne("SELECT cumplim_sla FROM sla WHERE sla.id_sla = '$id_sla'" );
$titulo=" Proyecto :".$datos["proyecto"]."\n Cliente :".$datos["sigla"];

$graph = new Graph(660, 350, "auto");   
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 
$graph->SetScale( "textlin",0,100);

$graph->img->SetMargin(50, 50, 50, 50);
$graph->SetShadow();

$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->xgrid->Show(true,true);

$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Meses");
$graph->yaxis->title->Set("%");
$graph->yscale->ticks->Set(10 ,5);

// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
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

/////////////////////////////////////multas////////////////////////////////////

if ($opcion == "multas" || $opcion == "multas_2") {
$id_multas=$_GET["cod_doc"];
/*$datos=$base->GetRow("SELECT * FROM multas AS a, proyecto AS b, clientes AS c WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente AND a.id_multa= '$id_multas'" );*/
$datos=$base->GetRow("SELECT a.*, b.*, if( c.sigla IS NULL , c2.sigla, c.sigla ) AS sigla FROM multas AS a, proyecto AS b, gestion_operaciones.clientes AS c, adminproy.clientes AS c2 WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente OR b.idcliente = c2.id AND a.id_multa= '$id_multas'" );
//print_r($datos);

$ADODB_FETCH_MODE = ADODB_FETCH_NUM;
$fecha=$base->GetCol("SELECT CONCAT(mes,'/',ano) FROM multas_2 WHERE id_multa_princ = '$id_multas' ORDER BY ano,mes ASC"  );
$sla_mesual=$base->GetCol("SELECT cant_multa_2 FROM multas_2 WHERE id_multa_princ = '$id_multas' ORDER BY ano,mes ASC" );
$sla_cumplir=$base->GetOne("SELECT cant_multa FROM multas WHERE id_multa = '$id_multas'" );
$titulo=$datos["proyecto"]." Cliente :".$datos["sigla"]. "\n Multa :".$datos["desc_multa"]; 

$graph = new Graph(660, 350, "auto");   
$graph->SetScale( "textlin");
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 

$graph->img->SetMargin(50, 50, 50, 50);
$graph->SetShadow();

$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->xgrid->Show(true,true);

$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Meses");
$graph->yscale-> ticks->Set(10 ,5);
// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
//$graph->xaxis->SetLabelAngle(90);

$graph->yaxis->SetTextLabelInterval(1);

$barplot = new barplot($sla_mesual);
$barplot->SetFillgradient('orange','lightsteelblue',GRAD_VER); 
$barplot->SetAlign("center"); 
$barplot->SetAbsWidth(20); 
$barplot->value->SetFormat('%0.0f'); 
$barplot->value->SetColor("red");
$barplot->value ->Show();
$graph->Add($barplot);


$sline = new PlotLine (HORIZONTAL,$sla_cumplir, "orange",2);
$graph->Add( $sline);

$graph->Stroke(); 

}

/////////////////////////////////////gastos operacionales////////////////////////////////////

if ($opcion == "gastos_operacionales" || $opcion == "gastos_operacionales_2") {
$id_gasto_oper=$_GET["cod_doc"];
/*$datos=$base->GetRow("SELECT * FROM gastos_operacionales AS a, proyecto AS b, clientes AS c WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente AND a.id_gastos_oper= '$id_gasto_oper'" );*/
$datos=$base->GetRow("SELECT a.*, b.*, if( c.sigla IS NULL , c2.sigla, c.sigla ) AS sigla FROM gastos_operacionales AS a, proyecto AS b, gestion_operaciones.clientes AS c, adminproy.clientes AS c2 WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente OR b.idcliente = c2.id AND a.id_gastos_oper= '$id_gasto_oper'" );
//print_r($datos);

$ADODB_FETCH_MODE = ADODB_FETCH_NUM;
//$fecha=$base->GetCol("SELECT CONCAT(mes,'/',ano) FROM gastos_operacionales_2 WHERE id_gastos_oper_princ = '$id_gasto_oper' ORDER BY ano,mes ASC"  );
//$sla_mesual=$base->GetCol("SELECT cantidad_gastos_oper_2 FROM gastos_operacionales_2 WHERE id_gastos_oper_princ = '$id_gasto_oper' ORDER BY ano,mes ASC" );
$sla_cumplir=$base->GetOne("SELECT cantidad_gastos_oper FROM gastos_operacionales WHERE id_gastos_oper = '$id_gasto_oper'" );

$minimo=$base->GetOne("SELECT MIN(cantidad_gastos_oper_2) AS cantidad FROM gastos_operacionales_2 WHERE id_gastos_oper_princ = '$id_gasto_oper' ORDER BY ano,mes ASC" );
$maximo=$base->GetOne("SELECT MAX(cantidad_gastos_oper_2) AS cantidad FROM gastos_operacionales_2 WHERE id_gastos_oper_princ = '$id_gasto_oper' ORDER BY ano,mes ASC" );

$titulo=$datos["proyecto"]." Cliente :".$datos["sigla"]. "\n Gasto Oper. :".$datos["desc_gastos_oper"]; 

$sla_mesual=array(1=>80,2=>number_format(100000,2,",","."),5,3=>50,4=>90,5=>99);
$fecha=array(1=>1,2=>2,3=>3,4=>4,5=>5);
$graph = new Graph(660, 350, "auto");   
$graph->SetScale( "textint");
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 

$graph->img->SetMargin(50, 50, 50, 50);

$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->SetShadow();

$graph->xgrid->Show(true,true);

$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Meses");
$graph->yscale-> ticks->Set(10 ,5);
// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
//$graph->xaxis->SetLabelAngle(90);

$graph->yaxis->SetTextLabelInterval(1);


$barplot = new barplot($sla_mesual);
$barplot->SetFillgradient('orange','lightsteelblue',GRAD_VER); 
$barplot->SetAlign("center"); 
$barplot->SetAbsWidth(20); 
$barplot->value->SetFormat('%1,2f'); 
$barplot->value->SetColor("red");
$barplot->value ->Show();
$graph->Add($barplot);

//$sline = new PlotLine (HORIZONTAL,$sla_cumplir, "orange",2);
//$graph->Add( $sline);

$graph->Stroke(); 

}

/////////////////////////////////////gastos servicios adic.////////////////////////////////////

if ($opcion == "gastos_serv_adic" || $opcion == "gastos_serv_adic_2") {
$id_gasto_serv_adic=$_GET["cod_doc"];
/*$datos=$base->GetRow("SELECT * FROM gastos_serv_adic AS a, proyecto AS b, clientes AS c WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente AND a.id_gastos_serv_adic= '$id_gasto_serv_adic'" );*/
$datos=$base->GetRow("SELECT a.*, b.*, if( c.sigla IS NULL , c2.sigla, c.sigla ) AS sigla FROM gastos_serv_adic AS a, proyecto AS b, gestion_operaciones.clientes AS c, adminproy.clientes AS c2 WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente OR b.idcliente = c2.id AND a.id_gastos_serv_adic= '$id_gasto_serv_adic'" );
//print_r($datos);

$ADODB_FETCH_MODE = ADODB_FETCH_NUM;
$fecha=$base->GetCol("SELECT CONCAT(mes,'/',ano) FROM gastos_serv_adic_2 WHERE id_gastos_serv_adic_princ = '$id_gasto_serv_adic' ORDER BY ano,mes ASC"  );
$sla_mesual=$base->GetCol("SELECT cant_gastos_serv_adic_2 FROM gastos_serv_adic_2 WHERE id_gastos_serv_adic_princ = '$id_gasto_serv_adic' ORDER BY ano,mes ASC" );
$sla_cumplir=$base->GetOne("SELECT cant_gastos_serv_adic FROM gastos_serv_adic WHERE id_gastos_serv_adic = '$id_gasto_serv_adic'" );
$titulo=$datos["proyecto"]." Cliente :".$datos["sigla"]. "\n Gasto Oper. :".$datos["desc_gastos_serv_adic"]; 

$graph = new Graph(660, 350, "auto");   
$graph->SetScale( "textlin");
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 

$graph->img->SetMargin(50, 50, 50, 50);
$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->SetShadow();

$graph->xgrid->Show(true,true);

$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Meses");
$graph->yscale-> ticks->Set(10 ,5);
// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
//$graph->xaxis->SetLabelAngle(90);

$graph->yaxis->SetTextLabelInterval(1);


$barplot = new barplot($sla_mesual);
$barplot->SetFillgradient('orange','lightsteelblue',GRAD_VER); 
$barplot->SetAlign("center"); 
$barplot->SetAbsWidth(20); 
$barplot->value->SetFormat('%0.0f'); 
$barplot->value->SetColor("red");
$barplot->value ->Show();
$graph->Add($barplot);

$sline = new PlotLine (HORIZONTAL,$sla_cumplir, "orange",2);
$graph->Add( $sline);

$graph->Stroke(); 

}

/////////////////////////////////////crecimiento////////////////////////////////////

if ($opcion == "crecimiento" || $opcion == "crecimiento_2") {
$id_crecimiento=$_GET["cod_doc"];
/*$datos=$base->GetRow("SELECT * FROM crecimiento AS a, proyecto AS b, clientes AS c WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente AND a.id_crecimiento= '$id_crecimiento'" );*/
$datos=$base->GetRow("SELECT a.*, b.*, if( c.sigla IS NULL , c2.sigla, c.sigla ) AS sigla FROM crecimiento AS a, proyecto AS b, gestion_operaciones.clientes AS c, adminproy.clientes AS c2 WHERE a.id_proyecto = b.id AND b.idcliente = c.id_cliente OR b.idcliente = c2.id AND a.id_crecimiento= '$id_crecimiento'" );
//print_r($datos);

$ADODB_FETCH_MODE = ADODB_FETCH_NUM;
$fecha=$base->GetCol("SELECT CONCAT(mes,'/',ano) FROM crecimiento_2 WHERE id_crecimiento_princ = '$id_crecimiento' ORDER BY ano,mes ASC"  );
$sla_mesual=$base->GetCol("SELECT cumplim_crecimiento_2 FROM crecimiento_2 WHERE id_crecimiento_princ = '$id_crecimiento' ORDER BY ano,mes ASC" );
$sla_cumplir=$base->GetOne("SELECT cumplim_crecimiento FROM crecimiento WHERE id_crecimiento = '$id_crecimiento'" );
$titulo=$datos["proyecto"]." Cliente :".$datos["sigla"]. "\n Gasto Oper. :".$datos["desc_crecimiento"]; 

$graph = new Graph(660, 350, "auto");   
$graph->SetScale( "textlin",0,100);
$graph->SetMarginColor('white');   
$graph->SetFrame(false); 

$graph->img->SetMargin(50, 50, 50, 50);
$graph->yaxis->HideZeroLabel();
$graph->ygrid->SetFill(true,'#EFEFEF@0.5','#BBCCFF@0.5');
$graph->SetShadow();

$graph->xgrid->Show(true,true);

$graph->title->Set($titulo);
$graph->title->SetFont(3);
$graph->xaxis->title->Set("Meses");
$graph->yaxis->title->Set("%");
$graph->yscale-> ticks->Set(10 ,5);
// Specify the tick labels

$graph->xaxis->SetTickLabels($fecha);
$graph->xaxis->SetTextLabelInterval(1);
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
