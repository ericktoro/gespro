// JavaScript Document

// JavaScript Document
//Sistemas
//globales

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlide2(){
	Effect.toggle('toggle_appear2', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlide(){
	Effect.toggle('toggle_appear', 'slide');
}

/////////////////////////////////////////////EFECTO SLIDE ///////////////////////////////////////////////////////

function effectSlideObras(){
	Effect.toggle('toggle_appearObras', 'slide');
}

///////////////////////////////////////////////////////////////////////////////////////////////

 function GuardarCookie (nombre, valor, caducidad) {  
     if(!caducidad)  
         caducidad = Caduca(0);  
   
     //crea la cookie: incluye el nombre, la caducidad y la ruta donde esta guardada  
     //cada valor esta separado por ; y un espacio  
     document.cookie = nombre + "=" + escape(valor) + "; expires=" + caducidad + "; path=/";  
 }  
	
 function Caduca(dias) {  
     var hoy = new Date();                                        //coge la fecha actual  
     var msEnXDias = eval(dias) * 24 * 60 * 60 * 1000;   //pasa los dias a mseg.  
     hoy.setTime(hoy.getTime() + msEnXDias);          //fecha de caducidad: actual + caducidad  
     return (hoy.toGMTString());  
 }  
   
 function BorrarCookie(nombre) {  
     //para borrar la cookie, se le pone una fecha del pasado mediante Caduca(-1)  
     document.cookie = nombre + "=; expires=" + Caduca(-1) + "; path=/";
 }  
   
 function IntroducirCookie(nombre) {  
     //establece la cookie: la caducidad es de 31 dias  
     var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
         GuardarCookie("Proyecto", nombre, _dias); 
 }

///////////////////////////////////////////ACEPTA SOLO NUMEROS //////////////////////////////////////////////////
function num(e) {
    evt = e ? e : event;
    tcl = (window.Event) ? evt.which : evt.keyCode;
    if ((tcl < 48 || tcl > 57) && (tcl != 8 && tcl != 0 && tcl != 46))
    {
        return false;
    }
    return true;
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function salirSistema(){
	 window.location.href='salir.php';
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function intranetSistema(){
	 window.location.href='../intranet3/administrador.php?go=home';
}

/////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function homeSistema(){
	 window.location.href='administrador.php?go=home';
}

/////////////////////////////////////////////////CARGA UF ///////////////////////////////////////////////////////

function cargarUf()
{
	
	if(typeof(arrValores) != "undefined")
	if(typeof(arrValores[4])=="object")
	var uf = (formatear_numero(arrValores[4].valor2));
	var uf_2 = uf.replace('.','');
	var uf_fin = uf_2.replace(',','.');
	//valoru=document.getElementById('valorUf');	
	//valoru.value = uf_fin;
	//alert(uf_fin);
}

//////////////////////////////////////////////////////////////OBJETO AJAX////////////////////////////////////////////////////////
function createAjax()
{
	var obj = false;
	
	if(window.XMLHttpRequest)
	{
		try 
		{
			//Mozilla - Firefox, etc
			obj = new XMLHttpRequest();
		}
		catch (e)
		{
			request = false;
		}		
	}
	else if (window.ActiveXObject)
	{
		try
		{
			obj = new ActiveXObject("Msxml2.XMLHTTP");
		}
		catch (e)
		{
			try
			{
				obj = new ActiveXObject("Microsoft.XMLHTTP");				
			}
			catch (e)
			{
				obj = false;
			}				
		}		
	}
	if (obj)
	{
		return obj;
	}
	else
	{
		return null;
	}
}

////////////////////////////////////CARGA FECHAS INICIO Y FINAL/////////////////////////////////////////

function cargarFechas(){
	$j(function(){
		$j('.date-pick').datePicker()		
		$j('#start_date').dpSetStartDate('2008-03-01');
		$j('#start_date').dpSetEndDate(new Date().asString());
		$j('#end_date').dpSetEndDate(new Date().asString());
		
		$j('#start_date').bind('dpClosed', function(e, selectedDates){
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#end_date').dpSetStartDate(d.addDays(1).asString());
			}
		});
		$j('#end_date').bind('dpClosed', function(e, selectedDates){
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#start_date').dpSetEndDate(d.addDays(-1).asString());
			}
		});
	});
}

////////////////////////////////////// //// valida cambio de password entrada al sistema ///////////////////////

function valida_cambio_pass(){

	if (document.form1.contrasena.value.length == 0) {
		alert("Ingrese contrasena");
		document.form1.contrasena.focus()
		return false;
	}
	
	if (document.form1.contrasena_2.value.length == 0) {
			alert("Repita contrasena")
			document.form1.contrasena_2.focus()
			return false;
		}
		
		if (document.form1.contrasena.value != document.form1.contrasena_2.value) {
				alert("Las Contrasenas deben ser Iguales")
				document.form1.contrasena_2.focus()
				return false;
			}
		 
		 //alert("Datos Enviados");
          else document.form1.submit();	
}

//////////////////////////////////////////////// valida checked password//////////////////////////////////////////////////

function cambia_password() {
	
if (document.form1.contrase_reset.checked == true){
	document.form1.contraseReset.value = 1;
}	
else {document.form1.contraseReset.value = 0;}	
}


///////////////////////////////////////////CARGAR PERMISOS Y PERFILES/////////////////////////////////////////

var request = createAjax();

function refrescarPerfilesPermisos(idMenu2)
	{  
		var method = 'post';
		var url = 'contenido/tablaAjaxPerfilesPermisos.php?idMenu2='+idMenu2+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarPerfilesPermisos;
		request.send(null);
	}

function llenarPerfilesPermisos()
	{
		var div = document.getElementById('divPerfilesPagos');	
		if (request.readyState == 1)
		{					
			//div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 Effect.SlideDown(div, 'appear');
		}	
	}
	
//////////////////////////////////////////CARGAR COMBOS MENUS 2///////////////////////////////////////////////

function cargar_menus2(idMenu) {
var url='lib/consulta_json.php';
var pars	= 'id_funcion=cargar_menus2&idMenu='+idMenu;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cargar_menus2
 
	}
		);
}

