// JavaScript Document Sistema de Reservas

var op =0.2;
var op2 = 0.2;
var ver= true;
var tops=110;
var lefts=120;
var widths=790;
var heights=350;
var className="alphacube"; 
var blurClassName="blur_os_x";
var carpeta="administrador_ventanas.php?go="; 	
	
function ventana(opcion,opcion2,opcion3,opcion4,opcion5)
{
switch(opcion)
{
case 1:
  var titulo="Actualizar Eventos";
  var pagina=carpeta+"mantenedorEventos&id_get="+opcion2;
  var tops=180;
  var lefts=320;
  var widths=450;
  var heights=280;
  break; 
  
case 2:
  var titulo="Bitacora de Hito";
  var pagina=carpeta+"bitacora&id_get="+opcion2+"&hitoproy_codigo="+opcion3+"&modulo_codigo="+opcion4;
  var tops=120;
  var lefts=220;
  var widths=850;
  var heights=500;
  break; 
  
case 3:
  var titulo="Hitos Proyecto ";
  var pagina=carpeta+"operacionPrecedeHitos&opcion="+opcion+"&id_get="+opcion2+"&opcion=modificar";
  var tops=200;
  var lefts=320;
  var widths=450;
  var heights=380;
  break; 
  
case 4:
	  var titulo="Actualizar Eventos Proyecto";
	  var pagina=carpeta+"mantenedorEventosProyecto&id_get="+opcion2;
	  var tops=200;
	  var lefts=320;
	  var widths=450;
	  var heights=280;
	  break; 	  
case 5:
  var titulo="Bitacora de Hito";
  var pagina=carpeta+"bitacora&id_get="+opcion2+"&hitoproy_codigo="+opcion3+"&modulo_codigo="+opcion4;
  var tops=200;
  var lefts=320;
  var widths=450;
  var heights=380;
  break; 

case 6:
  var titulo="Mapa Proyecto";
  var pagina=carpeta+'mapaProyecto&direccion='+opcion2;
  
  var tops=200;
  var lefts=320;
  var widths=600;
  var heights=470;
  break; 

case 7:
  var titulo="Hitos Proyecto ";
  var pagina=carpeta+"operacionPrecedeHitosProy&opcion="+opcion3+"&id_get="+opcion2+"&moduloproy_codigo="+opcion4;
  var tops=200;
  var lefts=320;
  var widths=450;
  var heights=380;
  break;
  
case 8:
	  var titulo="Bitacora de Hito";
	  var pagina=carpeta+"bitacoraEdita&id_get="+opcion2+"&hitoproy_codigo="+opcion3+"&modulo_codigo="+opcion4;
	  var tops=200;
	  var lefts=320;
	  var widths=450;
	  var heights=380;
	  break;  
	  
case 9:
	  var titulo="Bitacora Proyecto";
	  var pagina=carpeta+"bitacoraVista&id_get="+opcion2;
	  var tops=200;
	  var lefts=320;
	  var widths=550;
	  var heights=380;
	  ver=false;
	  break;  

case 10:
	  var titulo="Ficha Proyecto";
	  var pagina=carpeta+"operacionMantenedorProyectosVista&id_get="+opcion2;
	  var tops=200;
	  var lefts=320;
	  var widths=730;
	  var heights=280;
	  ver=false;
	  break; 	
case 11:

	  var titulo="Ficha Proyecto";
	  var pagina=carpeta+"detalleProyecto&proyecto="+opcion2;
	  var tops=200;
	  var lefts=320;
	  var widths=900;
	  var heights=280;
	  ver=false;
	  break; 
	  	
case 12:
  var titulo="Mapa Terreno";
  var pagina=carpeta+'mapaTerreno&direccion='+opcion2;
  
  var tops=200;
  var lefts=320;
  var widths=600;
  var heights=470;
  break; 	
  
case 13:
	  var titulo="Ficha Terreno";
	  var pagina=carpeta+"detalleTerreno&terreno_codigo="+opcion2;
	  var tops=200;
	  var lefts=450;
	  var widths=800;
	  var heights=280;
	  ver=false;
	  break;     	    

case 14:
	  var titulo="Ficha Terreno";
	  var pagina=carpeta+'obras';
	  var tops=200;
	  var lefts=450;
	  var widths=400;
	  var heights=280;
	  ver=false;
	  break;     	    
    	    
}
       
		 $j("#modal").dialog(
	   	{ 
	       		title : titulo,
	            modal: true,
	            top :100,
                draggable: false,
                resizable: false,
		        width: widths,
		        position:'center' 
	    } 
	   );
		$j("#ventanasdiv").html("<br><center><img src='imagenes/ajax.gif' height='50px'/></center>");
		$j.post(pagina,function(data){
						//alert(data);
						$j("#ventanasdiv").html(data);
		});				
}

