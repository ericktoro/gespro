<?php
//$base6->debug=true;
class BitacoraHito extends ADOdb_Active_Record{}
$BitacoraHitoR = new BitacoraHito('bitacorahito');
class HitosV extends ADOdb_Active_Record{}
$HitoVR = new HitosV('hitoproyvisacion');

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];

		 if (isset($_GET['id_get'])){ $id_get = $_GET['id_get'];}
		 else{ $id_get = $_POST['id_get']; }
		 if (isset($_GET['hitoproy_codigo'])){ $hitoproy_codigo = $_GET['hitoproy_codigo']; }
		 else{ $hitoproy_codigo = $_POST['hitoproy_codigo']; }
		 if (isset($_GET['modulo_codigo'])){ $modulo_codigo = $_GET['modulo_codigo']; }
		 else{ $modulo_codigo = $_POST['modulo_codigo']; }

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '18'";
$perfilCodigo=$base->GetOne($sql);

//recuperacion de variables
$comentario = $_POST['comentario'];
$digitador_id = $nombreUsuario;
$estado = $_POST["estado"];
$hitoproyvisacion_codigo = $_POST['hitoproyvisacion_codigo'];


$sql="  SELECT `bitacorahito`.bitacorahito_fecha,
          `bitacorahito`.bitacorahito_comentario,
          `bitacorahito`.usuario_codigo,
          `bitacorahito`.bitacorahito_archivo,
          DATE_FORMAT(`bitacorahito`.bitacorahito_fecha, '%d-%m-%Y') AS fecha,
          hitoproyvisacion.perfil_codigo,
          hitoproyvisacion.hitoproy_codigo,
		  hitoproy.hitoproy_nombre
	    FROM `bitacorahito`
          INNER JOIN hitoproyvisacion ON (`bitacorahito`.hitoproy_codigo =hitoproyvisacion.hitoproy_codigo)
		  INNER JOIN hitoproy ON (`bitacorahito`.hitoproy_codigo =hitoproy.hitoproy_codigo)
		WHERE
		  hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo 
		GROUP BY `bitacorahito`.bitacorahito_codigo
		ORDER BY
		  hitoproyvisacion_orden ";	
$results= $base6->GetArray($sql);



