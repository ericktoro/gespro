<?PHP
//$base6->debug= true;

$sql="  SELECT 
		  hito.hito_codigo,
		  hito.hito_nombre,
		  hito.hito_orden,
		  hito.hito_precede,
		  modulo.modulo_nombre
		FROM
		  modulo
		  INNER JOIN hito ON (`modulo`.modulo_codigo = hito.modulo_codigo)
		ORDER BY modulo.modulo_orden DESC,hito.hito_orden DESC";
$resultado= $base6->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base6->GetArray($sql);

 
	 
$contenido.='<center>
             <div class="well">
             <h2>Listado de Hitos</h2>
			 <hr>
			 <table width="97%"><tr><td align="left">
             <form id="form5" action="?go=operacionMantenedorHitos" method="post" 
			 <button class="btn btn-primary" name="nuevo"><i class="icon-ok icon-white"></i>&nbsp;Nuevo</button> 
			 <input type="hidden" name="opcion" value="nuevo">
			 </form>
			 </td>
			 </tr>
			 </table>';	
			  
			 			 			 
$contenido.='<center>
<table width="97%"  class="table table-bordered table-striped" >

               <tr>
				  <td width="5%" style="text-align:center"><b>Codigo</b></td>
                  <td width="20%"><b>Descripcion</b></td>
			      <td width="15%"><b>Modulo</b></td>
                  <td width="5%" style="text-align:center"><b>Orden</b></td>
				  <td width="5%" style="text-align:center"><b>Predecesor</b></td>
				  <td width="8%"></td>
				  <td width="8%"></td>
				  <td width="8%"></td>
               </tr>
			   
              ';
   
foreach($results AS $result)
{

$contenido.=' <tr height="25">
                   <td style="text-align:center">'.$result['hito_codigo'].' </td>
                   <td  align="left">'.$result['hito_nombre'] .' </td>
				   <td  align="left">'.$result['modulo_nombre'] .' </td>
                   <td style="text-align:center">'.$result['hito_orden'].' </td>
                   <td style="text-align:center">'.$result['hito_precede'].' </td>                   
				   <form id="form3" action="?go=operacionMantenedorHitos" method=post >
				   <td style="text-align:center">
				   
				   <button class="btn btn-primary" name="nuevo"><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button> 

				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['hito_codigo'].'">
				   </td>
				   </form>
				    <form id="form3" action="?go=operacionMantenedorHitos" method=post >
				   <td style="text-align:center">

				   <button class="btn btn-primary" name="nuevo"><i class="icon-remove icon-white"></i>&nbsp;Eliminar</button> 	
				   
				     
				   <input type="hidden" name="opcion" value="eliminar">
				   <input type="hidden" name="id_get" value="'.$result['hito_codigo'].'">
				   </td>
				   </form>
				   <td style="text-align:center"> 
				   
				    <button class="btn btn-primary" name="nuevo" onclick="ventana(1,'.$result['hito_codigo'].')"><i class=" icon-share icon-white"></i>&nbsp;Visaciones</button> 	
				   
				   </td>
				   </tr>';
}


$contenido .='<tr height="25"><td colspan="8"  style="text-align:center"><b>Numero de registros encontrados:  '. $cuenta_registros . '</b></td></tr></table>
              
              </center>
              </div>';	

?>