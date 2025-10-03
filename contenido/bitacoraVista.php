<?php
//$base6->debug=true;
//$base11->debug=true;
class BitacoraHito extends ADOdb_Active_Record{}
$BitacoraHitoR = new BitacoraHito('bitacorahito');

//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';
//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
//recuperacion de variables
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$numero=$_POST['numero'];
$categoria_codigo=$_POST['categoria_codigo'];
$nombre=$_POST['nombre']; 
$revision=$_POST['revision'];
$start_date=$_POST['start_date'];
$copias_papel=$_POST['copias_papel'];
$copias_digital=$_POST['copias_digital'];
$comentario = $_POST['comentario'];
$hitoproy_porcentaje_avance=$_POST['hitoproy_porcentaje_avance'];
$eventoproy_codigo=$_POST['eventoproy_codigo'];
$digitador_id = $nombreUsuario;
$estado = $_POST["estado"];
$id_get =(isset($_GET['id_get']))? $_GET['id_get']:$_POST['id_get'];
$hitoproy_codigo = (isset($_GET['hitoproy_codigo']))? $_GET['hitoproy_codigo']: $_POST['hitoproy_codigo'];
$modulo_codigo =(isset($_GET['modulo_codigo']))? $_GET['modulo_codigo']: $_POST['modulo_codigo'];

$codigoProyectoRevision=$_COOKIE['Proyecto'];
$fechaActual=date('Y-m-d');
$fechaVisacion=($_POST['fechaVisacion'])?$_POST['fechaVisacion']:$fechaActual=date('Y-m-d');
$fechaVencimientoPromesa=$_POST['fechaVencimientoPromesa'];

$sql="  SELECT * FROM proyecto WHERE proyecto_codigo=$codigoProyectoRevision";
$proyecto= $base6->GetRow($sql);

$sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '21'";
$perfilCodigo=$base->GetOne($sql);

$sql="SELECT m.* ,
  h.hitoproy_codigo,
  h.hito_codigo,
  h.moduloproy_codigo,
  h.hitoproy_nombre,
  h.hitoproy_plazo,
  h.hitoproy_orden,
  h.hitoproy_precede,
  h.hitoproy_relevante,
  h.hitoproy_gesdoc,
  h.perfil_codigo,
  h.hitoproy_estado,
  DATE_FORMAT(h.hitoproy_fecha_inicio_presupuestada,'%d-%m-%Y') hitoproy_fecha_inicio_presupuestada,
  DATE_FORMAT(h.hitoproy_fecha_termino_presupuestada,'%d-%m-%Y') hitoproy_fecha_termino_presupuestada,
  DATE_FORMAT(h.hitoproy_fecha_inicio_real,'%d-%m-%Y') hitoproy_fecha_inicio_real,
  DATE_FORMAT(h.hitoproy_fecha_termino_real,'%d-%m-%Y') hitoproy_fecha_termino_real,
  h.hitoproy_dias_atraso,
  h.hitoproy_porcentaje_avance,
  h.plano_codigo
FROM hitoproy AS h
INNER JOIN moduloproy AS m  ON (h.moduloproy_codigo = m.moduloproy_codigo) WHERE hitoproy_codigo = $hitoproy_codigo"; 
$hitoActual= $base6->GetRow($sql);



