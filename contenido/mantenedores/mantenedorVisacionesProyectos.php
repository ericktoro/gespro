<?PHP
//$base->debug= true;

	 if (isset($_GET["id_get"]))
     {
          $id_get = $_GET["id_get"];
     }
	 else { $id_get = $_POST["hitoproy_codigo"]; }




//$base6->debug=true;
///class Hitos extends ADOdb_Active_Record{}
//$HitoR = new Hitos('GESPRO.hitoproyvisacion');


///////////////////////////////////// Operaciones ////////////////////////////////////

$hitoproy_codigo=$_POST['hitoproy_codigo'];

$activo1=$_POST['activo1']; 
$activo2=$_POST['activo2'];
$activo3=$_POST['activo3'];
$activo4=$_POST['activo4'];
$activo5=$_POST['activo5'];
$activo6=$_POST['activo6'];
$activo7=$_POST['activo7'];

$plazo1=$_POST['plazo1'];
$plazo2=$_POST['plazo2'];
$plazo3=$_POST['plazo3'];
$plazo4=$_POST['plazo4'];
$plazo5=$_POST['plazo5'];
$plazo6=$_POST['plazo6'];
$plazo7=$_POST['plazo7'];

$perfil_codigo1=$_POST['perfil_codigo1'];
$perfil_codigo2=$_POST['perfil_codigo2'];
$perfil_codigo3=$_POST['perfil_codigo3'];
$perfil_codigo4=$_POST['perfil_codigo4'];
$perfil_codigo5=$_POST['perfil_codigo5'];
$perfil_codigo6=$_POST['perfil_codigo6'];
$perfil_codigo7=$_POST['perfil_codigo7'];

// Creacion Usuario
if($hitoproy_codigo > 0 || $hitoproy_codigo != ''){

				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 1";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 2";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 3";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 4";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 5";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 6";
				$base6->Execute($sql);
				$sql="DELETE FROM hitoproyvisacion WHERE hitoproyvisacion.hitoproy_codigo = $hitoproy_codigo AND hitoproyvisacion_orden = 7";
				$base6->Execute($sql);
				
				if($activo1 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (1, ".$plazo1.", ".$hitoproy_codigo.", ".$perfil_codigo1.")"; 
				          $base6->Execute($sql);
				}
				if($activo2 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (2, ".$plazo2.", ".$hitoproy_codigo.", ".$perfil_codigo2.")"; 
				          $base6->Execute($sql);
				}
				if($activo3 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (3, ".$plazo3.", ".$hitoproy_codigo.", ".$perfil_codigo3.")"; 
				          $base6->Execute($sql);
				}
				if($activo4 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (4, ".$plazo4.", ".$hitoproy_codigo.", ".$perfil_codigo4.")"; 
				          $base6->Execute($sql);
				}
				if($activo5 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (5, ".$plazo5.", ".$hitoproy_codigo.", ".$perfil_codigo5.")"; 
				          $base6->Execute($sql);
				}
				if($activo6 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (6, ".$plazo6.", ".$hitoproy_codigo.", ".$perfil_codigo6.")"; 
				          $base6->Execute($sql);
				}
				if($activo7 == 1){ 
				          $sql="INSERT INTO hitoproyvisacion (hitoproyvisacion_orden, hitoproyvisacion_plazo, hitoproy_codigo, perfil_codigo) VALUES (7, ".$plazo7.", ".$hitoproy_codigo.", ".$perfil_codigo7.")"; 
				          $base6->Execute($sql);
				}
     //header("Location: ?go=mantenedorHitos");
}

/////////////////////////////////////////////////////////////////////////////////////

$sql="  SELECT 
		  perfil.perfil_nombre,
		  perfil.perfil_codigo
		FROM
		  hitoproyvisacion
		  INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo)
		WHERE
		  hitoproyvisacion.hitoproy_codigo = $id_get";
