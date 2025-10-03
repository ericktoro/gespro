<?php
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql="SELECT 
		  proyecto.proyecto_codigo,
		  proyecto.proyecto_nombre
		FROM
		  `moduloproy`
		  INNER JOIN proyecto ON (`moduloproy`.proyecto_codigo = proyecto.proyecto_codigo)
		GROUP BY proyecto.proyecto_codigo 
		ORDER BY proyecto.proyecto_nombre";
$results=$base6->GetArray($sql);
//print $sql;
$contenido.='
				 
				 <table class="table table-bordered table-striped">
				 ';

foreach($results as $result)
{

$contenido.='<tr height="25">
                   <td><i class="icon-chevron-right"></i>&nbsp;<a href="" onClick="IntroducirCookie('.$result['proyecto_codigo'].')">'.strtoupper($result['proyecto_nombre']).'</a></td>
			 </tr>';

}

$contenido .='</table>';	


?>