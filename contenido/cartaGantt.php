<?PHP
$operacion=$_REQUEST["operacion"];
$opcion=$_REQUEST["opcion"];
$id_get=($_GET['idGet'])?$_GET['idGet']:$_COOKIE['Proyecto'];
$sql="call calculaProyecto3($id_get)";
include("cartaGanttImagen2.php");
$sql="  SELECT * FROM proyecto WHERE proyecto_codigo=$id_get";
$proyecto= $base6->GetRow($sql);
$base11->Execute($sql);
$funcionesJquery='
$j("#ganttDerecha").scroll(function(){
    $j("#ganttIzquierda").scrollTop($j("#ganttDerecha").scrollTop());
    $j("#ganttDerecha2").scrollLeft($j("#ganttDerecha").scrollLeft());
});';




$contenido.='<center>
             <div STYLE="width:95%"; >
             <fieldset>
             <legend>Carta Gantt Proyecto '.$proyecto['proyecto_nombre'].'</legend>
             <a href="download.php?direcionArchivo='.$imagenOrigen.'" target="_blank" ><b class="letra_menu">Descargar Carta Gantt<b></a>
			 <br>
			 	 <div id="ganttIzquierda2" style="overflow: auto; float: left; height: 105px; overflow-y:hidden; overflow-x:hidden;"><img src="'.$imagenActividades2.'"  /></div>
				 <div id="ganttDerecha2"   style="overflow: auto; float: left; height: 105px; overflow-y:hidden; overflow-x:hidden; width: 900px; "><img src="'.$imagenFechas2.'"  /></div>
			 	 <div id="ganttIzquierda" style="overflow: auto; float: left; height: 450px; overflow-y:hidden; overflow-x:hidden;"><img src="'.$imagenActividades.'"  /></div>
				 <div id="ganttDerecha"   style="overflow: auto; float: left; height: 467px; width: 917px; "><img src="'.$imagenFechas.'"  /></div>			 
			 </fieldset>
			 </div>
			 </center>
			 ';		
 
 
  

?>
