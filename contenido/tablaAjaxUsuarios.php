<?
//include ("../lib/config.php");
//$base5->debug=true;
//session_start();

function RestarHoras($hora,$hors)
{
	$horai=substr($hors,0,2);
	$mini=substr($hors,3,2);
	$segi=substr($hors,6,2);
	$horaf=substr($hora,0,2);
	$minf=substr($hora,3,2);
	$segf=substr($hora,6,2);
	$ini=((($horai*60)*60)+($mini*60)+$segi);
	$fin=((($horaf*60)*60)+($minf*60)+$segf);
	$dif=$fin-$ini;
	$difh=floor($dif/3600);
	$difm=floor(($dif-($difh*3600))/60);
	$difs=$dif-($difm*60)-($difh*3600);
	//return date("H:i:s",mktime($difh,$difm,$difs));
	return $difh.$difm.$difs;
}

$fecha=date('Y-m-d');
$hora=date('H:i:s');
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
//print $nombreUsuario;

$sql="SELECT DISTINCT(usuario_id) FROM msg WHERE chat_fecha = '$fecha'";
//$sql.=" AND usuario_id <> '$nombreUsuario'";
$results=$base5->GetArray($sql);
 
//se empieza a armar la tabla:
  
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">';
	          $par ="even";    
     			foreach($results AS $result)
     			{
				$sql = "SELECT MAX(chat_hora) FROM msg WHERE usuario_id = '".$result['usuario_id']."'";
				$hors=$base5->GetOne($sql);
				//echo RestarHoras($hora,$hors); 
		       if (RestarHoras($hora,$hors) > 0001 ){
			   $icono='<img src="'.IMAGENES_DIR.'user.png" width="10px" height="10px" border="0" />';
			   }
			   if (RestarHoras($hora,$hors) > 3000){
			   $icono='<img src="'.IMAGENES_DIR.'user2.png" width="10px" height="10px" border="0" />';
			   }
			   if (RestarHoras($hora,$hors) > 5900){
			   $icono='<img src="'.IMAGENES_DIR.'user3.png" width="10px" height="10px" border="0" />';
			   }
$contenido.='	<tr>
	        		<td width="100%" align="left"><a href="administrador_ventanas.php?go=chat&usuarioId='.$result['usuario_id'].'" >'.$icono.''.$result['usuario_id'].'</a>
					</td>
	    		</tr>';
     			} 
$contenido.='</table>';
}