///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){

    $sql="  SELECT 
	          DATE_FORMAT(hitoproyvisacion.hitoproyvisacion_fecha,'%Y-%m-%d') as hitoproyvisacion_fecha,
			  hitoproyvisacion.hitoproyvisacion_codigo
			FROM
			  hitoproyvisacion
			WHERE
			  hitoproy_codigo = $hitoproy_codigo AND 
			  hitoproyvisacion.hitoproyvisacion_estado = 1
			ORDER BY
			  hitoproyvisacion_orden DESC
			LIMIT 1";
	$hitoproyvisacion_codigo_ant=$base6->GetOne($sql);
	
	 $sql="  SELECT
			  hitoproyvisacion.hitoproyvisacion_codigo
			FROM
			  hitoproyvisacion
			WHERE
			  hitoproy_codigo = $hitoproy_codigo AND
			  hitoproyvisacion.hitoproyvisacion_estado = 0
			ORDER BY
			  hitoproyvisacion_orden ASC
			LIMIT 1";
	$hitoproyvisacion_codigo=$base6->GetOne($sql);
	
	//if($_FILES['archivo']['name']) { list($file,$error) = upload('archivo',RUTA_DOCUMENTOS_PROYECTOS."/$id_get",'doc,pdf,xls,docx,xlsx,ppt,pptx,txt,dwg,jpeg,gif,png,jpg');  } 
	//print 'nombre: '.$_FILES['archivo']['name'];

	$nombre_archivo =RUTA_DOCUMENTOS_PROYECTOS.$_FILES['archivo']['name']; 
	//print 'ddd'.$nombre_archivo;
	$tipo_archivo = $_FILES['archivo']['type']; 
	$tamano_archivo = $_FILES['archivo']['size']; 
	//compruebo si las características del archivo son las que deseo 
	if ($_FILES['archivo']['name']){
	 if (!((strpos($tipo_archivo, "doc") || strpos($tipo_archivo, "pdf") || strpos($tipo_archivo, "xls") || strpos($tipo_archivo, "docx") || strpos($tipo_archivo, "xlsx") 
	       || strpos($tipo_archivo, "ppt") || strpos($tipo_archivo, "pptx") || strpos($tipo_archivo, "txt") || strpos($tipo_archivo, "dwg") 
		   || strpos($tipo_archivo, "jpeg") || strpos($tipo_archivo, "gif") || strpos($tipo_archivo, "png") || strpos($tipo_archivo, "jpg")) && ($tamano_archivo < 1000000))) { 
		//echo $mensaje="La extensión o el tamaño de los archivos no es correcta. ";
		$mensaje="se permiten archivos de 1 MB (1000 KB) máximo."; 
	}else{ 
		if (move_uploaded_file($_FILES['archivo']['tmp_name'], $nombre_archivo)){ 
		 //  echo $mensaje="El archivo ha sido cargado correctamente."; 
		}else{ 
		   $mensaje="Ocurrió algún error al subir el fichero. No pudo guardarse."; 
		} 
	} 
	}
	
	
	//echo $error; if($error) print $error;
	$BitacoraHitoR->bitacorahito_fecha=date('Y-m-d H:i:s');	
	$BitacoraHitoR->bitacorahito_comentario=$comentario;	
	$BitacoraHitoR->hitoproy_codigo=$hitoproy_codigo;	
	$BitacoraHitoR->usuario_codigo=$digitador_id;
	$BitacoraHitoR->bitacorahito_archivo=$_FILES['archivo']['name'];
	$BitacoraHitoR->save();
	if($estado==1){
	//$HitoVR->Load("hitoproyvisacion_codigo='$hitoproyvisacion_codigo'");
	//$HitoVR->hitoproyvisacion_estado=1;
	//$HitoVR->hitoproyvisacion_fecha=date('Y-m-d H-i-s');	
	//$HitoVR->save();
	$sql="CALL detalleHitoProyVisacion(".$id_get.",".$hitoproy_codigo .",".$hitoproyvisacion_codigo.");";
	$hitosproyvisacion=$base11->GetArray($sql);
	$hitosproyvisacion=$hitosproyvisacion[0];
	
	$sql="UPDATE hitoproyvisacion SET hitoproyvisacion_estado = 1, hitoproyvisacion_fecha = DATE(NOW()), 
	hitoproyvisacion_fecha_estimada='".$hitosproyvisacion['hitoproyvisacion_fecha_estimada']."'
	WHERE hitoproyvisacion_codigo='$hitoproyvisacion_codigo'";
	$base6->Execute($sql);

	
	}
    // header("Location: ?go=bitacora");

  /* $script='<script language="javascript">alert("paso") </script>';
   echo $script;*/
   
   $script_body='onload="refrescarTablaModulo2('.$modulo_codigo.')"';


}

$contenido='<table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
              <tr height="25">	
					<td align="right" width="100%"><a href="pdfBitacora.php?id_get='.$id_get.'&hitoproy_codigo='.$hitoproy_codigo.'&modulo_codigo='.$modulo_codigo.'"><img src="'. IMAGENES_DIR .'pdf.png" width="23px" height="25px" border="0" /></a></td>
			  </tr>
			 </table>';
$contenido.='<fieldset>
            <legend>Bitacora Hito '.$results[0]['hitoproy_nombre'].'</legend>
            <table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
              <tr height="25">	
					<th align="center" width="50%">Texto</th>
					<th align="center" width="10%">Archivo</th>
					<th align="center" width="15%">Fecha</th>
					<th align="center" width="25%">Digitado</th>
			  </tr>';	

