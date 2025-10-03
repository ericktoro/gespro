<?php
$proyect_codigo=$_GET['id_get'];

$sql="	SELECT 
		  LOGPRE.capitulo.capitulo_nombre,
		  LOGPRE.capitulo.capitulo_codigo
		FROM
		  LOGOBR.partidascontrol
		  INNER JOIN LOGOBR.partidascontroldetalle ON (LOGOBR.partidascontrol.partidascontrol_id = LOGOBR.partidascontroldetalle.partidascontrol_id)
		  INNER JOIN LOGPRE.presupuestopartida ON (LOGOBR.partidascontroldetalle.presuspuestapartida_id = LOGPRE.presupuestopartida.presupuestopartida_id)
		  INNER JOIN LOGPRE.presupuestocapitulo ON (LOGPRE.presupuestopartida.presupuestocapitulo_id = LOGPRE.presupuestocapitulo.presupuestocapitulo_id)
		  INNER JOIN LOGPRE.capitulo ON (LOGPRE.presupuestocapitulo.capitulo_id = LOGPRE.capitulo.capitulo_codigo)
		WHERE
		  LOGOBR.partidascontrol.proyecto_codigo = $proyect_codigo
		  AND LOGOBR.partidascontrol.partidacontrol_estado = 1
		GROUP BY 
		  LOGPRE.capitulo.capitulo_nombre
		ORDER BY LOGPRE.capitulo.capitulo_nombre";
		$ejectuto = $base8->Execute($sql);
		$cuenta_registros = $ejectuto->RecordCount();
		$resultado = $base8->GetArray($sql);
		$re = $base8->GetArray($sql);
		$res = $base8->GetRow($sql);

$script_body = 'onload="cargarPartidas('.$res['capitulo_codigo'].','.$proyect_codigo.');"';
$contenido='
<script>
    $(function() {
        $( "#tabs" ).tabs();
    });
</script>
<div class="well">
<button class="btn btn-primary" onclick="history.back(1)"><i class="icon-arrow-left icon-white"></i>&nbsp;Volver a Proyectos</button><br>
<h3>Curvas De Velocidad</h3>';

if($cuenta_registros!=0)
{
$contenido.='
<hr>
		<div id="tabs">
		    <ul>';
			$x=1;
		    foreach($resultado as $fila)
			{
		    	$contenido.='
			    <li><a href="#menu'.$x.'" onClick="cargarPartidas('.$fila['capitulo_codigo'].','.$proyect_codigo.')"><B>'.strtoupper($fila['capitulo_nombre']).'</B></a></li>';
			    $x++;
            }
            
$contenido.='		    
		    </ul>';
			
		    $y=1;
			foreach($re as $fila)
			{	
				$contenido.='<div id="menu'.$y.'"></div>'; 
	        	$y++;
			}

$contenido.='
			<div id="partidas" ></div>	
		</div>';
}
else 
{
	$contenido.='<center><h4>Proyecto sin planificacion en curso</h4></center>';
}		
		
		
		
$contenido.='		
</div>
';
?>