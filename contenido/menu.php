<?php
//$base2->debug= true;

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '21'";
$perfilCodigo=$base->GetOne($sql);
$codigoProyectoRevision=$_COOKIE['Proyecto'];

$sql="SELECT 
          proyecto.*,
          comuna.comuna_nombre,
          remuneracion.empresa.empresa_nombre
        FROM
          proyecto
          LEFT OUTER JOIN comuna ON (proyecto.proyecto_comunaobra = comuna.comuna_codigo)
          LEFT OUTER JOIN remuneracion.empresa ON (proyecto.empresa_codigo = remuneracion.empresa.empresa_codigo)
          INNER JOIN `moduloproy` ON (proyecto.proyecto_codigo = `moduloproy`.proyecto_codigo)
        WHERE
          proyecto_tipo = 'P'
        AND proyecto.`proyecto_codigo`=".$codigoProyectoRevision;

$results= $base2->GetArray($sql);



$sql = "SELECT menu1.* FROM menu1 JOIN acceso ON menu1.menu1_codigo = acceso.menu1_codigo 
		JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo 
		WHERE acceso.perfil_codigo = '$perfilCodigo'  AND menu1.menu1_oculto = 'N' 
		GROUP BY menu1.menu1_codigo ORDER BY menu1.menu1_codigo ";
$results= $base6->GetArray($sql);

$menu .= '
        <style>
            body{
                font-size: 12px !important;
            }
        </style>
        <div class="navbar">
          <div class="navbar-inner">
            <div class="container">
              <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
              </a>
              <div class="nav-collapse">
                <ul class="nav">';
                if(count($results)>0)
                {    	
                    foreach($results as $row)
                    {
                        
                       $sql="SELECT menu2.* FROM menu2 JOIN acceso ON menu2.menu2_codigo = acceso.menu2_codigo 
                        	  JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo 
                        	  WHERE menu2.menu1_codigo = ".$row['menu1_codigo']." 
                        	  AND acceso.perfil_codigo = '$perfilCodigo' AND menu2.menu2_codigo >= '50' 
                        	  GROUP BY menu2.menu2_codigo ORDER BY menu2.menu2_descripcion";
						$resultas= $base6->GetArray($sql);
                        
                        $menu .='
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">'.$row['menu1_etiqueta'].' <b class="caret"></b></a>
                                <ul class="dropdown-menu">';
								
		                                if(count($resultas)>0)
		                                {
		                                    foreach($resultas as $row2)
		                                    {
		                                        $menu .='<li><a href="'.$row2['menu2_pagina'].'">'.$row2['menu2_etiqueta'].'</a></li>';
		                                    }
		                                }

                        $menu   .='
                                </ul>
                            </li>
                            <!-- <li class="divider-vertical"></li> -->
                        ';
                   }
                }
    $menu .='
                </ul>
                
              </div><!-- /.nav-collapse -->
            </div>
          </div><!-- /navbar-inner -->
        </div><!-- /navbar -->';





