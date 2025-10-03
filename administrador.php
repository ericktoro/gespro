<?
//Inicio la sesi?
session_start();
//COMPRUEBA QUE EL USUARIO ESTA AUTENTIFICADO
//echo "output:".$_SESSION["data_usuario"]["usuario"] ;
if ($_SESSION["datos_user"]["autentificado"] != "SI") {
 	//si no existe, envio a la p?ina de autentificacion
 	header("Location: salir.php");
	//ademas salgo de este script
	exit();
}

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];



if (isset($_POST['codigoProyectoRevision'])){
	$codigoProyectoRevision=$_POST['codigoProyectoRevision'];
	session_register("codigoProyectoRevision");
}

$codigoProyectoRevision=$_SESSION["codigoProyectoRevision"];



   // Librerias necesarias

	include("lib/config.php");
	
$sql="SELECT personal_session FROM personal WHERE personal_usuariosistema = '".$_SESSION["datos_user"]["personal_usuariosistema"]."'";
$idSes=$base3->GetOne($sql);
//print $sql;

if($_SESSION['id']['duplicado'] != $idSes){
		
	header("Location: salir.php");
	//ademas salgo de este script
	exit();
	
}	
	
	// Contenidos
	$contents = array('home'=>'home.php',
	                  'cambioPassword'=>'cambioPassword.php',
					  'usuarios'=>'usuarios.php',
					  'operacionUsuario'=>'operacionUsuario.php',
					  'menus'=>'menus.php',
					  'operacionMenus'=>'operacionMenus.php',
					  'subMenus'=>'subMenus.php',
					  'operacionSubMenus'=>'operacionSubMenus.php',
					  'permisos'=>'permisos.php',

					  'control'=>'control.php',
					  'controlDetalle'=>'controlDetalle.php',
					  'cartaGantt'=>'cartaGantt.php',
					  'cartaGanttImagen'=>'cartaGanttImagen.php',
 				      
					  'fiscalia'=>'fiscalia.php',
	 				  'arquitecturaIngenieria'=>'arquitecturaIngenieria.php',
					  'administracionFinanzas'=>'administracionFinanzas.php',
					  
					  'proyectos'=>'mantenedores/proyectos.php',
					  'operacionMantenedorProyectos'=>'mantenedores/operacionMantenedorProyectos.php',
					  'mantenedorModulos'=>'mantenedores/mantenedorModulos.php',
					  'operacionMantenedorModulos'=>'mantenedores/operacionMantenedorModulos.php',
					  'mantenedorHitos'=>'mantenedores/mantenedorHitos.php',
					  'operacionMantenedorHitos'=>'mantenedores/operacionMantenedorHitos.php',
					  'plantillaProyectos'=>'mantenedores/plantillaProyectos.php',
					  'operacionPrecedeHitos'=>'mantenedores/operacionPrecedeHitos.php',
					  'mantencionHitosProyectos'=>'mantenedores/mantencionHitosProyectos.php',
					  'terrenos'=>'mantenedores/terrenos.php',
					  'mantenedorTerrenos'=>'mantenedores/mantenedorTerrenos.php',
					  'actualizarTerrenos'=>'mantenedores/modificarTerreno.php',
					  'mantenedorProyectos'=>'mantenedores/mantenedorProyectos.php',
					  'actualizarProyecto'=>'mantenedores/modificarProyecto.php',
					  'graficos'=>'mantenedores/graficos.php',
					  'mapa'=>'mantenedores/pruebaMapa.php',
					  'curvasDeAvance'=>'mantenedores/curvasDeAvance.php',
					  
					  
					  'misPendientes'=>'misPendientes.php',
					  'linkGestionDocumentos'=>'linkGestionDocumentos.php'
					
					  
					  );					 
					 
					  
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

	//incluye menus para el usuario 
	include("contenido/menu.php");
	
	//incluye obras de acceso
	//include("contenido/listadoObras.php");
	
	//incluye accesos sistemas 
	//include("contenido/accesoSistemas.php");
	
	$fecha= date("d-m-Y H:i:s");	
	$nombre= $_SESSION["datos_user"]["personal_usuariosistema"];
	$ape_pat= $_SESSION['datos_user']['usuario_email'];
	$nom_niv= $_SESSION['datos_user']['perfil_nombre'];
	
	$sql="SELECT proyecto_nombre, proyecto_codigo FROM proyecto";
	$menu_Proyeto=$base6->Execute($sql);
	
	$sql="SELECT proyecto_nombre FROM proyecto 
		  WHERE proyecto_codigo = '".$_COOKIE['Proyecto']."'";
	$obra=$base6->GetOne($sql);
	
	//carga del template  con el contenido correspondiente
	
	$sql="SELECT 
	      CONCAT(
		  `remuneracion`.`personal`.personal_nombre,' ',
		  `remuneracion`.`personal`.personal_apaterno)
		FROM
		  `remuneracion`.`personal`
		WHERE
		  `remuneracion`.`personal`.personal_usuariosistema = '$nombreUsuario'";
     $nombre= $base3->GetOne($sql);  
	
	
	
	
	$smarty->assign( "fecha", $fecha);
	$smarty->assign( "nombre", $nombre);
	$smarty->assign( "ape_pat", $ape_pat);
	$smarty->assign( "ape_mat", $ape_mat);
	$smarty->assign( "nom_niv", $nom_niv);
	$smarty->assign( "IMAGENES_DIR", IMAGENES_DIR);
	$smarty->assign( "logo", LOGO);
	$smarty->assign( "titulo_web", TITULO_WEB);
	$smarty->assign( "script_body",$script_body);
	//IMAGENES
	$smarty->assign( "logo_usuario", LOGO_USUARIO);
	$smarty->assign( "logo_hora", LOGO_HORA);
	$smarty->assign( "logo_chat_priv", LOGO_CHAT_PRIV);
	$smarty->assign( "logo_chat", LOGO_CHAT);
	$smarty->assign( "acceso_sistemas", ACCESO_SISTEMAS);
	$smarty->assign( "logo_pollo", LOGO_POLLO);
	$smarty->assign( "logo_fondosup", LOGO_FONDOSUP);
	$smarty->assign( "logo_home", LOGO_HOME);
	$smarty->assign( "logo_salir", LOGO_SALIR);
	$smarty->assign( "logo_intranet", LOGO_INTRANET);
	$smarty->assign( "logo_titulo", LOGO_TITULO);
	$smarty->assign( "logo_obra", LOGO_OBRA);
	
	
	
	//CONTENIDOS WEB
	$smarty->assign( "contenido", $contenido);
	$smarty->assign( "obras_listado",$obras_listado);
	$smarty->assign( "obra", $obra);
	$smarty->assign( "cod_proyecto", $_COOKIE['Proyecto']);
	$smarty->assign( "imagen_link", IMAGEN_LINK);
	$smarty->assign( "funcionesJquery", $funcionesJquery);
	$smarty->assign( "charts_scripts", $charts_scripts);
	
	
	//MENU SUPERIOR
	$smarty->assign( "menu",$menu);
	$smarty->assign( "sistemas",$sistemas);	
	
	//CSS
	
	$smarty->assign( "validacion_css", VALIDACION_CSS);
	$smarty->assign( "estilo_css", ESTILO_CSS);
	$smarty->assign( "jquery_ui_css", JQUERY_UI_CSS);
	$smarty->assign( "css_bootstrap", JQUERY_BOOTSTRAP_CSS);
	$smarty->assign( "css_bootstrap_min", JQUERY_BOOTSTRAP_MIN_CSS);
	
	//JS
	
	$smarty->assign( "prototype", PROTOTYPE);
	$smarty->assign( "jquery",JQUERY);
	$smarty->assign( "ventanas_prototype",VENTANAS_PROTOTYPE);
	$smarty->assign( "funciones_sistema", FUNCIONES_SISTEMA);
	$smarty->assign( "jquery_ui", JQUERY_UI);
	$smarty->assign( "jquery_bootstrap",JQUERY_BOOTSTRAP);
	$smarty->assign( "jquery_bootstrap_min",JQUERY_BOOTSTRAP_MIN);
    $smarty->assign( "jquery_bootstrap_dropdown",JQUERY_BOOTSTRAP_DROPDOWN);
    $smarty->assign( "jquery_bootstrap_tab",JQUERY_BOOTSTRAP_TAB);
    $smarty->assign( "jquery_bootstrap_transition",JQUERY_BOOTSTRAP_TRANSITION);
    $smarty->assign( "jquery_bootstrap_application",JQUERY_BOOTSTRAP_APPLICATION);
	$smarty->assign( "jquery_bootstrap_collapse",JQUERY_BOOTSTRAP_COLLAPSE);
    $smarty->assign( "jquery_bootstrap_modal",JQUERY_BOOTSTRAP_MODAL);
	$smarty->assign( "jquery_main", JQUERY_MAIN);
	$smarty->assign( "jsapi",JSAPI);
	$smarty->assign( "jquery_gmap",JQUERY_GMAP);
	
	
	
    //TEMPLATE	
	$smarty->display('Principal.tpl');
?>
