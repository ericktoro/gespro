<?php
$direccion=$_GET['direccion'];

$contenido='

<script type="text/javascript" charset="ISO-8859-1">
var $j = jQuery.noConflict();
  	$j(function(){
        $j(\'#test2\').gmap3({
          marker:{
            address: "'.$direccion.'"
          },
          map:{
            options:{
              zoom: 15
            }
          }
        });
      });
</script>

<div id="test2" class="gmap3"></div>';







































?>