if($operacion=="Guardar"){
        $extension= explode(".",$_FILES['archivo']['name']);
	    $extension=$extension[(sizeof($extension)-1)];

		list($string1,$string2) = explode(".",$_FILES['archivo']['name']);
	  
	    $str = "123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		//$nombre_documento = "";
		for($i=0;$i<10;$i++) {
		$nombre_documentoTemp.= substr($str,rand(0,34),1);
		}
	    $nombre_documento =$nombre_documentoTemp.'.'.$extension;
	
		$nombre_archivo =RUTA_DOCUMENTOS_PROYECTOS.$nombre_documento; 


		$tipo_archivo = $_FILES['archivo']['type']; 
		$tamano_archivo = $_FILES['archivo']['size']; 
		//compruebo si las características del archivo son las que deseo 
		if ($_FILES['archivo']['name']){
		 	if (!((strpos($tipo_archivo, "doc") || strpos($tipo_archivo, "pdf") || strpos($tipo_archivo, "xls") || strpos($tipo_archivo, "docx") || strpos($tipo_archivo, "xlsx") 
		       || strpos($tipo_archivo, "ppt") || strpos($tipo_archivo, "pptx") || strpos($tipo_archivo, "txt") || strpos($tipo_archivo, "dwg") 
			   || strpos($tipo_archivo, "jpeg") || strpos($tipo_archivo, "gif") || strpos($tipo_archivo, "png") || strpos($tipo_archivo, "jpg")) && ($tamano_archivo < 20000000))) { 
				//echo $mensaje="La extensión o el tamaño de los archivos no es correcta. ";
				$mensaje="se permiten archivos de 20 MB (2000 KB) máximo."; 
			}else{ 
				if (copy($_FILES['archivo']['tmp_name'], $nombre_archivo)){ 
				 //  echo $mensaje="El archivo ha sido cargado correctamente."; 
				}else{ 
				   $mensaje="Ocurrió algún error al subir el fichero. No pudo guardarse."; 
				} 
			} 
		}

		$BitacoraHitoR = new BitacoraHito('bitacorahito'); 
		$BitacoraHitoR->bitacorahito_fecha=$fechaVisacion.' '.date('H:i:s');	
		$BitacoraHitoR->bitacorahito_comentario=$comentario;	
		$BitacoraHitoR->hitoproy_codigo=$hitoproy_codigo;	
		$BitacoraHitoR->usuario_codigo=$digitador_id;
		$BitacoraHitoR->eventoproy_codigo=$eventoproy_codigo;
		$BitacoraHitoR->bitacorahito_archivo=$nombre_documento;
		$BitacoraHitoR->bitacorahito_fecha_real_accion=date('Y-m-d H:i:s');	
		$BitacoraHitoR->fechaVencimientoPromesa=$fechaVencimientoPromesa;
		$BitacoraHitoR->hitoproy_porcentaje_avance=($hitoproy_porcentaje_avance)? $hitoproy_porcentaje_avance/100: $hitoActual['hitoproy_porcentaje_avance'] ;
		$BitacoraHitoR->save();
		
}
	

///////////////////////////////////// Operaciones ////////////////////////////////////



			$sql="   SELECT b.*,m.* 
					,h.hitoproy_nombre  
					FROM bitacorahito b
			        INNER JOIN hitoproy h ON (b.hitoproy_codigo =h.hitoproy_codigo)
			        INNER JOIN moduloproy AS m  ON (h.moduloproy_codigo = m.moduloproy_codigo)
					WHERE m.proyecto_codigo=$id_get
					GROUP BY b.bitacorahito_codigo
					ORDER BY m.moduloproy_orden,h.hitoproy_orden,b.bitacorahito_fecha DESC";	
			$results= $base6->GetArray($sql);

////////////////////// funciones jquery pagina//////////////////

 $funcionesJquery='
 $j("#fechaVisacion").datepicker(
      { dateFormat: "yy-mm-dd",
        minDate: new Date("'.$hitoPredecesor['termino_realY'].','.($hitoPredecesor['termino_realM']-1).','.$hitoPredecesor['termino_realM'].'"),
        maxDate: "+5Y", 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
        monthNames: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", 
                     "Junio", "Julio", "Agosto", "Septiembre", 
                     "Octubre", "Noviembre", "Diciembre"],
        monthNamesShort: ["Ene", "Feb", "Mar", "Abr",
                          "May", "Jun", "Jul", "Ago", 
                           "Sep", "Oct", "Nov", "Dic"]  
      }); 
      
 	$j("#fechaVencimientoPromesa").datepicker(
      { dateFormat: "yy-mm-dd",
        minDate: "-5y",
        maxDate: "+5Y", 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
        monthNames: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", 
                     "Junio", "Julio", "Agosto", "Septiembre", 
                     "Octubre", "Noviembre", "Diciembre"],
        monthNamesShort: ["Ene", "Feb", "Mar", "Abr",
                          "May", "Jun", "Jul", "Ago", 
                           "Sep", "Oct", "Nov", "Dic"]  
      });      
 	   $j("#gesdocCheck").change(function() { 
      		if(this.checked) $j(".gesdoc").show();
      		else $j(".gesdoc").hide();
       });
';
      

$sql="SELECT hitoproy_nombre,hitoproy_codigo FROM hitoproy AS h 
INNER JOIN moduloproy AS m ON (h.moduloproy_codigo = m.moduloproy_codigo)
WHERE m.proyecto_codigo=$codigoProyectoRevision and hito_codigo!=1 and hitoproy_estado=1 ORDER BY  m.moduloproy_orden,h.hitoproy_orden" ;
$menu_hitos = $base6->Execute($sql);	


/////////////////////////////////////////////////////////////////

///////////////////////////////////// contenido pagina ////////////////////////////////////


$contenido.='<fieldset>
            <legend>Comentario Hito </legend>
           <form id="validacion" name="form1" method="post" action="?go=bitacoraVista"  > 
		   <table width="97%" border="0" cellpadding="1" cellspacing="1" align="center"  >';			
