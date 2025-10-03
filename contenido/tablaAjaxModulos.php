<?PHP
include("../lib/config.php");
    session_start();
//$base11->debug=true;
//$base6->debug=true;



if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 

	 if (isset($_REQUEST['codigoProyectoRevision'])) 
     {
          $codigoProyectoRevision = $_REQUEST['codigoProyectoRevision'];
	 }
	  if (isset($_REQUEST['modulo'])) 
     { 
          $modulo = $_REQUEST['modulo'];
	 }	
//$base6->debug= true;
//$codigoProyectoRevision=$codigoProyectoRevision ? $codigoProyectoRevision : 0;

	$codigoProyectoRevision=$_COOKIE['Proyecto'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
/*
$base6->StartTrans(); 
$sql=" CALL calculaProyecto3('$codigoProyectoRevision')";
$results=  $base6->Execute($sql);
$base6->StartTrans(); 
*/
$sql="  SELECT * FROM proyecto WHERE proyecto_codigo=$codigoProyectoRevision";
$proyecto= $base6->GetRow($sql);

$sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '21'";
$perfilCodigo=$base->GetOne($sql);

$sql="  SELECT * FROM `moduloproy` WHERE `moduloproy`.moduloproy_orden = $modulo AND proyecto_codigo=$codigoProyectoRevision";
$modulo= $base6->GetRow($sql);
			 			 
$fechaActual=date('Y-m-d');						 
?>						 
		   <center>
             <div class="well">
             <h3><?=$modulo['moduloproy_nombre']?></h3></hr>
			<table width="97%" class="table table-bordered table-striped">
              
               <tr>
				  <th width="20%" rowspan="2">Descripcion</th>
                  <th width="10%" rowspan="2" style="text-align: center">Usuario</th>
                  <th width="10%" style="text-align: center">Avance</th>
                  <th width="10%" colspan="2" style="text-align: center">Fechas Programadas</th>
				  <th width="10%" colspan="2" style="text-align: center">Fechas Reales</th>
				  <th width="5%" >Plazo Programado</th>
				  <th width="5%" >Plazo Real</th>
				  <th width="5%" >Dias Atrasos</th>
				  <th width="5%">Bitacora</th>
				  <?php if ($perfilCodigo==40){?><th width="5%">Editar Fechas</th><?php }?>
               </tr>
			    <tr>
				  <th width="5%">Porcentual</th>
				  <th width="5%">Inicio</th>
				  <th width="5%">Termino</th>
				  <th width="5%">Inicio</th>
				  <th width="5%">Termino</th>
				  <th width="5%">Dias</th>
				  <th width="5%">Dias</th>
				  <th width="5%">Dias</th>
				  <th width="5%"></th>
				  <?php if ($perfilCodigo==40){?><th width="5%"></th><?php }?>
               </tr>
			 
               
<?			   

$base6->StartTrans(); 
$moduloproy_codigo=($modulo['moduloproy_codigo'])?$modulo['moduloproy_codigo']:-1;
$sql=" CALL fechasModulo('$codigoProyectoRevision','$moduloproy_codigo')";
$results=  $base6->GetArray($sql);
$cuenta_registros=sizeof($results);
$base6->CompleteTrans();	
	
$x=0;   
foreach($results as $result)
{

	if($x % 2 == 0){ $clase='total1'; }
	else{ $clase='total'; }
	
	
switch($modulo['moduloproy_orden']){
	case  1:
		$usuarioVisador=$proyecto['proyecto_fiscalia'];
		break;		
	case  2:
		$usuarioVisador=$proyecto['proyecto_arquitectura_ingenieria'];
		break;
	case  3:
		$usuarioVisador=$proyecto['proyecto_administracion_finanzas'];
		break;
}	
	
	
					
						if($result['hitoproy_dias_atraso'] >= 0 && $result['hitoproy_dias_atraso'] <= 99 ){ $img=IMAGENES_DIR.'pendiente_'.$result['hitoproy_dias_atraso'].'.png'; }
						if($result['hitoproy_dias_atraso'] > 99){ $img=IMAGENES_DIR.'pendiente_100.png'; }
	
						if($result['hitoproy_dias_atraso'] < 0){ $img=IMAGENES_DIR.'atrasado'.$result['hitoproy_dias_atraso'].'.png'; }
						if($result['hitoproy_dias_atraso'] == ''){ $img=IMAGENES_DIR.'na.png'; }
						if($result['hitoproy_estado'] == 1){ $img=IMAGENES_DIR.'apply.png'; }						
						
						if($result['hitoproy_estado'] == '0' && $result['estado_hito_anterior']==1) $fecha="En Proceso"; 
						elseif($result['hitoproy_estado'] == '0' && $result['estado_hito_anterior']==0) $fecha="Pendiente"; 
						else $fecha=$result['hitoproy_fecha_termino_real']; 
							
						if($result['hitoproy_estado']==1 || $result['estado_hito_anterior'] == 1) $imgShow='<img src="'.$img.'" width="23px" height="23px" border="0" title="" />';
						else $imgShow='';
						
						//$result['hitoproyvisacion_fecha_estimada']
?>	
			     <tr height="25">
					   <td class="<?=$clase?>" style="text-align: left"><?=$result['hitoproy_nombre'] ?> </td>
   					   <td class="<?=$clase?>" style="text-align: center"><?=$usuarioVisador?> </td>
   					   <td class="<?=$clase?>" style="text-align: center"><?=($result['hitoproy_porcentaje_avance']*100) ?> %</td>
   					   <td class="<?=$clase?>" style="text-align: center"><?=$result['hitoproy_fecha_inicio_presupuestada'] ?></td>
					   <td class="<?=$clase?>" style="text-align: center"><?=$result['hitoproy_fecha_termino_presupuestada'] ?></td>
   					   <td class="<?=$clase?>" style="text-align: center"><?=$result['hitoproy_fecha_inicio_real'] ?></td>
					   <td class="<?=$clase?>" style="text-align: center"><?=$fecha ?></td>
					   <td class="<?=$clase?>" style="text-align: center"><?=$result['hitoproy_plazo'] ?></td>
					   <td class="<?=$clase?>" style="text-align: center"><?=($result['hitoproy_plazo']+($result['hitoproy_dias_atraso']*-1)) ?></td>
					   <td class="<?=$clase?>" style="text-align: center"><?=$imgShow?></td>
	 				   <td class="<?=$clase?>" style="text-align: center"><?php if ($fecha=="En Proceso"){ ?><img src="<?=IMAGENES_DIR?>documento.gif" width="23px" height="23px" border="0" onClick="ventana(2,<?=$codigoProyectoRevision?>,<?=$result['hitoproy_codigo']?>,<?=$modulo['modulo_codigo']?>)" /><?php } ?></td>
	 				  <?php if ($perfilCodigo==40){?> <td class="<?=$clase?>" style="text-align: center"><?php if ($result['hitoproy_estado']==1){ ?><img src="<?=IMAGENES_DIR?>documento.gif" width="23px" height="23px" border="0" onClick="ventana(8,<?=$codigoProyectoRevision?>,<?=$result['hitoproy_codigo']?>,<?=$modulo['modulo_codigo']?>)" /><?php } ?></td><?php }?>
	           </tr>
<?	$x++;
}
?>
            
              <tr height="25"><td colspan="11" style="text-align: center" height="25"><b>Total de Hitos:  <?= $cuenta_registros?></b></td></tr>
			  <tr height="25"><td colspan="11" style="text-align: right" height="25"><b>Dentro de plazo</b> <img src="<?=IMAGENES_DIR?>pendiente.png" width="23px" height="23px" border="0" /> <b>Atrasado</b> <img src="<?=IMAGENES_DIR?>atrasado.png" width="23px" height="23px" border="0" /></td></tr>
			  </table>
              </div>
<?
}
echo $sql2;
?>