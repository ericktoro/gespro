<?php 

define('WEB_DIR', 'http://200.7.23.195/gesop2/');
define ('LOCAL_DIR','/var/www/gesop/');
define('IMAGENES_DIR', WEB_DIR.'imagenes/');
define('LIB_DIR','lib/');
define('LIB_DIR_LOCAl',LOCAL_DIR.'lib/');
define('CONTENIDOS_DIR', WEBDIR.'contenidos/');
define('TPL_DIR', WEBDIR.'tpl/');
define('TMP_DIR', 'tmp/');
define('TITULO_WEB', 'Bienvenidos');
define('ESTILO', LIB_DIR.'css/styleweb.css');
define('PAGINACION', LIB_DIR.'css/paginacion.css');
define('MENU_JS', LIB_DIR.'js/deluxe-menu.files/dmenu.js');
define('JS', LIB_DIR.'js/funciones_pagina.js');
define('JSON', LIB_DIR.'json/prototype.js');
define('PROTOTYPE', LIB_DIR.'json/json.js');
define('LOGO', IMAGENES_DIR.'logo.png');

////////colores tablas////////
$color0 = "#FFFFFF";
global $color0;
$color1 = "#C3D6E3";
global $color1;
$color2 = "#CDE1F0";
global $color2;
$color3 = "#FFFFFF";
global $color3;
$color = $color1;

#librerias graficas
include("jpgraph-2.2/src/jpgraph.php");
include("jpgraph-2.2/src/jpgraph_line.php");
include("jpgraph-2.2/src/jpgraph_bar.php");

include('adodb/excel.inc.php');

//clase base de datos 192.168.105.235 10.10.10.12
include('adodb/adodb.inc.php');
$server= '10.10.10.12'; 
$user = 'root'; 
$password = 'jonas.'; 
$database = 'gestion_operaciones';  
$dbdriver='mysql';
	//creacion de objeto adodb para conectarme a mysql
	$base = ADONewConnection($dbdriver); 
	$base->debug = 
	//true;
	false;
	$base->Connect($server, $user, $password, $database);


//clase json
require('json/json.php');
require_once('adodb/tojson.inc.php');
//creacion objeto json
$json= new Services_JSON();


//
require('smarty/libs/Smarty.class.php');
$smarty = new Smarty();
$smarty->template_dir = LIB_DIR.'smarty/templates';
$smarty->compile_dir = LIB_DIR.'smarty/templates_c';
$smarty->cache_dir = LIB_DIR.'smarty/cache';
$smarty->config_dir = LIB_DIR.'smarty/configs';





?>
