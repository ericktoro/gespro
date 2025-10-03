<?php
$src           = $_POST['src'];
$proyecto      = $_POST['proyecto'];
$partida       = $_POST['partida'];
$filename = 'tmp/'.date('Y-m-d').'_'.$proyecto.'_'.$partida.'.png';
$src     = substr($src, strpos($src, ",") + 1);
$decoded = base64_decode($src);
$fp = fopen($filename,'wb');
fwrite($fp, $decoded);
fclose($fp);
?>
