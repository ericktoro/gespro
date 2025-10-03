<?
   // Librerias necesarias

	include("lib/config.php");
	// Contenidos
	$contents = array('cartaGanttImagen'=>'cartaGanttImagen.php','mailPendientes'=>'mailPendientes.php');					 
					 
					  
	//rescate del contenido solicitado 
	$go=$_GET['go'];
	
	//si el contenido pedido no existe lo derivo al home
	if (!$go) $go = "home";
	$cambioPass=$base->GetOne("SELECT usuario_passw FROM usuario WHERE usuario_id=".$_SESSION["datos_user"]["usuario_id"]);
	//print $cambioPass;
	if ($cambioPass == 1) $go = "cambioPassword";
	// Incluye contenidos para el template.
	include("contenido/".$contents[$go]);
	//include("contenido/logaba/".$contents_aba[$go]);

	
	
	//carga del template  con el contenido correspondiente
	
	
	
	//CONTENIDOS WEB
	$smarty->assign( "contenido", $contenido);
	$smarty->display('PrincipalL.tpl');
?>