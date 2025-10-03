<?PHP
//$base->debug= true;

$sql="SELECT * FROM modulo ";
$resultado= $base6->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base6->GetArray($sql);
	 	 
$contenido.='<center>
             
             <div class="well">
             <h2>Listado de Modulos</h2>
			 <hr>
			 <table width="97%">
			 <tr>
				 <td align="left">
	             	<form id="form5" action="?go=operacionMantenedorModulos" method="post" >
	             	
	             	
					 <button class="btn btn-primary" name="nuevo"><i class="icon-ok icon-white"></i>&nbsp;Nuevo</button> 
					
				 	<input type="hidden" name="opcion" value="nuevo">
				 </form>
				 </td>
			 </tr>
			 </table>
			 ';		
			 			 
$contenido.='<center><table class="table table-bordered table-striped">
               
               <tr>
				  <td width="5%" style="text-align:center"><b>Codigo</b></td>
                  <td width="15%"><b>Descripcion</b></td>
				  <td width="5%" style="text-align:center"><b>Orden</b></td>
				  <td width="5%"></td>
               </tr>';
   
foreach($results AS $result)
{

$contenido.=' <tr height="25">
                   <td class="total" style="text-align:center">'.$result['modulo_codigo'].' </td>
                   <td class="total" align="left">'.$result['modulo_nombre'] .' </td>
				   <td class="total" style="text-align:center">'.$result['modulo_orden'].' </td>
				   <form id="form3" action="?go=operacionMantenedorModulos" method=post >
				   <td  style="text-align:center">
				   <button class="btn btn-primary" name="nuevo"><i class="icon-refresh icon-white"></i>&nbsp;Modificar</button> 
				   <input type="hidden" name="opcion" value="modificar">
				   <input type="hidden" name="id_get" value="'.$result['modulo_codigo'].'">
				   </td>
				   </form>
				   </tr>';
}

$contenido .='<tr height="25"><td colspan="4" style="text-align:center" height="25"><b>Numero de registros encontrados:  '. $cuenta_registros . '</b></td></tr></table>
        
              <center>
              </div>
              ';	

?>