$resultado= $base6->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base6->GetArray($sql);	


$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil1=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 1";
$perfil_nombre1=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil2=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 2";
$perfil_nombre2=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil3=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 3";
$perfil_nombre3=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil4=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 4";
$perfil_nombre4=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil5=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 5";
$perfil_nombre5=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil6=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 6";
$perfil_nombre6=$base6->GetOne($sql);

$sql="SELECT perfil_nombre, perfil_codigo FROM perfil WHERE perfil_codigo > 40";
$menu_Perfil7=$base6->Execute($sql);

$sql="  SELECT perfil.perfil_nombre, perfil.perfil_codigo 
        FROM hitoproyvisacion INNER JOIN perfil ON (hitoproyvisacion.perfil_codigo = perfil.perfil_codigo) 
        WHERE hitoproyvisacion.hitoproy_codigo = $id_get AND hitoproyvisacion.hitoproyvisacion_orden = 7";
$perfil_nombre7=$base6->GetOne($sql);




$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 1";
$activo_1=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 2";
$activo_2=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 3";
$activo_3=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 4";
$activo_4=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 5";
$activo_5=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 6";
$activo_6=$base6->GetOne($sql);

$sql="  SELECT hitoproyvisacion_orden FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 7";
$activo_7=$base6->GetOne($sql);

$menu_activo1='<select name="activo1">
				 <option value="0">NO</option>
				 <option value="1"'; if($activo_1 == 1){ $menu_activo1.=' selected="selected" '; } $menu_activo1.='>SI</option>
			  </select>';
			  
$menu_activo2='<select name="activo2">                 
				 <option value="0">NO</option>
				 <option value="1"'; if($activo_2 == 2){ $menu_activo2.=' selected="selected" '; } $menu_activo2.='>SI</option>
			  </select>';
			  
$menu_activo3='<select name="activo3">
                 <option value="0">NO</option>
                 <option value="1"'; if($activo_3 == 3){ $menu_activo3.=' selected="selected" '; } $menu_activo3.='>SI</option>
			  </select>';
			  
$menu_activo4='<select name="activo4">
				 <option value="0">NO</option>
                 <option value="1"'; if($activo_4 == 4){ $menu_activo4.=' selected="selected" '; } $menu_activo4.='>SI</option>
			  </select>';
			  
$menu_activo5='<select name="activo5">
				 <option value="0">NO</option>
                 <option value="1"'; if($activo_5 == 5){ $menu_activo5.=' selected="selected" '; } $menu_activo5.='>SI</option>
			  </select>';
			  
$menu_activo6='<select name="activo6">
				 <option value="0">NO</option>
                 <option value="1"'; if($activo_6 == 6){ $menu_activo6.=' selected="selected" '; } $menu_activo6.='>SI</option>
			  </select>';
			  
$menu_activo7='<select name="activo7">
				 <option value="0">NO</option>
                 <option value="1"'; if($activo_7 == 7){ $menu_activo7.=' selected="selected" '; } $menu_activo7.='>SI</option>
			  </select>';			  


$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 1";
$plazo_1=$base6->GetOne($sql);
if($plazo_1 < 0) $plazo_1 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 2";
$plazo_2=$base6->GetOne($sql);
if($plazo_2 < 0) $plazo_2 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 3";
$plazo_3=$base6->GetOne($sql);
if($plazo_3 < 0) $plazo_3 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 4";
$plazo_4=$base6->GetOne($sql);
if($plazo_4 < 0) $plazo_4 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 5";
$plazo_5=$base6->GetOne($sql);
if($plazo_5 < 0) $plazo_5 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 6";
$plazo_6=$base6->GetOne($sql);
if($plazo_6 < 0) $plazo_6 = 1;