$x=0;       
foreach($results as $result)
{
if($x % 2 == 0){ $clase='total1'; }
else{ $clase='total'; }

	    $extension=explode(".",$result['bitacorahito_archivo']);
		$extension=$extension[(sizeof($extension)-1)];
		
		if ( $extension == "doc" || $extension == "DOC"){ $icono=IMAGENES_DIR."doc.png"; }
		if ( $extension == "xls" || $extension == "XLS"){ $icono=IMAGENES_DIR."xls.png"; }	
		if ( $extension == "ppt" || $extension == "PPT"){ $icono=IMAGENES_DIR."ppt.png"; }	
		if ( $extension == "pdf" || $extension == "PDF"){ $icono=IMAGENES_DIR."pdf.png"; }	
		if ( $extension == "jpg" || $extension == "JPG"){ $icono=IMAGENES_DIR."jpg.png"; }	
		if ( $extension == "jpeg" || $extension == "JPEG"){ $icono=IMAGENES_DIR."jpg.png"; }
     	if ( $extension == "gif" || $extension == "GIF"){ $icono=IMAGENES_DIR."jpg.png"; }  
     	if ( $extension == "png" || $extension == "PNG"){ $icono=IMAGENES_DIR."jpg.png"; } 
     	if ( $extension == "docx" || $extension == "DOCX"){ $icono=IMAGENES_DIR."docx.png"; } 
     	if ( $extension == "xlsx" || $extension == "XLSX"){ $icono=IMAGENES_DIR."xlsx.png"; } 
     	if ( $extension == "pptx" || $extension == "pptX"){ $icono=IMAGENES_DIR."pptx.png"; } 
		if ( $extension == "dwg" || $extension == "DWG"){ $icono=IMAGENES_DIR."doc.png"; } 
		if ( $extension == "txt" || $extension == "TXT"){ $icono=IMAGENES_DIR."doc.png"; } 
        
$contenido.=' <tr height="25">
                   <td class="'.$clase.'" align="left">'.$result['bitacorahito_comentario'].' </td>
				   <td class="'.$clase.'" align="center">';
if ( $extension != ""){				   
$contenido.='	   <a href="../gesproyect/repositorio/'.$result['bitacorahito_archivo'].'" target="_blank"> <img src="'.$icono.'"  border="0" width="20" height="20" /></a>';
}				   
$contenido.='	   </td>
                   <td class="'.$clase.'" align="left">'.$result['fecha'] .' </td>
				   <td class="'.$clase.'" align="center">'.$result['usuario_codigo'] .'</td>
			  </tr>';
$x++;

}

$contenido.='
		   <table>
			<table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">			
           <form id="validacion" name="form1" method="post" action="?go=bitacora" enctype="multipart/form-data" > 
		  <tr height="25">	
			<td align="center" width="100%" colspan="4"><textarea rows="4" cols="58" name="comentario" id="bitacora_descripcion"></textarea></td>
          </tr>
		  <tr height="25">	
			<td align="center" width="30%" >Adjuntar Archivo</td>
			<td align="center" width="70%" colspan="3"><input name="archivo" type="file" /></td>
          </tr>';
		  

 $sql="SELECT 
		  hitoproyvisacion.perfil_codigo
		FROM
		  hitoproyvisacion
		WHERE
		  hitoproy_codigo = $hitoproy_codigo AND 
		  hitoproyvisacion.hitoproyvisacion_estado = 0
		ORDER BY
		  hitoproyvisacion_orden ASC
		LIMIT 1";
$perfil=$base6->GetRow($sql);
//print $perfil['perfil_codigo'];
		  

switch($perfilCodigo){
	case 50:
	$sql="SELECT proyecto_gerente FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 60:
	$sql="SELECT proyecto_jefearquitecto FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 70:
	$sql="SELECT proyecto_arquitecto FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 80:
	$sql="SELECT proyecto_jefeestudio FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 90:
	$sql="SELECT proyecto_abogado FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 100:
	$sql="SELECT proyecto_profesional FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	case 110:
	$sql="SELECT proyecto_coordinador FROM proyecto WHERE proyecto_codigo = $id_get";
	$usuario=$base6->GetOne($sql);
	break;
	//case 110:
	//$usuario=$base6->GetOne("SELECT proyecto_profesional FROM proyecto WHERE proyecto_codigo = $id_get");
	//break;
	
}		  
  
 //echo " perfilCodigo $perfilCodigo  perfil ".$perfil['perfil_codigo']." usuario $usuario  nombreUsuario $nombreUsuario";
if($perfilCodigo == $perfil['perfil_codigo']  && $usuario == $nombreUsuario){		  
	
$contenido.='<input type="hidden" value="0" name="estado"  id="estado"/>';
		  
}
else{
$contenido.='<input type="hidden" value="0" name="estado"  id="estado"/>';
}
 		  
 $contenido.='<tr height="25">
                <td align="center" width="100%" colspan="4"><input type="submit" value="Guardar" class="boton" /></td>
				<input name="operacion" type="hidden" value="Guardar" />
				<input name="id_get" type="hidden" value="'.$id_get.'" />				
				<input name="hitoproy_codigo" type="hidden" value="'.$hitoproy_codigo.'" />
                <input name="modulo_codigo" type="hidden" value="'.$modulo_codigo.'" />
	  	  </tr>
	      </form>
          </table>
          </fieldset>';

?>