function res_cargar_menus2(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
var idMenu2 = document.getElementsByName("idmenu2")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     var op=document.createElement("option");
		 op.appendChild(document.createTextNode(""));
		 op.setAttribute("value","");
		 idMenu2.appendChild(op);
      for (x=0;x<=(respuesta["menu"].length - 1);x++){
	   var op=document.createElement("option");
		 op.appendChild(document.createTextNode(respuesta["menu"][x][1]));
		 op.setAttribute("value",respuesta["menu"][x][0]);
		 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
		 idMenu2.appendChild(op);						
		 }
   
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////

function cambiaPerfil(idCodigoPerfil,idMenu,operacion) {
//alert(idCodigoPerfil+ " - "+ idMenu+ " - "+ operacion);

var url='lib/consulta_json.php';
var pars	= 'id_funcion=cambiaPerfil&idCodigoPerfil='+idCodigoPerfil+'&idMenu='+idMenu+'&idOperacion='+operacion;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_cambiaPerfil
 
	}
		);

}

function res_cambiaPerfil(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
Menu2 = document.getElementById('codigoMenu2');
refrescarPerfilesPermisos(Menu2.value);   
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaChat(destino)
	{
		var method = 'post';
		//alert(idOperaciones.value);
		var url = 'administrador_ventanas.php?go=tablaAjaxChat&destino='+destino+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaChat;
		request.send(null);
	}

function llenarTablaChat()
	{
		var div = document.getElementById('tablaChat');	
		if (request.readyState == 4)
		{			
			 div.innerHTML = request.responseText;	
		}	
	}
	
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function crearTempChat(idUsuario,fecha,hora) { 
var url='lib/consulta_json.php';
var pars	= 'id_funcion=crearTempChat&idUsuario='+idUsuario+'&fecha='+fecha+'&hora='+hora;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_crearTempChat
 
	}
		);

}

function res_crearTempChat(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
}	

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////	
	
function enviarMsg(mensaje,fecha,hora,idUsuario,destino) { 
var url='lib/consulta_json.php';
var pars	= 'id_funcion=enviarMsg&mensaje='+mensaje+'&fecha='+fecha+'&hora='+hora+'&idUsuario='+idUsuario+'&destino='+destino;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_enviarMsg
 
	}
		);

}

function res_enviarMsg(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
inpMens = document.getElementById('mensaje');
inpMens.value="";
refrescarTablaChat();
}	

function refrescarDiv(destinatario){
window.setInterval("refrescarTablaChat("+destinatario+")",2000);	
}


	
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function carga_fecha(cantidadCheques){
	for(x=0;x<=cantidadCheques;x++){
	$j(function()
			{
				$j('.date-pick'+x).datePicker();
				$j('#start_date'+x).dpSetStartDate('2006-01-01');
				$j('#start_date'+x).dpSetEndDate();
				$j('#fechaVencimiento'+x).dpSetStartDate('2008-01-01');
				$j('#fechaVencimiento'+x).dpSetEndDate();
			})
	}
}

function Cargar_Fechas_Reportes(){
$j(function()
{
	$j('.date-pick').datePicker()
	$j('#start_date').bind(
		'dpClosed',
		function(e, selectedDates)
		{
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#end_date').dpSetStartDate(d.addDays(1).asString());
			}
		}
	);
	$j('#end_date').bind(
		'dpClosed',
		function(e, selectedDates)
		{
			var d = selectedDates[0];
			if (d) {
				d = new Date(d);
				$j('#start_date').dpSetEndDate(d.addDays(-1).asString());
			}
		}
	);
});      
	

}

function fechasValida(){
	 $j(document).ready(function()
			    {       
			    
			      $j('#start_date').datepicker(
			      { beforeShow:customRange,
			        dateFormat: 'yy-mm-dd',
			        minDate: '-2Y',
			        maxDate: '+5Y', 
			        changeMonth: true,
			        changeYear: true,
			        numberOfMonths: 1,
			        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
			        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 
			                     'Junio', 'Julio', 'Agosto', 'Septiembre', 
			                     'Octubre', 'Noviembre', 'Diciembre'],
			        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr',
			                          'May', 'Jun', 'Jul', 'Ago', 
			                           'Sep', 'Oct', 'Nov', 'Dic']  
			      });      
			      
			      $j('#end_date').datepicker(
			      { beforeShow:  customRange,
			        dateFormat: 'yy-mm-dd',
			        minDate: '-2Y',
			        maxDate: '+5Y', 
			        changeMonth: true,
			        changeYear: true,
			        numberOfMonths: 1,
			        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
			        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 
			                     'Junio', 'Julio', 'Agosto', 'Septiembre', 
			                     'Octubre', 'Noviembre', 'Diciembre'],
			        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr',
			                          'May', 'Jun', 'Jul', 'Ago', 
			                           'Sep', 'Oct', 'Nov', 'Dic']  
			      });        
			      
			      function customRange(input) {
					    return {
								maxDate: (input.id == "start_date" ?
					$j("#end_date").datepicker("getDate") : null),
								minDate: (input.id == "end_date" ?
					$j("#start_date").datepicker("getDate") : null)
								};
								
			      }		      
			      
			      });                    
	
}


function efectoObra(){
	Effect.toggle('div_obras', 'slide');
}

function efectoObraC(){
	Effect.toggle('div_obras', 'appear');
}