function sistemas()
{
	
	pagina="administrador_ventanas.php?go=sistemas";
	var titulo="Sistemas";
	if($j(document).width() < 500){ var ancho = $j(document).width()-100;  }
		else{ var ancho = 'auto'; }
		
		
	   $j("#modal").dialog(
	   	{ 
	       		title : titulo,
	            modal: true,
	            top :100,
                draggable: false,
                resizable: false,
		        width: ancho,
		        position:'center' 
	    } 
	   );
	    $j("#ventanasdiv").html("<br><center><img src='imagenes/img/ajax.gif' height='50px'/></center>");
	   	$j.post(pagina,function(data){
			//alert(data);
			$j("#ventanasdiv").html(data);
		});
}

function obras()
{
	 $j("#ventanasdiv").css("display","hide");
	pagina="administrador_ventanas.php?go=obras";
	var titulo="Sistemas";
	if($j(document).width() < 500){ var ancho = $j(document).width()-100;  }
		else{ var ancho = 'auto'; }
		
	  
		
	   $j("#modal").dialog(
	   	{ 
	       		title : titulo,
	            modal: true,
	            top :100,
                draggable: false,
                resizable: false,
		        width: ancho,
		        position:'center' 
	    } 
	   );
	    $j("#ventanasdiv").html("<br><center><img src='imagenes/img/ajax.gif' height='50px'/></center>");
	   	$j.post(pagina,function(data){
			//alert(data);
			
			$j("#ventanasdiv").html(data);
		});
}



	
function ventanaDialogo(textomensaje){
var mensaje = textomensaje;
   $j("#dialogo").text(mensaje);
   $j("#alert").dialog({
       autoOpen: true,
       		title :"Mensaje de Confirmacion",
            width: 300,
            height: 200,
            modal: true,
            position:"center",
            zIndex:3999,
        buttons: {
            "Aceptar": function(){
            	$j(this).dialog('close');  
            }
        }
    });
}	
	
	
	
	
/*	
function ventanaDialegs2(idProyecto){

opcion=Dialog.confirm("� Esta Seguro que desea Iniciar Proyecto ?", 
			   {className: "alphacube", blurClassName: "blur_os_x", width:300, 
			   okLabel: "Si", cancelLabel: "No", buttonClass: "myButtonClass", 
			   id: "myDialogId", cancel:function(win) { return false; }, 
			   ok:function(win) { realizarInicioProyecto(idProyecto); return true;} }); 	
opcion.show(); 
opcion.refresh() 
}
*/

function ventanaDialegs2(idProyecto){
var mensaje = " Esta Seguro que desea Iniciar Proyecto ?";
   $j("#dialogo").text(mensaje);
   $j("#alert").dialog({
       autoOpen: true,
       		title :"Mensaje de Confirmacion",
            width: 300,
            height: 200,
            modal: true,
            position:"center",
            zIndex:3999,
        buttons: {
            "Aceptar": function(){
            	
            	realizarInicioProyecto(idProyecto);
            	$j(this).dialog('close');
                
            },
            "Cancelar": function(){
            	//cerrar ventana
                $j(this).dialog('close');
            }
        }
    });
}



