<?PHP
$idUsuario=$_SESSION["datos_user"]["personal_idunico"];

if ($idUsuario != 3101){

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$sql="SELECT acceso.*, sistema.sistema_nombre, sistema.sistema_ruta FROM acceso JOIN sistema ON acceso.sistema_codigo = sistema.sistema_codigo WHERE usuario_codigo = '$nombreUsuario'";
$sistemas2= $base->GetArray($sql);

$contenido='<table class="table table-bordered table-striped">';
			foreach($sistemas2 AS $result)
     		{
			
$contenido.='   <tr>	
                        <td><i class="icon-chevron-right"></i>&nbsp;<a href="'.$result['sistema_ruta'].'">'.strtoupper($result['sistema_nombre']).'</a></td>		
			    </tr>';
			}
			
$contenido.='   <tr height="20px">	
                      		<td><i class="icon-chevron-right"></i>&nbsp;<a href="../osticket/upload/">SOPORTE</a></td>	
				</tr>
				<tr height="20px">	
                     		<td><i class="icon-chevron-right"></i>&nbsp;<a href="../guiaTelefonos.php">GUIA TELEFONICA</a></td>	
				</tr>
			</table>';	
}
?>





