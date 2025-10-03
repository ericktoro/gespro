<?php
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
//  INNER JOIN `moduloproy` ON (proyecto.proyecto_codigo = `moduloproy`.proyecto_codigo)
$sql="
SELECT 
          proyecto.proyecto_nombre,
          proyecto.proyecto_codigo
        FROM
          proyecto
          LEFT OUTER JOIN comuna ON (proyecto.proyecto_comunaobra = comuna.comuna_codigo)
          LEFT OUTER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
          INNER JOIN LOGOBR.partidascontrol ON (proyecto.proyecto_codigo = LOGOBR.partidascontrol.proyecto_codigo) 
        WHERE
          proyecto_tipo = 'P'
          AND LOGOBR.partidascontrol.partidacontrol_estado = 1
        GROUP BY proyecto.`proyecto_codigo`
        ORDER BY proyecto.proyecto_nombre
";
$menuProyectos=$base6->Execute($sql);


$sql="
		SELECT 
	  empresa.empresa_nombre,
	  empresa.empresa_codigo
	FROM
	  empresa
	WHERE
	  empresa.empresa_tipo = 1
	GROUP BY empresa.empresa_codigo
	ORDER BY empresa.empresa_nombre
";

$menuConstructora=$base3->Execute($sql);

	
$script_body='onload="traerDetalleProyectos()"';	

$contenido.='
<div class="well">
             <h2>Proyectos</h2>
             <hr>
			<table align="center" width="60%">
			<tr>
			    <td><b>Proyecto :</b></td>
				<td>'.$menuProyectos->GetMenu('proyecto_codigo',$nombre_proyecto,true,'','"id="proyecto""','').'</td>
				<td><b>Constructora :</b></td>
				<td>'.$menuConstructora->GetMenu('empresa_codigo',$nombre_constructora,true,'','"id="empresa""','').'</td>
				<td>
				    <button name="nuevo" class="btn btn-primary" onclick="traerDetalleProyectos()" /><i class="icon-search icon-white"></i>&nbsp;Buscar</button> 
				</td>
			<tr>
			</table>
			<table width="100%" border="0">
			<tr> 
				<td width="100%" ><div id="proyectos"></div></td>
			</tr>
			</table>
</div>		
		';

?>

