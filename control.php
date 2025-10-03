<?
include("lib/config.php");
//Sentencia SQL para buscar un usuario con esos datos
$usuario=$_GET['usuario'];
$contrasena=$_GET['contrasena']; 
/*
//Ejecuto la sentencia
$rs =$base3->Execute("SELECT * FROM usuario WHERE usuario_codigo = '$usuario' AND usuario_clave = '$contrasena' ");

if ($rs->RecordCount()!=0){
    $datos_user = array();
	$datos_user =$rs->FetchRow();
	$datos_user["autentificado"]="SI";
	$proyecto["codigoProyectoRevision"]="";
    session_start();
	session_register("datos_user");
	session_register("proyecto");
    header ("Location: administrador.php");
}else {
    //si no existe le mando otra vez a la portada
    header("Location: index.php?errorusuario=si");
}
             
			 
			 */
			 
			 
	///////////////////// QUERY PARA TRAER EL PERFIL DEL SISTEMA
	
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '18'";
	 $perfilCodigo=$base->GetOne($sql);		 
	 $_SESSION["datos_user"]["personal_usuariosistema"];	 
			 
	///////////////////////////////////////////////////////////////////		 
?>