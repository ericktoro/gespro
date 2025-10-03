<?php
$direcionArchivo=$_GET['direcionArchivo'];
header("Content-disposition: attachment; filename=$direcionArchivo");
//header('Content-type: text/dat');
readfile($direcionArchivo);
?> 