/*
$menu='<script type="text/javascript">
// -- Deluxe Tuner Style Names
var itemStylesNames=["Top Item",];
var menuStylesNames=["Top Menu",];
// -- End of Deluxe Tuner Style Names

//--- Common
var isHorizontal=1;
var smColumns=1;
var smOrientation=0;
var smViewType=0;
var dmRTL=0;
var pressedItem=-2;
var itemCursor="default";
var itemTarget="_self";
var statusString="link";
var blankImage="deluxe-menu.files/blank.gif";
var pathPrefix_img="";
var pathPrefix_link="";

//--- Dimensions
var menuWidth="";
var menuHeight="21px";
var smWidth="";
var smHeight="";

//--- Positioning
var absolutePos=0;
var posX="10px";
var posY="10px";
var topDX=0;
var topDY=1;
var DX=-5;
var DY=0;

//--- Font
var fontStyle="normal 11px Trebuchet MS, Tahoma";
var fontColor=["#FFFFFF","#FFFFFF"];
var fontDecoration=["none","none"];
var fontColorDisabled="#AAAAAA";

//--- Appearance
var menuBackColor="#FFFFFF";
var menuBackImage="";
var menuBackRepeat="repeat";
var menuBorderColor="#C1D3EE";
var menuBorderWidth=1;
var menuBorderStyle="solid";

//--- Item Appearance
var itemBackColor=["#356AA0","#81b2da"];
var itemBackImage=["",""];
var itemBorderWidth=0;
var itemBorderColor=["#000000","#4C99AB"];
var itemBorderStyle=["solid","solid"];
var itemSpacing=1;
var itemPadding="2px 5px 2px 10px";
var itemAlignTop="left";
var itemAlign="left";
var subMenuAlign="left";

//--- Icons
var iconTopWidth=16;
var iconTopHeight=16;
var iconWidth=16;
var iconHeight=16;
var arrowWidth=7;
var arrowHeight=7;
var arrowImageMain=["deluxe-menu.files/arrv_white.gif",""];
var arrowImageSub=["deluxe-menu.files/arr_black.gif","deluxe-menu.files/arr_white.gif"];

//--- Separators
var separatorImage="";
var separatorWidth="100%";
var separatorHeight="3px";
var separatorAlignment="left";
var separatorVImage="";
var separatorVWidth="3px";
var separatorVHeight="100%";
var separatorPadding="0px";

//--- Floatable Menu
var floatable=0;
var floatIterations=6;
var floatableX=1;
var floatableY=1;

//--- Movable Menu
var movable=0;
var moveWidth=12;
var moveHeight=20;
var moveColor="#DECA9A";
var moveImage="";
var moveCursor="move";
var smMovable=0;
var closeBtnW=15;
var closeBtnH=15;
var closeBtn="";

//--- Transitional Effects & Filters
var transparency="85";
var transition=38;
var transOptions="";
var transDuration=350;
var transDuration2=200;
var shadowLen=3;
var shadowColor="#B1B1B1";
var shadowTop=0;

//--- CSS Support (CSS-based Menu)
var cssStyle=0;
var cssSubmenu="";
var cssItem=["",""];
var cssItemText=["",""];

//--- Advanced
var dmObjectsCheck=0;
var saveNavigationPath=1;
var showByClick=0;
var noWrap=1;
var smShowPause=200;
var smHidePause=1000;
var smSmartScroll=1;
var topSmartScroll=0;
var smHideOnClick=1;
var dm_writeAll=1;

//--- AJAX-like Technology
var dmAJAX=0;
var dmAJAXCount=0;

//--- Dynamic Menu
var dynamic=0;

//--- Keystrokes Support
var keystrokes=0;
var dm_focus=1;
var dm_actKey=113;

var itemStyles = [
    ["itemWidth=92px","fontStyle=normal 11px Tahoma","fontColor=#FFFFFF,#FFFFFF",","],
];

var menuStyles = [
    ["menuBackColor=transparent","menuBorderWidth=0","itemSpacing=1","itemPadding=0px 5px 0px 5px"],
];';



//$sql = "SELECT menu1.menu1_codigo, menu1.menu1_etiqueta, COUNT(acceso.perfil_codigo) AS FIELD_1 FROM acceso INNER JOIN menu2 ON (acceso.menu2_codigo=menu2.menu2_codigo) AND (acceso.menu1_codigo=menu2.menu1_codigo) INNER JOIN menu1 ON (menu2.menu1_codigo=menu1.menu1_codigo) WHERE (acceso.perfil_codigo = '$perfilCodigo') AND (menu1.menu1_oculto = 'N') GROUP BY menu1.menu1_codigo, menu1.menu1_etiqueta ORDER BY menu1.menu1_codigo";
$sql = "SELECT menu1.* FROM menu1 JOIN acceso ON menu1.menu1_codigo = acceso.menu1_codigo JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo WHERE acceso.perfil_codigo = '$perfilCodigo'  AND menu1.menu1_oculto = 'N' GROUP BY menu1.menu1_codigo ORDER BY menu1.menu1_codigo ";
$results= $base6->GetArray($sql);
$menu.='var menuItems = [';
		
foreach($results AS $result)
{
$menu.='["'.$result['menu1_etiqueta'].'","", "", "", "", "", "0", "", "", ],
        ';     		
		//$sql="SELECT menu2.* FROM menu2 JOIN acceso ON menu2.menu2_codigo = acceso.menu2_codigo WHERE menu2.menu1_codigo = ".$result['menu1_codigo']." GROUP BY menu2.menu2_codigo ORDER BY menu2.menu2_descripcion";
		$sql="SELECT menu2.* FROM menu2 JOIN acceso ON menu2.menu2_codigo = acceso.menu2_codigo JOIN perfil ON acceso.perfil_codigo = perfil.perfil_codigo WHERE menu2.menu1_codigo = ".$result['menu1_codigo']." AND acceso.perfil_codigo = '$perfilCodigo' AND menu2.menu2_codigo >= '50' GROUP BY menu2.menu2_codigo ORDER BY menu2.menu2_descripcion";
		$resultas= $base6->GetArray($sql);
		$icono=1;
		foreach($resultas AS $resulta)
		{
		$menu.='["|'.$resulta['menu2_descripcion'].'","'.$resulta['menu2_pagina'].'", "", "", "", "", "", "", "", ],
        ';
		$icono++; 
		}		
}		

 
 /*	
$menu.= '];
		dm_init();
</script>';
*/
	/*
$menu.='
       ["Ubicacion Proyecto","javascript:ventana(6,'.$datosProyecto['proyecto_mapalongitud'].','.$datosProyecto['proyecto_mapalatitud'].')", "", "", "", "", "", "", "", ],
        ["Ficha Proyecto","javascript:ventana(10,'.$codigoProyectoRevision.')", "", "", "", "", "", "", "", ],
        ["Bitacora","javascript:ventana(9,'.$codigoProyectoRevision.')", "", "", "", "", "", "", "", ],
        ["Carta Gantt","?go=cartaGantt", "", "", "", "", "", "", "", ],
	 	["Indicadores","contenido/bsc.php#'.$codigoProyectoRevision.'", "", "", "", "", "", "", "", ], 
        ];
		dm_init();
</script>';
*/
?>