///////////////////////////////////////////////////////////////////////////////////////////////

function GuardarCookie (nombre, valor, caducidad) {  
    if(!caducidad)  
        caducidad = Caduca(0);  
  
    //crea la cookie: incluye el nombre, la caducidad y la ruta donde esta guardada  
    //cada valor esta separado por ; y un espacio  
    document.cookie = nombre + "=" + escape(valor) + "; expires=" + caducidad + "; path=/";  
}  
	
function Caduca(dias) {  
    var hoy = new Date();                                        //coge la fecha actual  
    var msEnXDias = eval(dias) * 24 * 60 * 60 * 1000;   //pasa los dias a mseg.  
    hoy.setTime(hoy.getTime() + msEnXDias);          //fecha de caducidad: actual + caducidad  
    return (hoy.toGMTString());  
}  
  
function BorrarCookie(nombre) {  
    //para borrar la cookie, se le pone una fecha del pasado mediante Caduca(-1)  
    document.cookie = nombre + "=; expires=" + Caduca(-1) + "; path=/";
}  
  
function IntroducirCookie(nombre) {  
    //establece la cookie: la caducidad es de 31 dias  
    var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
        GuardarCookie("Proyecto", nombre, _dias); 
}

///////////////////////////////////////////////////////////////////////////////////////////////

function IntroducirCookie2(nombre) {  
    //establece la cookie: la caducidad es de 31 dias  
    var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
        GuardarCookie("Proyecto", nombre, _dias); 
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function IntroducirCookie3(nombre) {  
    //establece la cookie: la caducidad es de 31 dias  
    var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
        GuardarCookie("Proyecto_repo", nombre, _dias); 
}

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function IntroducirCookie4(nombre) { 

    //establece la cookie: la caducidad es de 31 dias  
    var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
        GuardarCookie("Proyecto_repo", nombre, _dias); 
			 window.location.href='../biblioteca/administrador.php?go=home';
}

function IntroducirCookie5(nombre) { 

    //establece la cookie: la caducidad es de 31 dias  
    var _dias = Caduca(365);          //crea la fecha de caducidad si 31 dias   
        GuardarCookie("Proyecto", nombre, _dias); 
		window.location.href='../administrador.php?go=home'; 
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////



function crearTempChat(idUsuario,fecha,hora) { 
var url='lib/consulta_json.php';
var pars	= 'id_funcion=crearTempChat&idUsuario='+idUsuario+'&fecha='+fecha+'&hora='+hora;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_crearTempChat
 
	}
		);

}

function res_crearTempChat(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
}	

//////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarMapaProyecto(id_get)
	{		
		var method = 'post';
		var url = 'contenido/mantenedores/tablaAjaxMapaProyecto.php?id_get='+id_get+'&accion=dameLaTabla';
		//alert(url); 
		request.open(method,url);
		request.onreadystatechange = llenarrefrescarMapaProyecto;
		request.send(null);
	}

function llenarrefrescarMapaProyecto()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{					
			 div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';
			 div.innerHTML = request.responseText;
			// parent.win.close();
		}
	}
	
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function realizarInicioProyecto(idProyecto) { 
var url='lib/consulta_json.php';
var pars	= 'id_funcion=realizarInicioProyecto&idProyecto='+idProyecto;
//alert (pars);
var myAjax = new Ajax.Request(
	url,
	{
		method: 'post',
		parameters : pars,
	    onComplete: res_realizarInicioProyecto
 
	}
		);

}

function res_realizarInicioProyecto(originalRequest){
//alert(originalRequest.responseText);
eval("var respuesta=" + originalRequest.responseText);
refrescarTablaProyectos();
}	


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaModulo(modulo)
	{   
		var method = 'post';
		//if(modulo == 1){ var url = 'contenido/tablaAjaxEstudioCabida.php?accion=dameLaTabla'; } 
		//if(modulo == 2){ var url = 'contenido/tablaAjaxAnteproyecto.php?accion=dameLaTabla'; }
		var url = 'contenido/tablaAjaxModulos.php?modulo='+modulo+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaModulo;
		request.send(null);
	}

function llenarTablaModulo()
	{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
		}
	}
	
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaModulo2(modulo)
	{   
		var method = 'post';
		var url = 'contenido/tablaAjaxModulos.php?modulo='+modulo+'&accion=dameLaTabla';
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaModulo2;
		request.send(null);
	}

function llenarTablaModulo2()
	{
		var div = window.parent.document.getElementById('detalle');	
		if (request.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 div.style.background = '';	
			 div.innerHTML = request.responseText;	
			 parent.win.close();
		}
	}



jQuery.noConflict();
(function($) { 
  $(function() {
    $('.resumenLink').click(function(e){
		//alert('ready');							 
		e.preventDefault();								 
		$('.'+$(this).attr('href')).toggle();
						 
	});
  });
})(jQuery);

///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

var request = createAjax();

function refrescarTablaProyectos()
	{   
		var method = 'post';
		
		var proyecto = $j('#proyecto').val();
		var empresa = $j('#empresa').val();
		
		var url = 'contenido/mantenedores/tablaAjaxProyectos.php?accion=dameLaTabla&proyecto='+proyecto+'&empresa='+empresa;
		//alert(url);
		request.open(method,url);		
		request.onreadystatechange = llenarTablaProyectos;
		request.send(null);
	}

