<?
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 

     if (isset($_REQUEST['idMenu2']))
     {
          $idMenu2 = $_REQUEST['idMenu2'];
     }
	 //QUERY LISTADO PERFILES
     $sql = "SELECT * FROM perfil ORDER BY perfil_nombre" ;
	 $perfiles= $base6->GetArray($sql);
	 //QUERY LISTADO ACCESOS
	 $sql = "SELECT * FROM acceso WHERE menu2_codigo = ".$idMenu2;
	 $accesos= $base6->GetArray($sql);

//se empieza a armar la tabla:

?>
	<h3>Perfiles</h3><hr>
		<table style="width:550px;" class="table table-bordered table-striped">
<?     
     $par ="even";    
     foreach($perfiles AS $result)
     {
	 $sql="SELECT acceso_codigo FROM acceso WHERE menu2_codigo = ".$idMenu2." AND perfil_codigo = ".$result['perfil_codigo'];	 	
	 $acceso=$base6->GetOne($sql); 
	 if ($acceso != "") { $check="checked='checked'"; $valorCambio=$acceso; }
	 else { $check=" "; $valorCambio=0; }
?>
   		<tr>
	       <td></td>
	        <td widtd="70%" style="text-align:left">
			<input type="checkbox" <?= $check; ?> name="idPerfil" onchange="cambiaPerfil(<?= $result['perfil_codigo']; ?>,<?= $idMenu2; ?>,<?= $valorCambio; ?>);" />&nbsp;
			<b><?= $result['perfil_nombre']; ?></b>
			</td>
	    </tr>
<?
     } 
?>
<input name="codigoMenu2" id="codigoMenu2" type="hidden"  value="<?= $idMenu2; ?>" />
</table>	
<?
}
?>
