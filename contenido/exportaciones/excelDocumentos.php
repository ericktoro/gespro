<?php
include('../../lib/config.php');

	header("Content-type: application/x-msdownload"); 
    header("Content-Disposition: attachment; filename=reporte_facturas_".date('Y-m-d').".xls"); 
    header("Pragma: no-cache"); 
    header("Expires: 0"); 


//$base2->debug= true;
 if (isset($_REQUEST['folio']))
    	 {
          $folio = $_REQUEST['folio'];
   	  	 }
		 if (isset($_REQUEST['proveedor']))
    	 {
          $proveedor = $_REQUEST['proveedor'];
   	  	 }
		 if (isset($_REQUEST['start_date']))
    	 {
          $start_date = $_REQUEST['start_date'];
   	  	 }
		 if (isset($_REQUEST['end_date']))
    	 {
          $end_date = $_REQUEST['end_date'];
   	  	 }

$sql= " SELECT 
		  documento.documento_folio,
		  logistica.proveedor.proveedor_nombre,
		  remuneracion.empresa.empresa_nombre,
		  DATE_FORMAT(documento.documento_femision, '%d-%m-%Y') AS fechas,
		  documento.documento_monto,
		  documento.documento_fdigitacion,
		  documento.documento_id,
		  documento.ordencompra_folio,
		  tipodocumento.documento_nombre,
		  DATE_FORMAT(documento.documento_fvencimiento, '%d-%m-%Y') AS fvencimiento,
		  logistica.proveedor.proveedor_rut,
		  logistica.proveedor.proveedor_dv,
		  `GESPRO`.`proyecto`.proyecto_nombre,
		  documento.documento_neto
		FROM
		  documento
		  INNER JOIN tipodocumento ON (documento.tipodocumento_codigo = tipodocumento.documento_codigo)
		  INNER JOIN logistica.proveedor ON (documento.proveedor_rut = logistica.proveedor.proveedor_rut)
		  LEFT JOIN remuneracion.empresa ON (documento.empresa_codigo = remuneracion.empresa.empresa_codigo)
		  LEFT JOIN `GESPRO`.`proyecto` ON (documento.proyecto_codigo = `GESPRO`.`proyecto`.proyecto_codigocopre) 
	    WHERE
  		  documento.tipodocumento_codigo != 'NOTIF' ";
		if($start_date != ""){ $sql.=" AND DATE_FORMAT(documento.documento_fdigitacion, '%Y-%m-%d') BETWEEN '$start_date' AND '$end_date'"; }
		if($folio != ""){ $sql.=" AND documento.documento_folio = '$folio' "; 	}
		if($proveedor != "" ){ $sql.=" AND CONCAT(proveedor.proveedor_nombre,' ',proveedor.proveedor_rut) LIKE '%".strtoupper($proveedor)."%' OR CONCAT(proveedor.proveedor_nombre,' ',proveedor.proveedor_rut) LIKE '%".$proveedor."%' "; }
		$sql.="ORDER BY  remuneracion.empresa.empresa_nombre, `GESPRO`.`proyecto`.proyecto_nombre, documento.documento_folio";
		
		$resultas= $base2->Execute($sql);
	 	$cuenta_registros=$resultas->RecordCount();
	 	$total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	$results= $base2->GetArray($sql);
		
?>
<table width="97%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse no-arrow rowstyle-alt colstyle-alt paginate-10 max-pages-7" >
               <thead>
               <tr>
			      <th class="sortable-numeric" width="12%" height="20">A. de Negocio</th>
				  <th class="sortable-numeric" width="12%">Empresa</th>
				  <th class="sortable-text" width="10%">T. de Doc.</th>
				  <th class="sortable-date-dmy" width="10%">F. Emision</th>
				  <th class="sortable-date-dmy" width="10%">F. Vencim.</th>
				  <th class="sortable-numeric" width="10%">Folio</th>
				  <th class="sortable-numeric" width="10%">O.C</th>
				  <th class="sortable-numeric" width="10%">G.D</th>
				  <th class="sortable-numeric" width="15%">Prov./Solic.</th>
				  <th class="sortable-numeric" width="10%">Rut</th>
				  <th class="sortable-numeric" width="10%">M. Total</th>
				  <th class="sortable-numeric" width="10%">Neto</th>
               </tr>
			   </thead>
               <tbody>
<?php 

foreach($results AS $result)
{

$sql="SELECT documentoguiadespacho_numero FROM documentoguiadespacho WHERE documento_id = ".$result['documento_id']."";
$guiasDespacho= $base2->GetArray($sql);
$guias='';
$x=0;
foreach($guiasDespacho AS $guiaDespacho)
{
if($x==0){ $guias = $guias . $guiaDespacho['documentoguiadespacho_numero']; }
else { $guias = $guias . ' - '.$guiaDespacho['documentoguiadespacho_numero']; }
$x++;
}

?> 			 	<tr class="alt" height="25">
                   <td class="total"><?=$result['proyecto_nombre']?> </td>
                   <td class="total"><?=$result['empresa_nombre']?> </td>
				   <td class="total"><?=$result['documento_nombre']?> </td>
                   <td class="total"><?=$result['fechas']?></td>
				   <td class="total"><?=$result['fvencimiento']?> </td>
				   <td class="total" align="right"><?=number_format($result['documento_folio'] ,0, "," ,".")?> </td>
				   <td class="total" align="right"><?=number_format($result['ordencompra_folio'] ,0, "," ,".")?> </td>
				   <td class="total" align="right"><?=$guias?> </td>
				   <td class="total"><?=$result['proveedor_nombre']?></td>
				   <td class="total" align="right"><?=number_format($result['proveedor_rut'] ,0, "," ,".").' - '.$result['proveedor_dv']?></td>
				   <td class="total" align="right"><?=number_format($result['documento_monto'] ,0, "," ,".")?> </td>
				   <td class="total" align="right"><?=number_format($result['documento_neto'] ,0, "," ,".")?> </td>
			    </tr>
<?php 
}

?>            </tbody>
              <tr><td colspan="10" align="center" height="25">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	
<?


?>