function llenarTablaProyectos()
{
		var div = document.getElementById('detalle');	
		if (request.readyState == 1)
		{	
			div.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{			
			 
			 div.innerHTML = request.responseText;	
		}
}

function traerDetalleProyectos()
{
		
		var proyecto = $j('#proyecto').val();
		var empresa  = $j('#empresa').val();
		
		var method = 'post';
		var url = 'contenido/tablaAjaxDetalleProyectos.php?&proyecto='+proyecto+'&empresa='+empresa+'&accion=dameLaTabla';
		//alert(url);   
		request.open(method,url);
		request.onreadystatechange = llenarTablaDetalleProyectos;
		request.send(null);	
}

function llenarTablaDetalleProyectos()
{
		var tabla = document.getElementById('proyectos');	
		if (request.readyState == 1)
		{	
			tabla.innerHTML = "<center><img src='imagenes/ajax.gif' height='50px'/></center>";			
		}
		if (request.readyState == 4)
		{				
			 tabla.innerHTML = request.responseText;	
		}
}

function cargarComuna()
{           
	    var idRegion = $j('#region').val(); 
		var url='lib/consulta_json.php';
		var pars	= 'id_funcion=cargarComuna&region='+idRegion; 
		//alert(pars);     
		var myAjax = new Ajax.Request(
		url,
		{ 
			method: 'post',
			parameters : pars,
			onComplete: llenar_lista_cargarComuna
		}
			);	
}
function llenar_lista_cargarComuna(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);

	var idMenu2 = document.getElementsByName("listaComunas")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     var op=document.createElement("option");
		 op.appendChild(document.createTextNode("comunas"));
		 op.setAttribute("value",0);
		 idMenu2.appendChild(op);
		 
         for (x=0;x<=(respuesta["menu"].length - 1);x++)
		 {
			 var op=document.createElement("option");
			 op.appendChild(document.createTextNode(respuesta["menu"][x]['comuna_nombre']));
			 op.setAttribute("value",respuesta["menu"][x]['comuna_codigo']);
			 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
			 idMenu2.appendChild(op);						
		 }
}	

function guardarTerreno()
{
	
	var region  			   = $j('#regionProyecto').val();	
	var comuna                 = $j('#comunaProyecto').val();
	var nombreTerreno          = $j('#nombreTerreno').val();
	var direccionTerreno       = $j('#direccionTerreno').val();
	var metrosCuadradosTerreno = $j('#metrosCuadradosTerreno').val();
	
	var nombreContacto 		   = $j('#nombreContacto').val();
	var direccionContacto      = $j('#direccionContacto').val();
	var celularContacto        = $j('#celularContacto').val();
	var correoContacto         = $j('#correoContacto').val();
	
	var nombrePropietario      = $j('#nombrePropietario').val();
	var telefonoPropietario   = $j('#telefonoPropietario').val();
	var celularPropietario     = $j('#celularPropietario').val();
	var correoPropietario      = $j('#correoPropietario').val();
	var observacionPropietario = $j('#observacionPropietario').val();
	
	var latitudTerreno         = $j('#latitudTerreno').val();
	var longitudTerreno        = $j('#longitudTerreno').val();
	var observacionTerreno     = $j('#observacionTerreno').val();
	
	if(region==''||nombreTerreno==''||direccionTerreno==''||metrosCuadradosTerreno==''||latitudTerreno==''||longitudTerreno=='')
	{
		ventanaDialogo('Verifique que los Campos con (*) no esten Nulos');
	}
	else
	{
		 var url='lib/consulta_json.php';
		 var pars ='id_funcion=guardarTerreno&comuna='+comuna+
		 '&nombreTerreno='+nombreTerreno+
		 '&direccionTerreno='+direccionTerreno+
		 '&metrosCuadradosTerreno='+metrosCuadradosTerreno+
		 '&latitudTerreno='+latitudTerreno+
		 '&longitudTerreno='+longitudTerreno+
		 '&observacionTerreno='+observacionTerreno+
		 '&nombreContacto='+nombreContacto+
		 '&direccionContacto='+direccionContacto+
		 '&celularContacto='+celularContacto+
		 '&correoContacto='+correoContacto+
		 '&nombrePropietario='+nombrePropietario+
		 '&telefonoPropietario='+telefonoPropietario+
		 '&celularPropietario='+celularPropietario+
		 '&correoPropietario='+correoPropietario+
		 '&observacionPropietario='+observacionPropietario; 
		 
		  var myAjax = new Ajax.Request(
		  url,
		  { 
			 method: 'post',
			 parameters : pars,
			 onComplete: res_guardarTerreno
		  }
			 );	
	}
}
function res_guardarTerreno(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		location.href="administrador.php?go=terrenos";
	}
}
function cargarTerrenos()
{  
	var accion = 'dameLaTabla';
	$j("#mantenedor").html("<br><br><center><img src='imagenes/ajax.gif' height='50px'/></center>");
				$j.post("contenido/mantenedores/tablaAjaxTerrenos.php",{
					accion  : accion
				},function(data){
					//alert(data);
					$j("#mantenedor").html(data);
				});	
}
function irActualizarTerreno(terreno_codigo)
{
	location.href="administrador.php?go=actualizarTerrenos&terreno="+terreno_codigo;
}


function irAterreno()
{
	location.href="administrador.php?go=mantenedorTerrenos";
}