$contenido.='<tr height="25">
					<td>Hito</td>
					<td> '.$menu_hitos->GetMenu('hitoproy_codigo',$hitoproy_codigo,'','','','id="hitoproy_codigo" class="validate-selection"').'</td>
			     	<td></td>
			     	<td></td>
			</tr>';

$contenido.='<tr height="25">	
				<td align="center" width="100%" colspan="4"><textarea rows="4" cols="58" name="comentario" id="bitacora_descripcion" class="required"></textarea></td>
            </tr>';

$contenido.='<tr height="25">	
					<td>Adjuntar Archivo</td>
					<td colspan="3"><input name="archivo" type="file" /></td>
          	 </tr>';

$contenido.='<tr height="25">
				 <td> Fecha Comentario: </td>	
			     <td width="20%"><input name="fechaVisacion" id="fechaVisacion"  value="'.$fechaActual.'" class="required"  onKeyDown="return false"/></td>
			     <td></td>
			     <td></td>
          </tr>';	
 		  
$contenido.='<tr height="25"><td align="center" colspan="4">&nbsp;</td></tr>
			<tr height="25">
                <td align="center" width="100%" colspan="4"><input type="submit" value="Guardar" class="boton" /></td>
				<input name="operacion" type="hidden" value="Guardar" />
				<input name="id_get" type="hidden" value="'.$id_get.'" />				
                <input name="modulo_codigo" type="hidden" value="'.$modulo_codigo.'" />
	  	  </tr>
          </table>
	      </form>          
          ';


$$contenido.='<table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
              <tr height="25">	
					<td align="right" width="100%"><a href="pdfBitacora.php?id_get='.$id_get.'&hitoproy_codigo='.$hitoproy_codigo.'&modulo_codigo='.$modulo_codigo.'"><img src="'. IMAGENES_DIR .'pdf.png" width="23px" height="25px" border="0" /></a></td>
			  </tr>
			 </table>';
$contenido.='
            <table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
              <tr>	
					<th class="th2" align="center" width="14%">Fecha</th>
					<th class="th2" align="center" width="15%">Usuario</th>
					<th class="th2" align="center" width="50%">Hito</th>
					<th class="th2" align="center" width="5%">Porcentaje Avance</th>              		
					<th class="th2" align="center" width="14%">Archivo</th>
			  </tr>';	

$x=0;  
$titulo='';     
foreach($results as $result)
{
		$clase='total1';
	    $extension=explode(".",$result['bitacorahito_archivo']);
		$extension=$extension[(sizeof($extension)-1)];
		$tituloEvento='';
		if ($result['eventoproy_codigo']!=0){
			$sql="SELECT eventoproy_nombre FROM eventoproy WHERE eventoproy_codigo=".$result['eventoproy_codigo'] ." and hitoproy_codigo =".$result['hitoproy_codigo'] ;
			$tituloEvento='<u><b>'.$base6->GetOne($sql).':</b></u>';
		}
		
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
		
		$fecha = new DateTime($result['bitacorahito_fecha']);
   		         
		if ($titulo!=$result['moduloproy_nombre']){
			$titulo=$result['moduloproy_nombre'];
			$contenido.=' <tr>
   				           <th class="th2" align="center" colspan="7"><b>'.$titulo.'</b></th>
						  </tr> ';
		}
		
		if ($tituloHito!=$result['hitoproy_nombre']){
			$tituloHito=$result['hitoproy_nombre'];
			$contenido.=' <tr>
   				           <td class="total" align="left" colspan="7">'.(($result['hitoproy_relevante']==1)? '<b>'.$tituloHito.'</b>':$tituloHito).'</td>
						  </tr> ';
		}
		
   		$contenido.=' <tr>
   				           <td class="'.$clase.'" align="center">'.$fecha->format('d-m-Y') .' </td>
   				           <td class="'.$clase.'" align="left">'.$result['usuario_codigo'] .'</td>
		                   <td align="left" class="'.$clase.'">Comentario: '.$tituloEvento.$result['bitacorahito_comentario'].' </td>
   				           <td class="'.$clase.'" align="center">'.($result['hitoproy_porcentaje_avance']*100).' %</td>
						   <td class="'.$clase.'" align="center">';
		if ( $extension != ""){				   
			$contenido.='	   <a href="../gesproyect/repositorio/'.$result['bitacorahito_archivo'].'" target="_blank"> <img src="'.$icono.'"  border="0" width="20" height="20" /></a>';
		}				   
		$contenido.='	   </td>
		              </tr>';
		$x++;

}
$contenido.='</table></fieldset>';

?>
