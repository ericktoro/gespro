<?php
include("../../lib/config.php");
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
}
// INNER JOIN `moduloproy` ON (proyecto.proyecto_codigo = `moduloproy`.proyecto_codigo)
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
     $cuenta_registros=$resultado->RecordCount();
	 $results= $base6->GetArray($sql);
?>

         
			 <table width="97%">
			 <tr>
			 	<td align="left">
             
             		<button name="nuevo" class="btn btn-primary" onclick="irMantenedorProyecto();" /><i class="icon-ok icon-white"></i>&nbsp;Nuevo Proyecto</button> 
             		
			 	</td>
			 </tr>
			 </table>
			 <br>
<center>	 			 
            <center><table width="97%" class="table table-bordered table-striped" >
              
               <tr>
                  <td  width="15%" style="text-align: center"><b>Nombre</b></td>
				  <td  width="5%"  style="text-align: center"><b>Fiscalia</b></td>
  				  <td  width="5%"  style="text-align: center"><b>Arquitectura e Ingenieria</b></td>
				  <td  width="5%"  style="text-align: center"><b>Administracion y Finanzas</b></td>
				  <td  width="5%"></td>
				  <td  width="5%"></td>
				  <td  width="5%"></td>
				  <td  width="5%" style="text-align: center"><b>Iniciar Proyecto</b></td>
               </tr>
			   
              
<?   
foreach($results as $result)
{

 $sql="SELECT 
		  hitoproy.hitoproy_estado
		FROM
		  hitoproy
		  INNER JOIN moduloproy ON (hitoproy.moduloproy_codigo = moduloproy.moduloproy_codigo)
		WHERE
		  moduloproy.moduloproy_orden = 0 AND 
		  moduloproy.proyecto_codigo = ".$result['proyecto_codigo']." AND 
		  hitoproy.hitoproy_orden = 1";
 //$estado=$base6->GetOne($sql);
?>

	          <tr class="alt" height="25">
                   <td class="" align="left"><?=$result['proyecto_nombre']?></td>
				   <td class="" align="left"><?=$result['proyecto_fiscalia']?></td>
				   <td class="" align="left"><?=$result['proyecto_arquitectura_ingenieria']?></td>
				   <td class="" align="left"><?=$result['proyecto_administracion_finanzas']?></td>
				   <td class="" style="text-align:center">
<?				   
if($result['proyecto_mapalongitud'] != '' && $result['proyecto_mapalatitud'] != ''){			 
?>  
            	  <button name="" class="btn btn-primary" onClick="ventana(6,'<?=$result['proyecto_direccionobra']?>')" /><i class="icon-zoom-in icon-white"></i>&nbsp;Mapa</button> 
<?
}	
else{   ?>Sin mapa<?  }			
 ?>  
                   </td>
				   
				   <td class="total" style="text-align:center">
                   		
				  		<button name="nuevo" class="btn btn-primary" onclick="irActualizarProyecto(<?=$result['proyecto_codigo']?>);" /><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button>
				  
				   </td>
				   
				   <td class="total" style="text-align:center">
				   	
				   	 	<button name="nuevo" class="btn btn-primary" onclick="irMantencionHitos(<?=$result['proyecto_codigo']?>);" /><i class="icon-refresh icon-white"></i>&nbsp;Modificar Hitos</button>

				   	
				   </td>	
				   	
				   <td class="total" style="text-align:center">
<?
if($estado == 1){			
?>	   
                   
                    
                    <button name="nuevo" class="btn btn-primary"  onClick="ventanaDialegs2(<?=$result['proyecto_codigo']?>)"  /><i class="icon-play icon-white"></i>&nbsp;Iniciar Proyecto</button> 
<?					
}
?>
                   </td>
			  </tr>
<?			  
}
?>
             
             <tr><td colspan="8" style="text-align:center" height="25"><b>Numero de registros encontrados:  <?=$cuenta_registros ?></b></td></tr>
             </table>
             
<?			 
}
?>		 