function actualizarTerreno(terrenoCodigo)
{
	var region  			   = $j('#regionProyecto').val();	
	var comuna                 = $j('#comunaProyecto').val();
	var nombreTerreno          = $j('#nombreTerreno').val();
	var direccionTerreno       = $j('#direccionTerreno').val();
	var metrosCuadradosTerreno = $j('#metrosCuadradosTerreno').val();
	
	var nombreContacto 		   = $j('#nombreContacto').val();
	var direccionContacto      = $j('#direccionContacto').val();
	var celularContacto        = $j('#celularContacto').val();
	var correoContacto         = $j('#correoContacto').val();
	
	var nombrePropietario      = $j('#nombrePropietario').val();
	var telefonoPropietario   = $j('#telefonoPropietario').val();
	var celularPropietario     = $j('#celularPropietario').val();
	var correoPropietario      = $j('#correoPropietario').val();
	var observacionPropietario = $j('#observacionPropietario').val();
	
	var latitudTerreno         = $j('#latitudTerreno').val();
	var longitudTerreno        = $j('#longitudTerreno').val();
	var observacionTerreno     = $j('#observacionTerreno').val();
	
	if(region=='' ||nombreTerreno==''||direccionTerreno==''||metrosCuadradosTerreno==''||latitudTerreno==''||longitudTerreno=='')
	{
		ventanaDialogo('Verifique que los Campos con (*) no esten Nulos');
	}
	else
	{
		 var url='lib/consulta_json.php';
		 var pars ='id_funcion=actualizarTerreno&comuna='+comuna+
		 '&nombreTerreno='+nombreTerreno+
		 '&direccionTerreno='+direccionTerreno+
		 '&metrosCuadradosTerreno='+metrosCuadradosTerreno+
		 '&latitudTerreno='+latitudTerreno+
		 '&longitudTerreno='+longitudTerreno+
		 '&observacionTerreno='+observacionTerreno+
		 '&nombreContacto='+nombreContacto+
		 '&direccionContacto='+direccionContacto+
		 '&celularContacto='+celularContacto+
		 '&correoContacto='+correoContacto+
		 '&nombrePropietario='+nombrePropietario+
		 '&telefonoPropietario='+telefonoPropietario+
		 '&celularPropietario='+celularPropietario+
		 '&correoPropietario='+correoPropietario+
		 '&observacionPropietario='+observacionPropietario+
		 '&terrenoCodigo='+terrenoCodigo; 
		 
		  var myAjax = new Ajax.Request(
		  url,
		  { 
			 method: 'post',
			 parameters : pars,
			 onComplete: res_actualizarTerreno
		  }
			 );	
	}
	
	
}
function res_actualizarTerreno(originalRequest)
{
	///alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		location.href="administrador.php?go=terrenos";
	}
}

function irMantenedorProyecto()
{
	location.href="administrador.php?go=mantenedorProyectos";
} 

