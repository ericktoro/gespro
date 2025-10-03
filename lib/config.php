<?php 

/******* DIRECTORIOS **********/
	date_default_timezone_set("America/Santiago");
	ini_set('display_errors', 1);
	define('WEB_DIR', 'http://localhost/gesproyect2/');
	define('WEB_DIR2', 'http://www.maestra.cl/gesproyect2/');
	define('DIR_PRINC',$_SERVER["DOCUMENT_ROOT"].'/gesproyect2/');
	define('LIB_DIR',$_SERVER["DOCUMENT_ROOT"].'/gesproyect2/lib/');
	define('LIB_DIR_WEB',WEB_DIR.'lib/');
	define('CONTENIDOS_DIR', WEB_DIR.'contenido/');
	define('IMAGENES_DIR', 'imagenes/');
	define('TMP_DIR', WEB_DIR.'tmp/');
	define('TITULO_WEB', utf8_decode('Gestión de Proyecto'));
	define('LOGO', 'imagenes/fondomenu.png');
	define('RUTA_DOCUMENTOS_PROYECTOS',DIR_PRINC.'repositorio/');
	define('RUTA_DOCUMENTOS_PROYECTOS_GESDOC',$_SERVER["DOCUMENT_ROOT"].'/biblioteca/repositorio/');
/******* FIN DIRECTORIOS ********/
	
/*******  ICONOS BANNER *********/
	define('LOGO_USUARIO', 'imagenes/BOTON_USUARIO.png');
	define('ACCESO_SISTEMAS', 'imagenes/BOTON_BUSCAR.png');
	define('LOGO_OBRA', 'imagenes/BOTON_CASCO.png');
	define('LOGO_HOME', 'imagenes/BOTON_HOME.png');
	define('LOGO_INTRANET', 'imagenes/BOTON_RED.png');
	define('LOGO_CHAT', 'imagenes/BOTON_USUARIO.png');
	define('LOGO_CHAT_PRIV', 'imagenes/BOTON_USUARIO.png');
	define('LOGO_SALIR', 'imagenes/BOTON_LLAVE.png');
	
	define('LOGO_HORA', 'imagenes/Safari.png');
	define('LOGO_POLLO', 'imagenes/pollo_chico.png');
	define('LOGO_FONDOSUP', 'imagenes/fondomenu.png');
	
	define('LOGO_TITULO', 'imagenes/titulo.png');
	define('IMAGEN_LINK', 'imagenes/image.png');
/*******  FIN ICONOS  ********/
 
 
 
