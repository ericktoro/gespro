<?php 
include('lib/config.php');


$id_get=$_GET['id_get'];
$hitoproy_codigo=$_GET['hitoproy_codigo'];
$modulo_codigo=$_GET['modulo_codigo'];

$sql="  SELECT * FROM proyecto WHERE proyecto_codigo=$id_get";
$proyecto= $base6->GetRow($sql);

$sql="  SELECT *  FROM bitacorahito b
        INNER JOIN hitoproy h ON (b.hitoproy_codigo =h.hitoproy_codigo)
        INNER JOIN moduloproy AS m  ON (h.moduloproy_codigo = m.moduloproy_codigo)
		WHERE m.proyecto_codigo=$id_get
		GROUP BY b.bitacorahito_codigo
		ORDER BY m.moduloproy_orden,h.hitoproy_orden,b.bitacorahito_fecha DESC";	
$results= $base6->GetArray($sql);


class PDF extends FPDF{ 
	function Header(){
	
		$this->SetFont("Arial","B",7);
	}
	
	
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}

   $pdf=new PDF();
   $pdf->SetFont("Arial","B",14);	
	
   $pdf->AddPage('P');	

   $pdf->Cell(194,8,"BITACORA ".$proyecto['proyecto_nombre'],0,0,'C',0);
   $pdf->Ln(8);
   $pdf->Ln(5);
   $pdf->SetFillColor(184,224,255);
   $pdf->SetFont("Arial","B",7);
   $pdf->Cell(15,5,"Fecha",1,0,'C',1);
   $pdf->Cell(15,5,"Digitado",1,0,'C',1);
   $pdf->Cell(150,5,"Texto",1,0,'C',1);
   $pdf->Cell(15,5,"% Avance",1,0,'C',1);
   $pdf->Ln();
	

$x=0;   
$titulo='';        
foreach($results as $result)
{
		$tituloEvento='';
		if ($result['eventoproy_codigo']!=0){
			$sql="SELECT eventoproy_nombre FROM eventoproy WHERE hitoproy_codigo =".$result['hitoproy_codigo'] ;
			$tituloEvento=$base6->GetOne($sql);
		}
		
	$fecha = new DateTime($result['bitacorahito_fecha']);
	$cuentaString = strlen($result['bitacorahito_comentario']);
	$sustituye = array("\r\n", "\n\r", "\n", "\r");
    $string = chunk_split(str_replace($sustituye, '', $result['bitacorahito_comentario']),110,'~');
	    list($string1,$string2) = explode("~",$string);	
   
   $pdf->SetFont("Arial","B",7);
   
   
		if ($titulo!=$result['moduloproy_nombre']){
			$titulo=$result['moduloproy_nombre'];
			$pdf->SetFillColor(184,224,255);
			$pdf->Cell(195,5,$titulo,1,0,'C',1);
   			$pdf->Ln();
		}
   $pdf->SetFont("Arial","B",6);
		if ($tituloHito!=$result['hitoproy_nombre']){
			$tituloHito=$result['hitoproy_nombre'];
			$pdf->SetFillColor(184,224,255);
			if ($result['hitoproy_relevante']==1) $pdf->SetFont("Arial","B",7);
			$pdf->Cell(195,5,$tituloHito,1,0,'L',1);
   			$pdf->Ln();
		}
		
	$pdf->SetFont("Arial","B",6);	
		
   $pdf->Cell(15,5,$fecha->format('d-m-Y'),1,0,'C',0); 
   $pdf->Cell(25,5,$result['usuario_codigo'],1,0,'L',0);
   
   $pdf->Text($pdf->GetX()+1,$pdf->GetY()+3,"Comentario :");
   $pdf->SetFont("Arial","BU",6);
   $pdf->Text($pdf->GetX()+15,$pdf->GetY()+3,$tituloEvento);
   $pdf->SetFont("Arial","B",6);
   $espacios1=str_repeat( ' ',strlen("Comentario :")*1.8+1);
   $espacios2=str_repeat( ' ',strlen($tituloEvento)*1.8+1);
   $pdf->Cell(140,5,$espacios1.$espacios2.$string1,1,0,'L',0);
   $pdf->Cell(15,5,($result['hitoproy_porcentaje_avance']*100).' %',1,0,'C',0);
   $pdf->Ln();
   
   if($cuentaString > 110){
   
       $pdf->SetFont("Arial","B",6);
	   $pdf->Cell(15,5,'',1,0,'C',0); 
   	   $pdf->Cell(25,5,'',1,0,'L',0);
       $pdf->Cell(140,5,$string2,1,0,'L',0);
       $pdf->Cell(15,5,'',1,0,'C',0); 
	   $pdf->Ln();
    
   }
        
$x++;

}



$pdf -> Output('bitacora_'.$id_get.'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.		 */	 			  



?>