function guardarProyecto()
{
	var nombreProyecto  	 			= $j('#nombreProyecto').val();	
	var direccionProyecto  	 			= $j('#direccionProyecto').val();	
	var regionProyecto  	 			= $j('#regionProyecto').val();	
	var comunaProyecto  	 			= $j('#comunaProyecto').val();	
	var inmobiliariaProyecto  	 		= $j('#inmobiliariaProyecto').val();	
	var rutInmobiliariaProyecto  		= $j('#rutInmobiliariaProyecto').val();	
	var rolSImpuestosProyecto  	 		= $j('#rolSImpuestosProyecto').val();	
	var contructoraProyecto  	 		= $j('#contructoraProyecto').val();	
	var arquitectoProyecto  	 		= $j('#arquitectoProyecto').val();	
	var revisorInternoProyecto  		= $j('#revisorInternoProyecto').val();	
	var revisorExternoProyecto  		= $j('#revisorExternoProyecto').val();	
	var calculistaProyecto  	 		= $j('#calculistaProyecto').val();	
	var constructorProyecto  	 		= $j('#constructorProyecto').val();
	var bancoProyecto  	 				= $j('#bancoProyecto').val();
	var etapaProyecto  	 				= $j('#etapaProyecto').val();
	var observacionProyecto  	 		= $j('#observacionProyecto').val();
	var fiscalia 						= $j('#fiscalia').val();
	var arquitectura_ingenieria			= $j('#aingenieria').val();
	var valorTerrenoProyecto			= $j('#valorTerrenoProyecto').val();

	var latitudProyecto  	 			= $j('#latitudProyecto').val();
	var longitudProyecto  	 			= $j('#longitudProyecto').val();
	var observacionUbicacionProyecto	= $j('#observacionUbicacionProyecto').val();
	
	var mt2TerrenoProyecto  	 		= $j('#mt2TerrenoProyecto').val();
	var mt2ContruidosProyecto  	 		= $j('#mt2ContruidosProyecto').val();
	var mt2VentaProyecto  	 			= $j('#mt2VentaProyecto').val();
	var mt2ComunProyecto  	 			= $j('#mt2ComunProyecto').val();
	var mt2TerrazasDeptosProyecto  		= $j('#mt2TerrazasDeptosProyecto').val();
	var mt2TerrazasComunProyecto  		= $j('#mt2TerrazasComunProyecto').val();
	var mt2SubterraneoProyecto  		= $j('#mt2SubterraneoProyecto').val();
	var mt2AreasVerdeProyecto  	 		= $j('#mt2AreasVerdeProyecto').val();
	var numeroPisosProyecto  	 		= $j('#numeroPisosProyecto').val();
	var ocupacionSueloProyecto  		= $j('#ocupacionSueloProyecto').val();
	var constructividadProyecto  		= $j('#constructividadProyecto').val();
	
	var cantidad1DormProyecto  	 		= $j('#cantidad1DormProyecto').val();
	var cantidad2DormProyecto  	 		= $j('#cantidad2DormProyecto').val();
	var cantidad3DormProyecto  	 		= $j('#cantidad3DormProyecto').val();
	var cantidad1AmbProyecto  	 		= $j('#cantidad1AmbProyecto').val();
	var loftProyecto  	 				= $j('#loftProyecto').val();
	var localProyecto  	 				= $j('#localProyecto').val();
	var totalDeptosProyecto  	    	= $j('#totalDeptosProyecto').val();
	var bodegasProyecto  	 			= $j('#bodegasProyecto').val();
	var estacionamientosProyecto  	 	= $j('#estacionamientosProyecto').val();
	var estacionamientosMinProyecto     = $j('#estacionamientosMinProyecto').val();
	var estacionamientosVisitaProyecto  = $j('#estacionamientosVisitaProyecto').val();
	var totalEstacionamientoProyecto    = $j('#totalEstacionamientoProyecto').val();
	
	var url='lib/consulta_json.php';
	var pars ='id_funcion=guardarProyecto&nombreProyecto='+nombreProyecto+
	'&direccionProyecto='+direccionProyecto+
	'&regionProyecto='+regionProyecto+
	'&comunaProyecto='+comunaProyecto+
	'&inmobiliariaProyecto='+inmobiliariaProyecto+
	'&rutInmobiliariaProyecto='+rutInmobiliariaProyecto+
	'&rolSImpuestosProyecto='+rolSImpuestosProyecto+
	'&contructoraProyecto='+contructoraProyecto+
	'&arquitectoProyecto='+arquitectoProyecto+
	'&revisorInternoProyecto='+revisorInternoProyecto+
	'&revisorExternoProyecto='+revisorExternoProyecto+
	'&calculistaProyecto='+calculistaProyecto+
	'&constructorProyecto='+constructorProyecto+
	'&bancoProyecto='+bancoProyecto+
	'&etapaProyecto='+etapaProyecto+
	'&latitudProyecto='+latitudProyecto+
	'&longitudProyecto='+longitudProyecto+
	'&observacionUbicacionProyecto='+observacionUbicacionProyecto+
	'&mt2TerrenoProyecto='+mt2TerrenoProyecto+
	'&mt2ContruidosProyecto='+mt2ContruidosProyecto+
	'&mt2VentaProyecto='+mt2VentaProyecto+
	'&mt2ComunProyecto='+mt2ComunProyecto+
	'&mt2TerrazasDeptosProyecto='+mt2TerrazasDeptosProyecto+
	'&mt2TerrazasComunProyecto='+mt2TerrazasComunProyecto+
	'&mt2SubterraneoProyecto='+mt2SubterraneoProyecto+
	'&mt2AreasVerdeProyecto='+mt2AreasVerdeProyecto+
	'&numeroPisosProyecto='+numeroPisosProyecto+
	'&ocupacionSueloProyecto='+ocupacionSueloProyecto+
	'&constructividadProyecto='+constructividadProyecto+
	'&cantidad1DormProyecto='+cantidad1DormProyecto+
	'&cantidad2DormProyecto='+cantidad2DormProyecto+
	'&cantidad3DormProyecto='+cantidad3DormProyecto+
	'&cantidad1AmbProyecto='+cantidad1AmbProyecto+
	'&loftProyecto='+loftProyecto+
	'&localProyecto='+localProyecto+
	'&totalDeptosProyecto='+totalDeptosProyecto+
	'&bodegasProyecto='+bodegasProyecto+
	'&estacionamientosProyecto='+estacionamientosProyecto+
	'&estacionamientosMinProyecto='+estacionamientosMinProyecto+
	'&estacionamientosVisitaProyecto='+estacionamientosVisitaProyecto+
	'&totalEstacionamientoProyecto='+totalEstacionamientoProyecto+
	'&fiscalia='+fiscalia+
	'&observacionProyecto='+observacionProyecto+
	'&arquitectura_ingenieria='+arquitectura_ingenieria+
	'&valorTerrenoProyecto='+valorTerrenoProyecto;
	
	if(nombreProyecto==''||direccionProyecto==''||regionProyecto==''||comunaProyecto==''||inmobiliariaProyecto==''||rutInmobiliariaProyecto==''||contructoraProyecto==''
	||arquitectoProyecto==''||bancoProyecto==''||etapaProyecto==''||revisorInternoProyecto==''||revisorExternoProyecto==''||fiscalia==''||valorTerrenoProyecto==''
	||arquitectura_ingenieria==''||calculistaProyecto==''||rolSImpuestosProyecto==''||constructorProyecto=='')
	{
		ventanaDialogo('Los campos con (*) Son Obligatorios');
	}
	else
	{
		 var myAjax = new Ajax.Request(
		 url,
		 { 
			 method: 'post',
			 parameters : pars,
			 onComplete: res_guardarProyecto
		 });
	}
	 //alert(pars);	
}

function res_guardarProyecto(originalRequest)
{
	
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		alert('Proyecto Guardado con Exito!!')
		location.href='administrador.php?go=proyectos';
	}
	
	
	
	
	
}

function cargarComuna_dos()
{           
	    var idRegion = $j('#regionProyecto').val(); 
		var url='lib/consulta_json.php';
		var pars	= 'id_funcion=cargarComuna&region='+idRegion; 
		//alert(pars);     
		var myAjax = new Ajax.Request(
		url,
		{ 
			method: 'post',
			parameters : pars,
			onComplete: llenar_lista_cargarComuna_dos
		}
			);	
}
function llenar_lista_cargarComuna_dos(originalRequest)
{
	eval("var respuesta=" + originalRequest.responseText);

	var idMenu2 = document.getElementsByName("comunaProyecto")[0];
	if (idMenu2.hasChildNodes()==true) while (idMenu2.firstChild) idMenu2.removeChild(idMenu2.firstChild);
	     var op=document.createElement("option");
		 op.appendChild(document.createTextNode("comunas"));
		 op.setAttribute("value",0);
		 idMenu2.appendChild(op);
		 
         for (x=0;x<=(respuesta["menu"].length - 1);x++)
		 {
			 var op=document.createElement("option");
			 op.appendChild(document.createTextNode(respuesta["menu"][x]['comuna_nombre']));
			 op.setAttribute("value",respuesta["menu"][x]['comuna_codigo']);
			 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
			 idMenu2.appendChild(op);						
		 }
}	

