<?
include('lib/config.php');
       
	    session_start();
	    $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	    $proyecto=$_COOKIE['Proyecto'];
 
        header("Pragma: public"); // required
        header("Expires: 0");
        header("Cache-Control: public"); // required for certain browsers
        header("Content-Type: image/png");
        header('Content-Disposition: Attachment;filename=grafico.png');
		readfile(WEB_DIR2.'tmp/'.$nombreUsuario.'.png');
		
		//$fp = fopen(WEB_DIR2.'tmp/'.$nombreUsuario.'.png','-rwxrwxrwx');
		
		//fclose($fp);	
		//unlink($fp);		
		
		
?>

