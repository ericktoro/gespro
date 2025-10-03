<?php
include("../lib/config.php");

if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 


$proyecto = $_REQUEST['proyecto'];	
$empresa = $_REQUEST['empresa'];

if($proyecto!='')
{
	
	$condicion.= " AND proyecto.proyecto_codigo = $proyecto";
}
if($empresa!='')
{
	$condicion.= " AND proyecto.empresa_codigo = $empresa";
}// INNER JOIN `moduloproy` ON (proyecto.proyecto_codigo = `moduloproy`.proyecto_codigo)
$sql="SELECT 
          proyecto.*,
          comuna.comuna_nombre,
          remuneracion.empresa.empresa_nombre,
          remuneracion.empresa.empresa_nombre
        FROM
          proyecto
          LEFT OUTER JOIN comuna ON (proyecto.proyecto_comunaobra = comuna.comuna_codigo)
          LEFT OUTER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
          INNER JOIN LOGOBR.partidascontrol ON (proyecto.proyecto_codigo = LOGOBR.partidascontrol.proyecto_codigo) 
        WHERE
          proyecto.proyecto_tipo = 'P' $condicion
          AND LOGOBR.partidascontrol.partidacontrol_estado = 1
        GROUP BY proyecto.`proyecto_codigo`
        ORDER BY proyecto.proyecto_nombre";
		
		$resultado= $base6->Execute($sql);
		$cuenta_registros = $resultado->RecordCount();
	    $results = $base6->GetArray($sql);

?>
<div STYLE="width:100%">
<br>
	   <table width="97%"><tr><td align="left">
	   <tr>
		 	<td>	
           		<form id="form5" action="?go=mantenedorProyectos" method="post" >
           			
           			
           			<button name="nuevo" class="btn btn-primary" /><i class="icon-ok icon-white"></i>&nbsp;Nuevo Proyecto</button> 
           			
           			
		 			<input type="hidden" name="opcion" value="nuevo">
		 		</form>
		 	</td>
	   </tr>
	   </table>
			 
	 			 
       <table width="97%" class="table table-bordered table-striped">
               
               <tr>
                  <td class="sortable-text" width="20%" style="text-align: center"><b>Nombre</b></td>
                  <td class="sortable-text" width="20%" style="text-align: center"><b>Constructora</b></td>
				  <td class="sortable-text" width="10%" style="text-align: center"><b>Ubicaci&oacute;n</b></td>
  				  <td class="sortable-text" width="10%" style="text-align: center"><b>Ficha</b></td>
				  <td class="sortable-text" width="10%" style="text-align: center"><b>Curvas de Velocidad</b></td>
                  <td class="sortable-text" width="8%"  style="text-align: center"><b>Indicadores</b></td>
                  <td class="sortable-text" width="10%" style="text-align: center"><b>Biblioteca</b></td>
               </tr>          
<? 
	foreach($results as $fila)
	{
	     // pinto semaforo partidas
		  $sql="
		 SELECT
		   SUM(partidascontroldetalle.partidascontroldetalle_cantidadviv) as partidascontroldetalle_cantidadviv,
  		   SUM(partidacontrolavance.partidacontrolavance_cantidadreal) as  partidacontrolavance_cantidadreal,
          (SUM(partidascontroldetalle.partidascontroldetalle_cantidadviv)- SUM(partidacontrolavance.partidacontrolavance_cantidadreal)) as diferenciaPlanificada,
          (SUM(partidacontrolavance.partidacontrolavance_cantidadreal)  - SUM(partidascontroldetalle.partidascontroldetalle_cantidadviv)) as diferenciaReal
		FROM
		  partidascontroldetalle
		  INNER JOIN partidascontrol ON (partidascontroldetalle.partidascontrol_id = partidascontrol.partidascontrol_id)
		  LEFT OUTER JOIN partidacontrolavance ON (partidascontroldetalle.partidascontroldetalle_id = partidacontrolavance.partidacontroldetalle_id)
		WHERE
		  partidascontroldetalle.partidascontroldetalle_fecha <= NOW() AND 
		  partidascontrol.partidacontrol_estado = 1 AND  `partidascontrol`.`proyecto_codigo`= '".$fila['proyecto_codigo']."'
		 ";
		 $dataPlanificacion = $base10->GetRow($sql);

		 $cantidadReal                       = $dataPlanificacion['partidacontrolavance_cantidadreal'];
		 $cantidadPlanificada                = $dataPlanificacion['partidascontroldetalle_cantidadviv'];
		 $diferenciaCuandoRealEsMayor        = $dataPlanificacion['diferenciaReal'];
		 $diferenciaCuandoPlanificadaEsMayor = $dataPlanificacion['diferenciaPlanificada'];

		 
		 
		 		 
if(is_null($cantidadPlanificada))
{
		 	$bandera="Sin Planificacion";
}
else{
		 	
		 
			 if($diferenciaCuandoPlanificadaEsMayor<=0)
			 {
			 	$bandera = '<img src="'.IMAGENES_DIR.'green-flag.png" width="35" heigth="35"/>';
			 }
			 if($diferenciaCuandoPlanificadaEsMayor<=10 && $diferenciaCuandoPlanificadaEsMayor>0)
			 {
			 	$bandera = '<img src="'.IMAGENES_DIR.'yellow.flag.png" width="35" heigth="35"/>';
			 }
			 if($diferenciaCuandoPlanificadaEsMayor>10)
			 {
			 	$bandera = '<img src="'.IMAGENES_DIR.'red-flag.png" width="35" heigth="35"/>';
			 }
	}	  
	?>               
		          <tr class="alt" height="25">
		          	<img src="" />
	                   <td class="total" align="left"><?=$fila['proyecto_nombre']?></td>
					   <td class="total" align="left"><?=$fila['contructora']?></td>
					   <td class="total" style="text-align:center">
	                   <?				   
						if($fila['proyecto_mapalongitud'] != '' && $fila['proyecto_mapalatitud'] != '')
						{			 
					   ?>  
					       <button name="" class="btn btn-primary" onClick="ventana(6,'<?=$fila['proyecto_direccionobra']?>')" /><i class="icon-zoom-in icon-white"></i>&nbsp;Mapa</button>        
						<?
						}				
						?>  

	                   </td>
					   <td class="total" style="text-align:center">
					   		
					   		<button name="" class="btn btn-primary" onClick="ventana(11,<?=$fila['proyecto_codigo']?>)" /><i class="icon-list-alt icon-white"></i>&nbsp;Ficha</button> 
					   		
					   </td>
					   <td class="total" style="text-align: center">
					   	<?if($cantidadPlanificada>0)
					   	{  
					   	?>
					   		<button name="" class="btn btn-primary" onClick="verCurvas(<?=$fila['proyecto_codigo']?>)" /><i class="icon-arrow-right icon-white"></i>&nbsp;Ver Curvas</button>
					   	<? 
						}else{?><b>No Disponible</b><?}
						?>
					   </td>
					   <td  style="text-align: center">
					   		<b><?=$bandera?></b>
					   </td>
					   
	                    <td class="total" style="text-align: center">
	                    	<button class="btn btn-primary" onclick=""><i class="icon-book icon-white"></i>&nbsp;Biblioteca</button>
	                    	
	                    </td>  
	                   </td> 
				  </tr>
	<? 
	}
	?>                
               <tr><td colspan="7" style="text-align:center" height="25"><b>Numero de registros encontrados:  <?=$cuenta_registros ?></b></td></tr>
             </table>

<?	
}
?>		 