function irActualizarProyecto(proyecto_codigo)
{
	location.href="administrador.php?go=actualizarProyecto&pyt="+proyecto_codigo;
}

function actualizarProyecto(proyecto_codigo)
{
	var nombreProyecto  	 			= $j('#nombreProyecto').val();	
	var direccionProyecto  	 			= $j('#direccionProyecto').val();	
	var regionProyecto  	 			= $j('#regionProyecto').val();	
	var comunaProyecto  	 			= $j('#comunaProyecto').val();	
	var inmobiliariaProyecto  	 		= $j('#inmobiliariaProyecto').val();	
	var rutInmobiliariaProyecto  		= $j('#rutInmobiliariaProyecto').val();	
	var rolSImpuestosProyecto  	 		= $j('#rolSImpuestosProyecto').val();	
	var contructoraProyecto  	 		= $j('#contructoraProyecto').val();	
	var arquitectoProyecto  	 		= $j('#arquitectoProyecto').val();	
	var revisorInternoProyecto  		= $j('#revisorInternoProyecto').val();	
	var revisorExternoProyecto  		= $j('#revisorExternoProyecto').val();	
	var calculistaProyecto  	 		= $j('#calculistaProyecto').val();	
	var constructorProyecto  	 		= $j('#constructorProyecto').val();
	var bancoProyecto  	 				= $j('#bancoProyecto').val();
	var etapaProyecto  	 				= $j('#etapaProyecto').val();
	var observacionProyecto  	 		= $j('#observacionProyecto').val();
	var fiscalia 						= $j('#fiscalia').val();
	var arquitectura_ingenieria			= $j('#aingenieria').val();
	var valorTerrenoProyecto			= $j('#valorTerrenoProyecto').val();
	
	var latitudProyecto  	 			= $j('#latitudProyecto').val();
	var longitudProyecto  	 			= $j('#longitudProyecto').val();
	var observacionUbicacionProyecto	= $j('#observacionUbicacionProyecto').val();
	
	var mt2TerrenoProyecto  	 		= $j('#mt2TerrenoProyecto').val();
	var mt2ContruidosProyecto  	 		= $j('#mt2ContruidosProyecto').val();
	var mt2VentaProyecto  	 			= $j('#mt2VentaProyecto').val();
	var mt2ComunProyecto  	 			= $j('#mt2ComunProyecto').val();
	var mt2TerrazasDeptosProyecto  		= $j('#mt2TerrazasDeptosProyecto').val();
	var mt2TerrazasComunProyecto  		= $j('#mt2TerrazasComunProyecto').val();
	var mt2SubterraneoProyecto  		= $j('#mt2SubterraneoProyecto').val();
	var mt2AreasVerdeProyecto  	 		= $j('#mt2AreasVerdeProyecto').val();
	var numeroPisosProyecto  	 		= $j('#numeroPisosProyecto').val();
	var ocupacionSueloProyecto  		= $j('#ocupacionSueloProyecto').val();
	var constructividadProyecto  		= $j('#constructividadProyecto').val();
	
	var cantidad1DormProyecto  	 		= $j('#cantidad1DormProyecto').val();
	var cantidad2DormProyecto  	 		= $j('#cantidad2DormProyecto').val();
	var cantidad3DormProyecto  	 		= $j('#cantidad3DormProyecto').val();
	var cantidad1AmbProyecto  	 		= $j('#cantidad1AmbProyecto').val();
	var loftProyecto  	 				= $j('#loftProyecto').val();
	var localProyecto  	 				= $j('#localProyecto').val();
	var totalDeptosProyecto  	    	= $j('#totalDeptosProyecto').val();
	var bodegasProyecto  	 			= $j('#bodegasProyecto').val();
	var estacionamientosProyecto  	 	= $j('#estacionamientosProyecto').val();
	var estacionamientosMinProyecto     = $j('#estacionamientosMinProyecto').val();
	var estacionamientosVisitaProyecto  = $j('#estacionamientosVisitaProyecto').val();
	var totalEstacionamientoProyecto    = $j('#totalEstacionamientoProyecto').val();
	
	var url='lib/consulta_json.php';
	var pars ='id_funcion=actualizarProyecto&nombreProyecto='+nombreProyecto+
	'&direccionProyecto='+direccionProyecto+
	'&regionProyecto='+regionProyecto+
	'&comunaProyecto='+comunaProyecto+
	'&inmobiliariaProyecto='+inmobiliariaProyecto+
	'&rutInmobiliariaProyecto='+rutInmobiliariaProyecto+
	'&rolSImpuestosProyecto='+rolSImpuestosProyecto+
	'&contructoraProyecto='+contructoraProyecto+
	'&arquitectoProyecto='+arquitectoProyecto+
	'&revisorInternoProyecto='+revisorInternoProyecto+
	'&revisorExternoProyecto='+revisorExternoProyecto+
	'&calculistaProyecto='+calculistaProyecto+
	'&constructorProyecto='+constructorProyecto+
	'&bancoProyecto='+bancoProyecto+
	'&etapaProyecto='+etapaProyecto+
	'&latitudProyecto='+latitudProyecto+
	'&longitudProyecto='+longitudProyecto+
	'&observacionUbicacionProyecto='+observacionUbicacionProyecto+
	'&mt2TerrenoProyecto='+mt2TerrenoProyecto+
	'&mt2ContruidosProyecto='+mt2ContruidosProyecto+
	'&mt2VentaProyecto='+mt2VentaProyecto+
	'&mt2ComunProyecto='+mt2ComunProyecto+
	'&mt2TerrazasDeptosProyecto='+mt2TerrazasDeptosProyecto+
	'&mt2TerrazasComunProyecto='+mt2TerrazasComunProyecto+
	'&mt2SubterraneoProyecto='+mt2SubterraneoProyecto+
	'&mt2AreasVerdeProyecto='+mt2AreasVerdeProyecto+
	'&numeroPisosProyecto='+numeroPisosProyecto+
	'&ocupacionSueloProyecto='+ocupacionSueloProyecto+
	'&constructividadProyecto='+constructividadProyecto+
	'&cantidad1DormProyecto='+cantidad1DormProyecto+
	'&cantidad2DormProyecto='+cantidad2DormProyecto+
	'&cantidad3DormProyecto='+cantidad3DormProyecto+
	'&cantidad1AmbProyecto='+cantidad1AmbProyecto+
	'&loftProyecto='+loftProyecto+
	'&localProyecto='+localProyecto+
	'&totalDeptosProyecto='+totalDeptosProyecto+
	'&bodegasProyecto='+bodegasProyecto+
	'&estacionamientosProyecto='+estacionamientosProyecto+
	'&estacionamientosMinProyecto='+estacionamientosMinProyecto+
	'&estacionamientosVisitaProyecto='+estacionamientosVisitaProyecto+
	'&totalEstacionamientoProyecto='+totalEstacionamientoProyecto+
	'&fiscalia='+fiscalia+
	'&observacionProyecto='+observacionProyecto+
	'&arquitectura_ingenieria='+arquitectura_ingenieria+
	'&valorTerrenoProyecto='+valorTerrenoProyecto+
	'&proyecto_codigo='+proyecto_codigo;
	
	if(nombreProyecto==''||direccionProyecto==''||regionProyecto==''||comunaProyecto==''||inmobiliariaProyecto==''||rutInmobiliariaProyecto==''||contructoraProyecto==''
	||arquitectoProyecto==''||bancoProyecto==''||etapaProyecto==''||revisorInternoProyecto==''||revisorExternoProyecto==''||fiscalia==''||valorTerrenoProyecto==''
	||arquitectura_ingenieria==''||calculistaProyecto==''||rolSImpuestosProyecto==''||constructorProyecto=='')
	{
		ventanaDialogo('Los campos con (*) Son Obligatorios');
	}
	else
	{
		var myAjax = new Ajax.Request(
		 url,
		 { 
			 method: 'post',
			 parameters : pars,
			 onComplete: res_actualizarProyecto
		 });	
	}
	 //alert(pars);
}
function res_actualizarProyecto(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);
	if(respuesta==1)
	{
		alert('Actualizacion Realizada con Exito!!');
		location.href='administrador.php?go=proyectos';
	}
}

