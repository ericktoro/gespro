<?
//gesop
//Inicio la sesi?
session_start();


// Librerias necesarias
include("lib/config.php");
	
	// Contenidos
	$contents = array (
					  //CONTENIDOS SISTEMA
					  'chat'=>'chat.php', 
					  'tablaAjaxChat'=>'tablaAjaxChat.php',
					  'tablaAjaxUsuarios'=>'tablaAjaxUsuarios.php',
					  'chatPrivado'=>'chatPrivado.php',
					  'mantenedorVisaciones'=>'mantenedores/mantenedorVisaciones.php',
					  'bitacora'=>'bitacora.php',
	 				  'bitacoraEdita'=>'bitacoraEdita.php',
					  'bitacoraVista'=>'bitacoraVista.php',	
					  'operacionMantenedorProyectosVista'=>'mantenedores/operacionMantenedorProyectosVista.php',
					  'bitacoraControl'=>'bitacoraControl.php',
 					  'operacionPrecedeHitos'=>'mantenedores/operacionPrecedeHitos.php',
					  'operacionPrecedeHitosProy'=>'mantenedores/operacionPrecedeHitosProy.php',
					  'mantenedorEventos'=>'mantenedores/mantenedorEventos.php',
					  'operacionMantenedorEventos'=>'mantenedores/operacionMantenedorEventos.php',
					  'mantenedorEventosProyecto'=>'mantenedores/mantenedorEventosProyecto.php',
					  'operacionMantenedorEventosProyecto'=>'mantenedores/operacionMantenedorEventosProyecto.php',
					  'mapaProyecto'=>'mantenedores/mapaProyecto.php',
					  'detalleProyecto'=>'detalleProyecto.php',
					  'detalleTerreno'=>'detalleTerreno.php',
					  'mapaTerreno'=>'mantenedores/mapaTerreno.php',
					  //'mapaProyecto'=>'mantenedores/mapaProyecto.php',
					  'obras'=>'listadoObras.php',
					  'sistemas'=>'accesoSistemas.php',
					  'graficosdos'=>'mantenedores/graficos_copia.php'
					  
					  
					  );			  
   
	//rescate del contenido solicitado
	$go=$_GET['go'];
	
	//si el contenido pedido no existe lo derivo al home
	if (!$go) $go = "home";

	// Incluye contenidos para el template.
	include("contenido/".$contents[$go]);
		
	//CONTENIDO WEB
	$smarty->assign( "contenido", $contenido);
	$smarty->assign( "script_body",$script_body);
    $smarty->assign( "funcionesJquery", $funcionesJquery);
	$smarty->assign( "charts_scripts", $charts_scripts);
	
	
	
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
	$smarty->display('Ventanas.tpl');
	
?>