$sql="  SELECT hitoproyvisacion_plazo FROM hitoproyvisacion WHERE hitoproy_codigo = $id_get AND hitoproyvisacion_orden = 7";
$plazo_7=$base6->GetOne($sql);
if($plazo_7 < 0) $plazo_7 = 1;

			 			 
$contenido.='<center>
               <fieldset>
               <legend>Visaciones Asignadas</legend>
			   <table width="97%" cellpadding="0" cellspacing="0" >
			   <form name="form1" method="post" action="administrador_ventanas.php?go=mantenedorVisacionesProyectos" >
			   <tr>
				  <td width="25%"><input type="hidden" name="hitoproy_codigo" value="'.$id_get.'"> </td>
				  <td width="22%" align="center">Incluye</td>
				  <td width="10%" align="center">Plazo </td>
				  <td width="33%" align="center">Perfil</td>
			   </tr>
               <tr>
				  <td align="left">Solicitud </td>
				  <td align="center">'.$menu_activo1.'</td>
				  <td align="center"><input type="input" name="plazo1" value="'.$plazo_1.'" size="1"></td>
				  <td align="center">'.$menu_Perfil1->GetMenu('perfil_codigo1',$perfil_nombre1,true,'','','id="perfil_codigo1"').'</td>
			   </tr>
			   <tr>
                  <td align="left">Asignación </td>
				  <td align="center">'.$menu_activo2.'</td>
				  <td align="center"><input type="input" name="plazo2" value="'.$plazo_2.'" size="1"></td>
				  <td align="center">'.$menu_Perfil2->GetMenu('perfil_codigo2',$perfil_nombre2,true,'','','id="perfil_codigo2"').'</td>
			   </tr>
			   <tr>
				  <td align="left">Generación </td>
				  <td align="center">'.$menu_activo3.'</td>
				  <td align="center"><input type="input" name="plazo3" value="'.$plazo_3.'" size="1"></td>
				  <td align="center">'.$menu_Perfil3->GetMenu('perfil_codigo3',$perfil_nombre3,true,'','','id="perfil_codigo3"').'</td>
			   </tr>
			   <tr>
				  <td align="left">Aprobación </td>
				  <td align="center">'.$menu_activo4.'</td>
				  <td align="center"><input type="input" name="plazo4" value="'.$plazo_4.'" size="1"></td>
				  <td align="center">'.$menu_Perfil4->GetMenu('perfil_codigo4',$perfil_nombre4,true,'','','id="perfil_codigo4"').'</td>
			   </tr>
			   <tr>
				  <td align="left">Aprobación </td>
				  <td align="center">'.$menu_activo5.'</td>
				  <td align="center"><input type="input" name="plazo5" value="'.$plazo_5.'" size="1"></td>
				  <td align="center">'.$menu_Perfil5->GetMenu('perfil_codigo5',$perfil_nombre5,true,'','','id="perfil_codigo5"').'</td>
			   </tr>
			   <tr>
				  <td align="left">Aprobación </td>
				  <td align="center">'.$menu_activo6.'</td>
				  <td align="center"><input type="input" name="plazo6" value="'.$plazo_6.'" size="1"></td>
				  <td align="center">'.$menu_Perfil6->GetMenu('perfil_codigo6',$perfil_nombre6,true,'','','id="perfil_codigo6"').'</td>
			   </tr>
			   <tr>
				  <td align="left">Firma o Inscribe </td>
				  <td align="center">'.$menu_activo7.'</td>
				  <td align="center"><input type="input" name="plazo7" value="'.$plazo_7.'" size="1"></td>
				  <td align="center">'.$menu_Perfil7->GetMenu('perfil_codigo7',$perfil_nombre7,true,'','','id="perfil_codigo7"').'</td>
			   </tr>
			   <tr>
				  <td colspan="4" align="center">&nbsp;</td>
			   </tr>
			   <tr>
				  <td colspan="4" align="center"><input type="submit" name="option2" value="Guardar" class="boton"></td>
			   </tr>';
   


$contenido .='</form>
              </table>
              </fieldset>';	

?>