/****** LIBRERIAS DE LA PAGINA ****/ 
 
		/*******  archivos CSS  ********/
		
		define('VALIDACION_CSS', 'lib/css/validacion.css');
		define('ESTILO_CSS', 'lib/css/estilo.css');
		define('JQUERY_UI_CSS', 'lib/css/jquery-ui-1.7.2.css');
		define('JQUERY_BOOTSTRAP_CSS', 'lib/bootstrap/css/bootstrap.css');
		define('JQUERY_BOOTSTRAP_MIN_CSS', 'lib/bootstrap/css/bootstrap.min.css');
		/*******  fin archivos CSS  ********/
		
		
		/*******  archivos JS  ********/
		define('PROTOTYPE', 'lib/js/prototype.js');
		define('JQUERY', 'lib/js/jquery.js');
		define('VENTANAS_PROTOTYPE', 'lib/js/ventanas_prototype.js');
		define('FUNCIONES_SISTEMA', 'lib/js/funciones_sistema.js');
		define('JQUERY_UI', 'lib/js/jquery/jquery-ui.js');
		
		define('JQUERY_BOOTSTRAP', 'lib/bootstrap/js/bootstrap.js');
		define('JQUERY_BOOTSTRAP_MIN', 'lib/bootstrap/js/bootstrap.min.js');
		define('JQUERY_BOOTSTRAP_TRANSITION', 'lib/js/jquery/assets/js/bootstrap-transition.js');
		define('JQUERY_BOOTSTRAP_DROPDOWN', 'lib/js/jquery/assets/js/bootstrap-dropdown.js');
		define('JQUERY_BOOTSTRAP_TAB', 'lib/js/jquery/assets/js/bootstrap-tab.js');
		define('JQUERY_BOOTSTRAP_APPLICATION', 'lib/js/jquery/assets/js/application.js');
		define('JQUERY_BOOTSTRAP_COLLAPSE', 'lib/js/jquery/assets/js/bootstrap-collapse.js');
		define('JQUERY_BOOTSTRAP_MODAL', 'lib/js/jquery/assets/js/bootstrap-modal.js');
		define('JQUERY_MAIN', 'lib/js/main.js');
		define('JSAPI', 'lib/js/amcharts.js');
		define('JQUERY_GMAP', 'lib/js/gmap3.js');
		
		/*******  LIBRERIAS GRAFICAS  ********/
		
		//require_once ('jpgraph/jpgraph.php');
		//require_once ('jpgraph/jpgraph_gantt2.php');
		//require_once ('jpgraph/jpgraph_flags.php');
		require_once ('html2fpdf/html2fpdf.php');
		
		/****** FIN LIBRERIAS  ******/ 
		
		/****** CONEXION A LA BASES DE DATOS  ******/ 
 
	//clase base de datos
	require_once(LIB_DIR.'adodb/adodb.inc.php');
	require_once(LIB_DIR.'adodb/adodb-active-record.inc.php');
	$server= '192.168.0.151'; 
	$user = 'dbmanager'; 
	$password = '96990200199500'; 
	$database = 'intranet';  
	$database2 = 'finanzas';
	$database3 = 'remuneracion';  
	$database4 = 'logistica';
	$database5 = 'chat';
	$database6 = 'GESPRO';
	$database8 = 'LOGABA';
	$database10 = 'LOGOBR';
	//
	$database13 = 'LAMBDA';
	$dbdriver='mysqlt';
	$dbdriver2='mysqli';
	//creacion de objeto adodb para conectarme a mysql
	$base = ADONewConnection($dbdriver); 
	$base2 = ADONewConnection($dbdriver);
	$base3 = ADONewConnection($dbdriver);
	$base4 = ADONewConnection($dbdriver); 
	$base5 = ADONewConnection($dbdriver); 
	$base6 = ADONewConnection($dbdriver); 
	$base8 = ADONewConnection($dbdriver); 
	$base10 = ADONewConnection($dbdriver);
	$base11 = ADONewConnection($dbdriver2);
	//
	$base13 = ADONewConnection($dbdriver);
	$base->debug  = 	/*true; */	false;
	$base2->debug = 	/*true; */	false;
	$base3->debug = 	/*true; */	false;
	$base4->debug = 	/*true; */	false;
	$base5->debug = 	/*true; */	false;
	$base6->debug = 	/*true; */	false;
	$base7->debug = 	/*true; */	false;
	$base->Connect($server, $user, $password, $database);
	$base2->Connect($server, $user, $password, $database2);
	$base3->Connect($server, $user, $password, $database3);
	$base4->Connect($server, $user, $password, $database4);
	$base5->Connect($server, $user, $password, $database5);
	$base6->Connect($server, $user, $password, $database6);
	$base8->Connect($server, $user, $password, $database8);
	$base10->Connect($server, $user, $password, $database10);
	$base11->Connect($server, $user, $password, $database6);
	$base13->Connect($server, $user, $password, $database13);
	$ADODB_ASSOC_CASE = 2;
	//ADOdb_Active_Record::SetDatabaseAdapter($base);
	//ADOdb_Active_Record::SetDatabaseAdapter($base2);
	//ADOdb_Active_Record::SetDatabaseAdapter($base3);
	///ADOdb_Active_Record::SetDatabaseAdapter($base4);
	//ADOdb_Active_Record::SetDatabaseAdapter($base5);
	ADOdb_Active_Record::SetDatabaseAdapter($base6);
	ADOdb_Active_Record::SetDatabaseAdapter($base13);
	//ADOdb_Active_Record::SetDatabaseAdapter($base8);
	//ADOdb_Active_Record::SetDatabaseAdapter($base10);
	//$base11->optionFlags["CLIENT_MULTI_RESULTS"] = array( /*CLIENT_MULTI_RESULTS*/0x20000, 1);	
	$base11->SetFetchMode(ADODB_FETCH_ASSOC);

/****** FIN CONEXION  A BD  ******/ 
 

	//clase json
	require('json/json.php');
	require_once('adodb/tojson.inc.php');
	//Excel
	//require_once('Excel/Writer.php');
	//creacion objeto json
	$json= new Services_JSON();
	#funciones PHP
	include_once(LIB_DIR.'funciones.php');
	include_once(LIB_DIR.'GoogChart.class.php');
	require('smarty/libs/Smarty.class.php');
	$smarty = new Smarty();
	$smarty->template_dir = LIB_DIR.'smarty/templates';
	$smarty->compile_dir = LIB_DIR.'smarty/templates_c';
	$smarty->cache_dir = LIB_DIR.'smarty/cache';
	$smarty->config_dir = LIB_DIR.'smarty/configs';

	///////////////////// QUERY PARA TRAER EL PERFIL DEL SISTEMA
	
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	 
	 $sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '18'";
	 $perfilCodigo=$base->GetOne($sql);		 
	 $_SESSION["datos_user"]["perfilGestProy"]= $perfilCodigo;
			 
	///////////////////////////////////////////////////////////////////	

?>