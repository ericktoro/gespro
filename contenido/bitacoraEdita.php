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
$numero=$_POST['numero'];
$categoria_codigo=$_POST['categoria_codigo'];
$nombre=$_POST['nombre']; 
$revision=$_POST['revision'];
$start_date=$_POST['start_date'];

$comentario = $_POST['comentario'];
$hitoproy_porcentaje_avance=$_POST['hitoproy_porcentaje_avance'];
$eventoproy_codigo=$_POST['eventoproy_codigo'];
$digitador_id = $nombreUsuario;
$estado = $_POST["estado"];
$id_get =(isset($_GET['id_get']))? $_GET['id_get']:$_POST['id_get'];
$hitoproy_codigo = (isset($_GET['hitoproy_codigo']))? $_GET['hitoproy_codigo']: $_POST['hitoproy_codigo'];
$modulo_codigo =(isset($_GET['modulo_codigo']))? $_GET['modulo_codigo']: $_POST['modulo_codigo'];
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$codigoProyectoRevision=$_COOKIE['Proyecto'];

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
  DATE_FORMAT(h.hitoproy_fecha_termino_real,'%Y-%m-%d') hitoproy_fecha_termino_real2,
  h.hitoproy_dias_atraso,
  h.hitoproy_porcentaje_avance,
  h.plano_codigo
FROM hitoproy AS h
INNER JOIN moduloproy AS m  ON (h.moduloproy_codigo = m.moduloproy_codigo) WHERE hitoproy_codigo = $hitoproy_codigo"; 
$hitoActual= $base6->GetRow($sql);


$fechaActual=$hitoActual['hitoproy_fecha_termino_real2'];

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
   

			
			
				$sql="SELECT 
				'".$hitoPredecesor['hitoproy_fecha_termino_presupuestada']."' hitoproy_fecha_inicio_presupuestada,
				ADDDATE('".$hitoPredecesor['hitoproy_fecha_termino_presupuestada']."','".$hitoActual['hitoproy_plazo']."') hitoproy_fecha_termino_presupuestada,
				'".$hitoPredecesor['hitoproy_fecha_termino_real']."' hitoproy_fecha_inicio_real,
				'$fechaVisacion ".DATE("H:i:s")."' hitoproy_fecha_termino_real,
				(DATEDIFF(ADDDATE('".$hitoPredecesor['hitoproy_fecha_termino_real']."','".$hitoActual['hitoproy_plazo']."'), '$fechaVisacion ".DATE("H:i:s")."' )) hitoproy_dias_atraso";
			
				$calculos= $base6->GetRow($sql);
				
				$HitoR->Load("hitoproy_codigo='$hitoproy_codigo'");
				$HitoR->hitoproy_fecha_inicio_presupuestada=$calculos['hitoproy_fecha_inicio_presupuestada'];
				$HitoR->hitoproy_fecha_termino_presupuestada=$calculos['hitoproy_fecha_termino_presupuestada'];
				$HitoR->hitoproy_fecha_inicio_real=$calculos['hitoproy_fecha_inicio_real'];
				$HitoR->hitoproy_fecha_termino_real=$calculos['hitoproy_fecha_termino_real'];
				$HitoR->hitoproy_dias_atraso=$calculos['hitoproy_dias_atraso'];
				$HitoR->hitoproy_fecha_real_accion=date('Y-m-d H:i:s');
			 	$HitoR->save();
			 	
			 	$sql="SELECT MAX(bitacorahito_codigo) FROM bitacorahito WHERE hitoproy_codigo='$hitoproy_codigo'";
			 	$idBitacora= $base6->GetOne($sql);
			 	
			 	
			 	$BitacoraHitoR->Load("bitacorahito_codigo='$idBitacora'");
				$BitacoraHitoR->bitacorahito_fecha=$fechaVisacion.' '.date('H:i:s');	
				if ($fechaVencimientoPromesa)$BitacoraHitoR->fechaVencimientoPromesa=$fechaVencimientoPromesa;
				$BitacoraHitoR->save();
			 	
		
			$sql=" CALL calculaProyecto3('$codigoProyectoRevision')";
			$results=  $base11->Execute($sql);
			
   			$script_body='onload="refrescarTablaModulo2('.$modulo_codigo.')"';
}



$sql="  SELECT *  FROM bitacorahito b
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
           <form id="validacion" name="form1" method="post" action="?go=bitacoraEdita" enctype="multipart/form-data" > 
		   <table width="97%" border="0" cellpadding="1" cellspacing="1" align="center"  >';			
				
				$contenido.='<tr height="25">
								 <td> Fecha Visación: </td>	
							     <td align="center" width="20%"><input name="fechaVisacion" id="fechaVisacion"  value="'.$fechaActual.'" class="required"/></td>
				          </tr>';	
				
		if ($hitoActual['hito_codigo']==3) {				
				$contenido.='<tr height="25">
								 <td> Fecha Vencimiento: </td>	
							     <td align="center" width="20%"><input name="fechaVencimientoPromesa" id="fechaVencimientoPromesa"  value="'.$fechaVencimientoPromesa.'" class="required"/></td>
							     <td></td>
							     <td></td>
				          </tr>';	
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


?>
