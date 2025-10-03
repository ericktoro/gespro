<?
include("../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	if (isset($_REQUEST['nombreUsuario']))
    	 {
          $nombreUsuario = $_REQUEST['nombreUsuario'];
   	  	 }
	$sql="SELECT empresa_nombre, empresa_codigo FROM empresa WHERE empresa_basesoftland <> 'N' ORDER BY empresa_nombre";
	$results=$base3->GetArray($sql);
	
	$idEmpresa=$_COOKIE['Empresa'];
	
?>
<fieldset>
<legend>Proyectos</legend>
<table width="300px" border="0" cellpadding="1" cellspacing="1" align="center">
<?     
 	 $x=0;
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results as $result) 
     {		
     	
	?>
	<tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:refrescarTablaObras('<?=$nombreUsuario?>')" onClick="IntroducirCookie2(<?=$result['empresa_codigo']?>); javascript:history.go(0)">- <?=$result['empresa_nombre']?></a></td>
	</tr>
				  
	<?php 			  
	$x++;
	
	} 
	
	
?>
    <tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:refrescarTablaObras('<?=$nombreUsuario?>')" onClick="IntroducirCookie2(0); javascript:history.go(0)">- Todas las Empresas</a></td>
	</tr>
</table>	
</fieldset>
<?

}

?>