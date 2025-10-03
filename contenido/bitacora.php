<?php
//$base6->debug=true;
//$base11->debug=true;
class BitacoraHito extends ADOdb_Active_Record{}
$BitacoraHitoR = new BitacoraHito('bitacorahito');
class Hitos extends ADOdb_Active_Record{}
$HitoR = new Hitos('hitoproy');
class Planos extends ADOdb_Active_Record{}
$PlanoR = new Planos('biblioteca.planos');
class Revisiones extends ADOdb_Active_Record{}
$RevisionR = new Revisiones('biblioteca.revision');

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

$sql="SELECT 
  m.* ,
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
  hitoproy_fecha_inicio_presupuestada,
  hitoproy_fecha_termino_presupuestada,
  hitoproy_fecha_inicio_real,
  hitoproy_fecha_termino_real,
  DATE_FORMAT(h.hitoproy_fecha_termino_real,'%Y') termino_realY,
  DATE_FORMAT(h.hitoproy_fecha_termino_real,'%m') termino_realM,
  DATE_FORMAT(h.hitoproy_fecha_termino_real,'%d') termino_realD,
  h.hitoproy_dias_atraso,
  h.hitoproy_porcentaje_avance,
  h.plano_codigo 
FROM hitoproy AS h
INNER JOIN moduloproy AS m  ON (h.moduloproy_codigo = m.moduloproy_codigo) WHERE proyecto_codigo=$id_get and hito_codigo =". $hitoActual['hitoproy_precede'] ;
$hitoPredecesor= $base6->GetRow($sql);



$sql="	SELECT 
		  `biblioteca`.`categorias`.categoria_nombre,
		  `biblioteca`.`categorias`.categoria_codigo
		FROM
		  `biblioteca`.`categorias` 
		WHERE 
		  `biblioteca`.`categorias`.categoria_tipo = 0
		ORDER BY `biblioteca`.`categorias`.categoria_nombre" ;
		$menu_categorias = $base2->Execute($sql);	

		