function cargarComuna_tres(comuna)
{           
	    var idRegion = $j('#regionProyecto').val(); 
		var url='lib/consulta_json.php';
		var pars	= 'id_funcion=cargarComunaDos&comuna='+comuna; 
		//alert(pars);     
		var myAjax = new Ajax.Request(
		url,
		{ 
			method: 'post',
			parameters : pars,
			onComplete: llenar_lista_cargarComuna_tres
		}
			);	
}
function llenar_lista_cargarComuna_tres(originalRequest)
{
	//alert(originalRequest.responseText);
	eval("var respuesta=" + originalRequest.responseText);

	var idMenu2 = document.getElementsByName("comunaProyecto")[0];
	     for (x=0;x<=(respuesta["menu"].length-1);x++)
		 {
			 var op=document.createElement("option");
			 op.appendChild(document.createTextNode(respuesta["menu"][x]['comuna_nombre']));
			 op.setAttribute("value",respuesta["menu"][x]['comuna_codigo']);
			 if(respuesta["menu"][x][0]==respuesta["menu"])op.setAttribute("selected","selected");						
			 idMenu2.appendChild(op);	 					
		 }	
}	

function irMantencionHitos(proyecto)
{
	location.href='administrador.php?go=mantencionHitosProyectos&id_get='+proyecto;
}

function verCurvas(proyecto)
{
	location.href='administrador.php?go=curvasDeAvance&id_get='+proyecto;
}

function cargarPartidas(capituloCodigo,proyecto)
{
	
	var accion='dameLaTabla';
	
	$j("#partidas").html("<br><br><center><img src='imagenes/ajax.gif' height='50px'/></center>");
	
	$j.post("contenido/mantenedores/tablaAjaxPartidaCapitulo.php",{
					accion  		: accion,
					capituloCodigo  : capituloCodigo,
					proyecto 		: proyecto
				},function(data){
					//alert(data);
					
					
					$j("#partidas").html(data);	
				});
}
function buscarcheckboxvalues(){
	
	jQuery.fn.getCheckboxValues = function(){
	    var values = [];	
	    var i = 0;
	    this.each(function(){
	       values[i++] = $j(this).val();
	    });	
	    return values;
	} 	
	 
	var arr = $j("input:checked").getCheckboxValues();
}

function cargarGrafico(proyecto,opcion,image_data)
{
	buscarcheckboxvalues();	 
	var arr = $j("input:checked").getCheckboxValues();
	//alert(arr);
	
	$j("#mantenedorGrafico").html("<br><br><center><img src='imagenes/ajax.gif' height='50px'/></center>");
	$j.post("contenido/mantenedores/tablaAjaxGraficoPartida.php",{
					proyecto		:proyecto,   
					partida			:arr,
					src				:image_data,
					opcion			:opcion	 
		},function(data){  
					//alert(data);
					$j("#mantenedorGrafico").html(data);
		            guardarImagenPlanificacion();
				});
}

function descargarGraficoImagen()
{
   // var partida  	 		= $j('#partida').val();
	location.href="imagenGraficoDescargar.php";
}


function guardarImagenPlanificacion()
{
    var image_data = line2.canvas.toDataURL("image/png");
    $j.post("imagenGrafico.php", { 
    		src      : image_data
    		} );
}



