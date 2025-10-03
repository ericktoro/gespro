<?php
    session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$proyecto=$_COOKIE['Proyecto'];

	$src           = $_POST['src'];
	//print 'pasa'.$src;
	$filename = 'tmp/'.$nombreUsuario.'.png';
	$src     = substr($src, strpos($src, ",") + 1);
	$decoded = base64_decode($src);
	$fp = fopen($filename,'wb');
	fwrite($fp, $decoded);		
	fclose($fp);	
			
	
?>
