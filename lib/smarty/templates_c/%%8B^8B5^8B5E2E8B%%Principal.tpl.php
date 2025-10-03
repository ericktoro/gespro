<?php /* Smarty version 2.6.18, created on 2013-05-13 16:18:24
         compiled from Principal.tpl */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta HTTP-EQUIV="Cache-Control" CONTENT ="no-cache" />
<meta name="viewport" content="width=device-width, initial-scale=1.0,  user-scalable=no">
<title><?php echo $this->_tpl_vars['titulo_web']; ?>
</title>
<?php echo '<!--[if IE]>
<style type="text/css">
ul.fdtablePaginater {display:inline-block;}
ul.fdtablePaginater {display:inline;}
ul.fdtablePaginater li {float:left;}
ul.fdtablePaginater {text-align:center;}
table { border-bottom:0px solid #C1DAD7; }
</style>
<![endif]-->
'; ?>


<!-- ARCHIVOS CSS  -->

<link href="<?php echo $this->_tpl_vars['validacion_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['estilo_css']; ?>
" rel="stylesheet" type="text/css" media="screen" />
<link href="<?php echo $this->_tpl_vars['jquery_ui_css']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['css_bootstrap']; ?>
" rel="stylesheet" type="text/css" />
<link href="<?php echo $this->_tpl_vars['css_bootstrap_min']; ?>
" rel="stylesheet" type="text/css" />

<!-- FIN CSS -->

<!-- archivos JS  -->

<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['prototype']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['ventanas_prototype']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['funciones_sistema']; ?>
"></script>
<script type="text/javascript" src="<?php echo $this->_tpl_vars['jsapi']; ?>
"></script>


<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_main']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_ui']; ?>
"></script>

<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_min']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_transition']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_dropdown']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_tab']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_application']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_collapse']; ?>
"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_bootstrap_modal']; ?>
"></script>

<!-- API DE JQUERY MAP -->
<script src="http://maps.googleapis.com/maps/api/js?sensor=true" type="text/javascript"></script>
<script language="JavaScript" type="text/javascript" src="<?php echo $this->_tpl_vars['jquery_gmap']; ?>
"></script>
<!-- FIN API -->
<!-- FIN JS -->

<?php echo '
<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();

   $j(document).ready(function()
    {       
      $j(\'#start_date\').datepicker(
      { dateFormat: \'yy-mm-dd\',
        minDate: \'-2Y\',
        maxDate: \'+5Y\', 
        changeMonth: true,
        changeYear: true,
        numberOfMonths: 1,
        dayNamesMin: [\'Do\', \'Lu\', \'Ma\', \'Mi\', \'Ju\', \'Vi\', \'Sa\'],
        monthNames: [\'Enero\', \'Febrero\', \'Marzo\', \'Abril\', \'Mayo\', 
                     \'Junio\', \'Julio\', \'Agosto\', \'Septiembre\', 
                     \'Octubre\', \'Noviembre\', \'Diciembre\'],
        monthNamesShort: [\'Ene\', \'Feb\', \'Mar\', \'Abr\',
                          \'May\', \'Jun\', \'Jul\', \'Ago\', 
                           \'Sep\', \'Oct\', \'Nov\', \'Dic\']  
      });	  		
'; ?>
			
      <?php echo $this->_tpl_vars['funcionesJquery']; ?>

<?php echo '			
  }); 

</script>
'; ?>

<?php echo ' <script type="text/javascript">function sortCompleteCallback(tableId) {tablePaginater.showPage(tableId); } </script>'; ?>


    
<?php echo $this->_tpl_vars['charts_scripts']; ?>
    
    


</head>
<body <?php echo $this->_tpl_vars['script_body']; ?>
 >

<div style="position:absolute; z-index:4; top:26px; left:60%; width: 300px; height: 60px;"><img src="<?php echo $this->_tpl_vars['logo_titulo']; ?>
"  width="300px" height="60px" border="0" ></div>

<div class="letra_superior" style="position:absolute; z-index:1; top:25px; left:20px; width: 300px; height: 25px;">USUARIO : [ <?php echo $this->_tpl_vars['nombre']; ?>
 ]</div>

<div class="letra_superior" style="position:absolute; z-index:4; top:80px; left:288px; width: 200px; height: 20px;">FECHA : <?php echo $this->_tpl_vars['fecha']; ?>
</div>

<div class="letra_superior" style="position:absolute; z-index:20; top:80px; left:600px; width: 300px; height: 25px;">OBRA : [ <?php echo $this->_tpl_vars['obra']; ?>
 ]</div>






<div style="position:absolute; z-index:15; top:50px; left:20px; width:50px;height: 50px;"><a href="?go=home"><img src="<?php echo $this->_tpl_vars['logo_home']; ?>
" width="38px" height="38px" border="0" title="Inicio"></a></div>

<div style="position:absolute; z-index:16; top:50px; left:110px; width:50px;height: 50px;"><a href="../intranet3/administrador.php?go=home"><img src="<?php echo $this->_tpl_vars['logo_intranet']; ?>
"  width="38px" height="38px" border="0" title="Intranet"></a></div>

<div style="position:absolute; z-index:17; top:50px; left:200px; width:50px;height: 50px;"><a href="/logistica/salir.php"><img src="<?php echo $this->_tpl_vars['logo_salir']; ?>
" width="38px" height="38px" border="0" title="Salir"></a></div>

<div style="position:absolute; z-index:20; top:50px; left:155px; width:150px;">
	<a href="#" onclick="effectSlideChat(); return false;"><img src="<?php echo $this->_tpl_vars['logo_chat']; ?>
" width="38px" height="38px" border="0" title="Chat"></a>
	<div id="toggle_appearChat" style="background:#a4d487; display:none; z-index:3;">
		<div>
		</div>
	</div>
</div>

<div style="position:absolute; z-index:20; top:50px; left:244px; width:225px; height:39px;">
	<a href="#" onclick="obras();" ><img src="<?php echo $this->_tpl_vars['logo_obra']; ?>
" width="38px" height="38px"  border="0" title="Proyectos"></a>
</div>

<div style="position:absolute; z-index:19; top:50px; left:65px; width:225px;">
	<a href="#" onclick="sistemas();"><img src="<?php echo $this->_tpl_vars['acceso_sistemas']; ?>
" width="38px" height="38px" border="0" title="Acceso a Sistemas"></a>
</div>


<div id="menu" style="position:absolute; z-index:2; float:none; top:113px; left:8px; width: 95%; height:25"><?php echo $this->_tpl_vars['menu']; ?>
</div>
<div id="conten" style="position:absolute; z-index:0; top:120px; left:8px; width: 98%; height:550px;"><br><br /><?php echo $this->_tpl_vars['contenido']; ?>
<?php echo $this->_tpl_vars['objeto_validacion']; ?>
</div>
<div id="logo" style="position:absolute; z-index:0; top:5px; left:8px; width: 98%; height:105px"></div>
<!--<div id="footer" class="fijafoot"></div>-->


<!-- Ventanas Modales y alertas -->

<div id="modal" class="container-fluid">
	
	<div id="ventanasdiv" class="span9">
	               

	</div>

</div>  
 <div id="alert"><center><br><br><span id="dialogo"></span></center></div>






</body>
</html>