switch($hitoActual['moduloproy_orden']){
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
/////////
	

///////////////////////////////////// Operaciones ////////////////////////////////////

// Creacion Usuario
if($operacion=="Guardar"){
   

	/////////////guardar documento gesdoc///////////////////////

	if ($_FILES['archivoGesdoc']['name']){
							$extension= explode(".",$_FILES['archivoGesdoc']['name']);
							$extension=$extension[(sizeof($extension)-1)];
							$tamano_archivo = $_FILES['archivoGesdoc']['size'];
							$tipo_archivo =strtolower(pathinfo($_FILES['archivoGesdoc']['name'], PATHINFO_EXTENSION)); 
							if (($tipo_archivo="doc" || $tipo_archivo="pdf" || $tipo_archivo="xls" || $tipo_archivo="docx" || $tipo_archivo="xlsx" 
			      					 || $tipo_archivo="ppt" || $tipo_archivo="pptx" || $tipo_archivo="txt" || $tipo_archivo="dwg" 
				   				|| $tipo_archivo="jpeg" || $tipo_archivo="gif" || $tipo_archivo="png" || $tipo_archivo="jpg")) { 
	
							list($string1,$string2) = explode(".",$_FILES['archivoGesdoc']['name']);
								  
							$str = "123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
							//$nombre_documento = "";
							for($i=0;$i<10;$i++) {
								$nombre_documentoTemp.= substr($str,rand(0,34),1);
							}
							$nombre_documento2 = date('d-m-Y_H:m:i').$nombre_documentoTemp.'.'.$extension;
								
							$nombre_archivo =RUTA_DOCUMENTOS_PROYECTOS_GESDOC.$nombre_documento2; 
							$nombre_archivo4 =RUTA_DOCUMENTOS_PROYECTOS.$nombre_documento2; 
							
					    
							copy($_FILES['archivoGesdoc']['tmp_name'], $nombre_archivo4); 		
							copy($_FILES['archivoGesdoc']['tmp_name'], $nombre_archivo); 
							
							$PlanoR->proyecto_codigo=$codigoProyectoRevision;	
							$PlanoR->plano_numero=$numero;	
							$PlanoR->categoria_codigo=$categoria_codigo;
							$PlanoR->plano_nombre=$nombre;	
							$PlanoR->plano_tipo=0;
							$PlanoR->plano_usuariotemp=$nombreUsuario;
						 	$PlanoR->save();
						 	$planoCodigo =$PlanoR->LastInsertID($base6,'plano_codigo');
						 		
							$RevisionR->plano_codigo=$planoCodigo;	
							$RevisionR->revision_version=$revision;	
							$RevisionR->revision_fecha=$start_date;
							$RevisionR->revision_numcopiaspapel=$copias_papel;	
							$RevisionR->revision_numcopiasdigital=$copias_digital;
							$RevisionR->revision_usuariotemp=$nombreUsuario;
							$RevisionR->revision_rutadocumento=$nombre_documento2;
							$RevisionR->revision_copiapapel1estado=0;
							$RevisionR->revision_copiapapel2estado=0;
							$RevisionR->revision_copiapapel3estado=0;
							$RevisionR->revision_copiadigitalestado=0;
						 	$RevisionR->save();	
						 	
						 	$BitacoraHitoR->bitacorahito_fecha=$fechaVisacion.' '.date('H:i:s');	
							$BitacoraHitoR->bitacorahito_comentario='Subida Plano';	
							$BitacoraHitoR->hitoproy_codigo=$hitoproy_codigo;	
							$BitacoraHitoR->usuario_codigo=$digitador_id;
							$BitacoraHitoR->eventoproy_codigo=$eventoproy_codigo;
							$BitacoraHitoR->bitacorahito_archivo=$nombre_documento2;
							$BitacoraHitoR->bitacorahito_fecha_real_accion=date('Y-m-d H:i:s');	
							$BitacoraHitoR->fechaVencimientoPromesa=$fechaVencimientoPromesa;
							$BitacoraHitoR->hitoproy_porcentaje_avance=($hitoproy_porcentaje_avance)? $hitoproy_porcentaje_avance/100: $hitoActual['hitoproy_porcentaje_avance'] ;	
							$BitacoraHitoR->save();
		}
		else $mensaje="Ocurrió algún error al subir el fichero. No pudo guardarse."; 	
	}						 	
	////////////////////////////////////
	
				if ($_FILES['archivo']['name']){
					
					        $extension= explode(".",$_FILES['archivo']['name']);
						 $extension=$extension[(sizeof($extension)-1)];
						 $tipo_archivo =strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
						 $tamano_archivo = $_FILES['archivo']['size']; 
						//compruebo si las características del archivo son las que deseo 
						if (($tipo_archivo="doc" || $tipo_archivo="pdf" || $tipo_archivo="xls" || $tipo_archivo="docx" || $tipo_archivo="xlsx" 
			      			     || $tipo_archivo="ppt" || $tipo_archivo="pptx" || $tipo_archivo="txt" || $tipo_archivo="dwg" 
				   		     || $tipo_archivo="jpeg" || $tipo_archivo="gif" || $tipo_archivo="png" || $tipo_archivo="jpg")) { 
																
							list($string1,$string2) = explode(".",$_FILES['archivo']['name']);
						  
						       $str = "123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
							//$nombre_documento = "";
							for($i=0;$i<10;$i++) {
								$nombre_documentoTemp.= substr($str,rand(0,34),1);
							}
						    	$nombre_documento =$nombre_documentoTemp.'.'.$extension;
							$nombre_archivo =RUTA_DOCUMENTOS_PROYECTOS.$nombre_documento; 
					
							copy($_FILES['archivo']['tmp_name'], $nombre_archivo);

						}	
						else{ 
									   $mensaje="Ocurrió algún error al subir el fichero. No pudo guardarse."; 
						} 
				 }
	
			$BitacoraHitoR = new BitacoraHito('bitacorahito'); 
			$BitacoraHitoR->bitacorahito_fecha=$fechaVisacion.' '.date('H:i:s');	
			$BitacoraHitoR->bitacorahito_comentario=$comentario;	
			$BitacoraHitoR->hitoproy_codigo=$hitoproy_codigo;	
			$BitacoraHitoR->usuario_codigo=$digitador_id;
			$BitacoraHitoR->eventoproy_codigo=$eventoproy_codigo;
			if ($_FILES['archivo']['name']) $BitacoraHitoR->bitacorahito_archivo=$nombre_documento;
			$BitacoraHitoR->bitacorahito_fecha_real_accion=date('Y-m-d H:i:s');	
			$BitacoraHitoR->fechaVencimientoPromesa=$fechaVencimientoPromesa;
			$BitacoraHitoR->hitoproy_porcentaje_avance=($hitoproy_porcentaje_avance)? $hitoproy_porcentaje_avance/100: $hitoActual['hitoproy_porcentaje_avance'] ;
			$BitacoraHitoR->save();
	
			
			$HitoR->Load("hitoproy_codigo='$hitoproy_codigo'");
			
			////Correos //////////
			
			
							$headers= "MIME-Version: 1.0\r\n"; 
							$headers.= "Content-type: text/html; charset=iso-8859-1\r\n"; 
							$headers.= "From: Sistema Gespro  <robot@maestra.cl>\r\n";
							 	
						//echo ($hitoproy_porcentaje_avance/100).'-'. $HitoR->hitoproy_porcentaje_avance. '--'. $HitoR->hitoproy_relevante;	
						//If (($hitoproy_porcentaje_avance/100)> $HitoR->hitoproy_porcentaje_avance /*&& $HitoR->hitoproy_relevante==1 */){
							$asunto="Avance hito relevante";
							$cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
										 <html xmlns="http://www.w3.org/1999/xhtml">
											 <head>
											 <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
											 <title>'.$asunto.'</title>
											 </head>
											 <body><center>Le informamos que el siguiente hito presenta avances:<br><br>
										 <div STYLE="width:800px">';
						    $documento=($nombre_documento!='')? '<a href="http://www.maestra.cl/gesproyect2/repositorio/'.$nombre_documento.'" target="_blank">Documento</a>' :'&nbsp;'; 
						    	
						    $cuerpo.='<table width="100%" border="1" cellspacing="0" cellpadding="0">
										  <tr bgcolor="#878988">
											 <th width="5%">Fecha</th>
										     <th width="20%" height="10">Proyecto</th>
											 <th width="20%">Hito</th>
											 <th width="5%">Avance</th>
											 <th width="10%">Responsable</th>
											 <th width="30%">Comentario</th>
											 <th width="10%">Documento</th>
										  </tr>
										  <tr height="25px">
											 <td >'.$fechaVisacion.'</td> 
										     <td >'.$proyecto['proyecto_nombre'].'</td>
											 <td >'.$HitoR->hitoproy_nombre.'</td>
											 <td >'.($HitoR->hitoproy_porcentaje_avance*100).'</td>
											 <td >'.$digitador_id.'</td>
											 <td >'.$comentario.'</td>
											 <td >'.$documento.'</td>
									 	  </tr>'; 
												 
							$cuerpo.='</table>
								      </body>
								      </html>';
							
							$sql="SELECT GROUP_CONCAT(mailHitoRelevante_correo) mail FROM mailHitoRelevante";
							$mails=$base6->GetOne($sql);
							
							mail($mails,$asunto,$cuerpo,$headers);
						//}
			
						
						
						
			///////////////////////
			
			
			
			
			
			
			if ($hitoproy_porcentaje_avance==100){
				$sql="SELECT 
				'".$hitoPredecesor['hitoproy_fecha_termino_presupuestada']."' hitoproy_fecha_inicio_presupuestada,
				ADDDATE('".$hitoPredecesor['hitoproy_fecha_termino_presupuestada']."','".$hitoActual['hitoproy_plazo']."') hitoproy_fecha_termino_presupuestada,
				'".$hitoPredecesor['hitoproy_fecha_termino_real']."' hitoproy_fecha_inicio_real,
				'$fechaVisacion ".DATE("H:i:s")."' hitoproy_fecha_termino_real,
				(DATEDIFF(ADDDATE('".$hitoPredecesor['hitoproy_fecha_termino_real']."','".$hitoActual['hitoproy_plazo']."'), '$fechaVisacion ".DATE("H:i:s")."' )) hitoproy_dias_atraso";
			
				$calculos= $base6->GetRow($sql);
				
				$HitoR->hitoproy_estado=1;
				$HitoR->hitoproy_fecha_inicio_presupuestada=$calculos['hitoproy_fecha_inicio_presupuestada'];
				$HitoR->hitoproy_fecha_termino_presupuestada=$calculos['hitoproy_fecha_termino_presupuestada'];
				$HitoR->hitoproy_fecha_inicio_real=$calculos['hitoproy_fecha_inicio_real'];
				$HitoR->hitoproy_fecha_termino_real=$calculos['hitoproy_fecha_termino_real'];
				$HitoR->hitoproy_dias_atraso=$calculos['hitoproy_dias_atraso'];
			}
			if($hitoproy_porcentaje_avance)$HitoR->hitoproy_porcentaje_avance=$hitoproy_porcentaje_avance/100;
			if($planoCodigo) $HitoR->plano_codigo=$planoCodigo;
			$HitoR->hitoproy_fecha_real_accion=date('Y-m-d H:i:s');
		 	$HitoR->save();
		
			$sql=" CALL calculaProyecto3('$codigoProyectoRevision')";
			$results=  $base11->Execute($sql);
			

			
			
/* ENVIA CORRREO AL QUE VIENE DESPUES			
			If ($hitoproy_porcentaje_avance==100 ){
				$sql="SELECT * FROM calculoProyecto WHERE estado_hito_anterior=1 AND hitoproy_estado=0 AND proyecto_codigo=$codigoProyectoRevision"; 
				$hitosComienzan=$base6->GetArray($sql);
				foreach ($hitosComienzan as $hito){
							$asunto="Comienzo hito";
							$cuerpo='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
										 <html xmlns="http://www.w3.org/1999/xhtml">
											 <head>
											 <meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
											 <title>'.$asunto.'</title>
											 </head>
											 <body><center>Le informamos que debe revisar el siguiente hito:<br><br>
										 <div STYLE="width:800px">';
						    $cuerpo.='<table width="100%" border="1" cellspacing="0" cellpadding="0">
										  <tr bgcolor="#878988">
											 <th width="40%" height="10">Proyecto</th>
											 <th width="30%">Hito</th>
										  </tr>
										  <tr height="25px">
											 <td >'.$proyecto['proyecto_nombre'].'</td>
											 <td >'.$hito['hitoproy_nombre'].'</td>
									 	  </tr>'; 
												 
							$cuerpo.='</table>
								      </body>
								      </html>';
							
							switch($hitoActual['moduloproy_orden']){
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
							$sql="SELECT r.personal_email FROM remuneracion.personal r WHERE r.personal_usuariosistema='$usuarioVisador'";
							$mails=$base6->GetOne($sql);
							mail($mails,$asunto,$cuerpo,$headers);
				}		
			}
*/	
			$sql="SELECT evento_codigo FROM eventoproy WHERE eventoproy_codigo=".$eventoproy_codigo." and hitoproy_codigo =".$hitoproy_codigo ;
			$evento_codigo=$base6->GetOne($sql);
			
			if ($evento_codigo==8){
				$sql="UPDATE proyecto SET proyecto_estado_gespro=1 WHERE proyecto_codigo=".$codigoProyectoRevision;
				$base6->Execute($sql);
				setcookie("Proyecto", "", time() - 3600, "/");
				$script_body='onload="refrescarTablaModulo3('.$modulo_codigo.')"'; 
			}
			else  $script_body='onload="refrescarTablaModulo2('.$modulo_codigo.')"';
}



			$sql="  SELECT b.*,m.* 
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
      
$sql="SELECT eventoproy_nombre, eventoproy_codigo FROM eventoproy WHERE hitoproy_codigo =$hitoproy_codigo" ;
$sql.=" AND eventoproy_codigo NOT IN (SELECT eventoproy_codigo FROM bitacorahito WHERE hitoproy_codigo =$hitoproy_codigo)" ;
$menu_eventos = $base6->Execute($sql);	

if ($hitoActual['hito_codigo']==3) {
		$sql="SELECT b.fechaVencimientoPromesa FROM  hitoproy AS hp
		INNER JOIN hito AS h ON (hp.hito_codigo = h.hito_codigo)
		INNER JOIN bitacorahito AS b ON (b.hitoproy_codigo = hp.hitoproy_codigo)
		INNER JOIN moduloproy m ON (hp.moduloproy_codigo = m.moduloproy_codigo)
		WHERE h.hito_codigo=3 AND  m.proyecto_codigo=$id_get ORDER BY b.bitacorahito_codigo DESC";
		$fechaVencimientoPromesa=$base6->GetOne($sql);
}
/////////////////////////////////////////////////////////////////

///////////////////////////////////// contenido pagina ////////////////////////////////////

$contenido.='<fieldset>
            <legend>Bitacora Hito '.$hitoActual['hitoproy_nombre'].'</legend>
           <form id="validacion" name="form1" method="post" action="?go=bitacora" enctype="multipart/form-data" > 
		   <table width="97%" border="0" cellpadding="1" cellspacing="1" align="center"  >';			
$contenido.='<tr height="25">
					<td> Evento: </td>
					<td align="left" colspan="3"> '.$menu_eventos->GetMenu('eventoproy_codigo',$eventoproy_codigo,'0:Observacion','','','id="evento_codigo" class="validate-selection"').'</td>
			</tr>';

$contenido.='<tr height="25">	
			<td align="center" width="100%" colspan="4"><textarea rows="4" cols="58" name="comentario" id="bitacora_descripcion" class="required"></textarea></td>
          </tr>';

$contenido.='<tr height="25">	
			<td>Adjuntar Archivo</td>
			<td colspan="3"><input name="archivo" type="file" /></td>
          </tr>';


if($usuarioVisador==$nombreUsuario && $hitoPredecesor['hitoproy_estado']==1 ){
				$comienzo=$hitoActual['hitoproy_porcentaje_avance']*100;
				for ($i = ($comienzo); $i <= 99; $i++) {
					$porcentajes.="<option value='".$i."'>$i %</option>";
				}
				if ($hitoActual['plano_codigo']!='' || $hitoActual['hitoproy_gesdoc']==0 ) $porcentajes.="<option value='100'>100 %</option>";
	
				
				
				$contenido.='<tr height="25">
								 <td> Fecha Visación: </td>	
							     <td align="center" width="20%"><input name="fechaVisacion" id="fechaVisacion"  value="'.$fechaActual.'" class="required"  onKeyDown="return false"/></td>
							     <td> Porcentaje Avance: </td>
							     <td align="center" width="20%"><select name="hitoproy_porcentaje_avance" >
							     								'.$porcentajes.'
																</select>
								</td>
				          </tr>';	
				
		if ($hitoActual['hito_codigo']==3) {				
				$contenido.='<tr height="25">
								 <td> Fecha Vencimiento: </td>	
							     <td align="center" width="20%"><input name="fechaVencimientoPromesa" id="fechaVencimientoPromesa"  value="'.$fechaVencimientoPromesa.'" class="required"/></td>
							     <td></td>
							     <td></td>
				          </tr>';	
		}		


		
		
		
		if( $hitoActual['hitoproy_gesdoc']==1 && $hitoActual['plano_codigo']=='' ){				
				$contenido.='
							<tr height="25"  ><td colspan="4">Guardar Plano <input name="gesdoc" id="gesdocCheck" type="checkbox" value="" checked /></td></tr>
							<tr height="25" class="gesdoc"><td align="center" colspan="4">Gesdoc</td></tr>
							<tr height="25" class="gesdoc"><td align="center" colspan="4">&nbsp;</td></tr>
				';
				
				$contenido.='	<tr height="25" class="gesdoc" >
									<td> Codigo: </td>
									<td> <input type="text" name="numero" class="required"></td>
									<td> Categoria: </td>
									<td> '.$menu_categorias->GetMenu('categoria_codigo',$categoria_nombre,true,'','','id="categoria_codigo" class="validate-selection"').'</td>
								</tr>';
						
				$contenido.='	<tr height="25" class="gesdoc">
									<td> Nombre del Plano y contenido: </td>
									<td><input type="text" name="nombre" class="required"></td>
								    <td> Revision: </td>
									<td><input type="text" onKeyDown="return false" name="revision" value="0"></td>
								</tr>';
								
				$contenido.='	<tr height="25" class="gesdoc">
									<td> Fecha: </td>
									<td><input name="start_date" id="start_date"  value="'.$fechaActual.'" class="required"/></td>
								    <td> N° Copias Papel: </td>
									<td><input type="text" name="copias_papel" value="3" onKeyDown="return false" ></td>
								</tr>';
								
				$contenido.='	<tr height="25" class="gesdoc">
									<td> N° Copias Digital: </td>
									<td><input type="text" name="copias_digital" value="1" onKeyDown="return false"></td>
								    <td> Adjuntar Archivo: </td>
									<td><input name="archivoGesdoc" type="file" onKeyDown="return false" class="required /></td>
								</tr>
								</div>
								'; 
		}
}	

		  

 		  
$contenido.='<tr height="25"><td align="center" colspan="4">&nbsp;</td></tr>
			<tr height="25">
                <td align="center" width="100%" colspan="4"><input type="submit" value="Guardar" class="boton" /></td>
				<input name="operacion" type="hidden" value="Guardar" />
				<input name="id_get" type="hidden" value="'.$id_get.'" />				
				<input name="hitoproy_codigo" type="hidden" value="'.$hitoproy_codigo.'" />
                <input name="modulo_codigo" type="hidden" value="'.$modulo_codigo.'" />
	  	  </tr>
          </table>
	      </form>          
          ';

$contenido.='<table width="97%" border="0" cellpadding="1" cellspacing="1" align="center">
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
			$contenido.='	   <a href="../gesproyect2/repositorio/'.$result['bitacorahito_archivo'].'" target="_blank"> <img src="'.$icono.'"  border="0" width="20" height="20" /></a>';
		}				   
		$contenido.='	   </td>
		              </tr>';
		$x++;

}
$contenido.='</table></fieldset>';

?>
