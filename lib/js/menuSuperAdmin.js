/*
   Deluxe Menu Data File
   Created by Deluxe Tuner v2.4
   http://deluxe-menu.com
*/


// -- Deluxe Tuner Style Names
var tstylesNames=["Individual Style","Individual Style","Individual Style","Individual Style",];
var tXPStylesNames=["Individual Style",];
// -- End of Deluxe Tuner Style Names

//--- Common
var tlevelDX=20;
var texpanded=0;
var texpandItemClick=1;
var tcloseExpanded=1;
var tcloseExpandedXP=1;
var ttoggleMode=1;
var tnoWrap=0;
var titemTarget="_self";
var titemCursor="pointer";
var statusString="link";
var tblankImage="deluxe-tree.files/blank.gif";
var tpathPrefix_img="";
var tpathPrefix_link="";

//--- Dimensions
var tmenuWidth="160px";
var tmenuHeight="auto";

//--- Positioning
var tabsolute=1;
var tleft="15px";
var ttop="40px";

//--- Font
var tfontStyle="normal 8pt Tahoma";
var tfontColor=["#3F3D3D","#7E7C7C"];
var tfontDecoration=["none","underline"];
var tfontColorDisabled="#ACACAC";
var tpressedFontColor="#AA0000";

//--- Appearance
var tmenuBackColor="";
var tmenuBackImage="deluxe-tree.files/blank.gif";
var tmenuBorderColor="#FFFFFF";
var tmenuBorderWidth=0;
var tmenuBorderStyle="solid";

//--- Item Appearance
var titemAlign="left";
var titemHeight=22;
var titemBackColor=["#F0F1F5","#F0F1F5"];
var titemBackImage=["deluxe-tree.files/blank.gif","deluxe-tree.files/blank.gif"];

//--- Icons & Buttons
var ticonWidth=21;
var ticonHeight=15;
var ticonAlign="left";
var texpandBtn=["deluxe-tree.files/expandbtn2.gif","deluxe-tree.files/expandbtn2.gif","deluxe-tree.files/collapsebtn2.gif"];
var texpandBtnW=9;
var texpandBtnH=9;
var texpandBtnAlign="left";

//--- Lines
var tpoints=0;
var tpointsImage="";
var tpointsVImage="";
var tpointsCImage="";

//--- Floatable Menu
var tfloatable=0;
var tfloatIterations=10;
var tfloatableX=1;
var tfloatableY=1;

//--- Movable Menu
var tmoveable=0;
var tmoveHeight=12;
var tmoveColor="transparent";
var tmoveImage="deluxe-tree.files/movepic.gif";

//--- XP-Style
var tXPStyle=1;
var tXPIterations=10;
var tXPBorderWidth=1;
var tXPBorderColor="#FFFFFF";
var tXPTitleBackColor="#AFB1C3";
var tXPTitleBackImg="deluxe-tree.files/xptitle_s.gif";
var tXPTitleLeft="deluxe-tree.files/xptitleleft_s.gif";
var tXPTitleLeftWidth=4;
var tXPIconWidth=31;
var tXPIconHeight=32;
var tXPExpandBtn=["deluxe-tree.files/xpexpand1_s.gif","deluxe-tree.files/xpexpand1_s.gif","deluxe-tree.files/xpcollapse1_s.gif","deluxe-tree.files/xpcollapse1_s.gif"];
var tXPBtnWidth=25;
var tXPBtnHeight=23;
var tXPFilter=1;

//--- Dynamic Menu
var tdynamic=1;

//--- State Saving
var tsaveState=1;
var tsavePrefix="menu1";

var tstyles = [
    ["tfontStyle=bold 8pt Tahoma","tfontColor=#FFFFFF,#E6E6E6","tfontDecoration=none,none"],
    ["tfontStyle=bold 8pt Tahoma","tfontColor=#3F3D3D,#7E7C7C","tfontDecoration=none,none"],
    ["tfontDecoration=none,none"],
    ["tfontStyle=bold 8pt Tahoma","tfontColor=#444444,#5555FF"],
];
var tXPStyles = [
    ["tXPTitleBackColor=#D9DAE2","tXPTitleBackImg=deluxe-tree.files/xptitle2_s.gif","tXPExpandBtn=deluxe-tree.files/xpexpand2_s.gif,deluxe-tree.files/xpexpand3_s.gif,deluxe-tree.files/xpcollapse2_s.gif,deluxe-tree.files/xpcollapse3_s.gif"],
];

var tmenuItems = [
     
	["Administracion","", "", "", "", "Administracion", "", "1", "0", ], 
	    ["|Cliente/Deudor","?go=clienteDeudor", "deluxe-tree.files/icon1_s.gif", "deluxe-tree.files/icon1_so.gif", "", "Cliente/Deudor", "", "", "", ],	
		["|Parametros","?go=parametros", "deluxe-tree.files/icon2_s.gif", "deluxe-tree.files/icon2_so.gif", "", "Parametros", "", "", "", ],
		["|Comisiones","?go=comisiones", "deluxe-tree.files/icon3_s.gif", "deluxe-tree.files/icon3_so.gif", "", "comisiones", "", "", "", ],
		["|Gastos","?go=gastos", "deluxe-tree.files/icon4_s.gif", "deluxe-tree.files/icon4_so.gif", "", "Gastos", "", "", "", ],
		["|Ctas. Ctes.","?go=cuentasCorrientes", "deluxe-tree.files/icon5_s.gif", "deluxe-tree.files/icon5_so.gif", "", "Cuentas Corrientes", "", "", "", ],
		["|Usuarios","?go=usuarios", "deluxe-tree.files/icon1_s.gif", "deluxe-tree.files/icon1_so.gif", "", "Usuarios", "", "", "", ],
	["Operaciones","", "", "", "", "Operaciones", "", "1", "0", ], 
	    ["|Registro","?go=registros", "deluxe-tree.files/icon1_s.gif", "deluxe-tree.files/icon1_so.gif", "", "Registro", "", "", "", ],	
		["|Pagos","?go=pagos", "deluxe-tree.files/icon4_s.gif", "deluxe-tree.files/icon4_so.gif", "", "Pagos", "", "", "", ],
	["Informes","", "", "", "", "Informes", "", "1", "0", ], 
	    ["|Reportes Oper.","?go=reportesOperaciones", "deluxe-tree.files/icon1_s.gif", "deluxe-tree.files/icon1_so.gif", "", "Reportes Operaciones", "", "", "", ],	
	    ["|Reportes Gastos","?go=reportesGastos", "deluxe-tree.files/icon2_s.gif", "deluxe-tree.files/icon2_so.gif", "", "Reportes Gastos", "", "", "", ],	
	["+Salir","", "", "", "", "Salir", "", "1", "0", ],	
	    ["|Salir","./salir.php", "deluxe-tree.files/icon1_s.gif", "deluxe-tree.files/icon1_so.gif", "", "Por Cliente", "", "", "", ],
		["|Home","?go=home", "deluxe-tree.files/icon2_s.gif", "deluxe-tree.files/icon2_so.gif", "", "Home", "", "", "", ],
];

dtree_init();
