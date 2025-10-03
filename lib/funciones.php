<?

 function calculaDias($fecha){
     
     $fechaActual=date('Y-m-d');
	 if($fecha != ""){
		 list($ano,$mes,$dia)=split("-",$fechaActual);
		 list($ano2,$mes2,$dia2)=split("-",$fecha);
		 $dif = mktime(0,0,0,$mes,$dia,$ano) - mktime(0,0,0,$mes2,$dia2,$ano2);
		 $ndias=floor($dif/(24*60*60));	 
		 return $ndias;
	 }
 }   
 
///pone puntos 1.000.000
function formatoNumero($numero){
return number_format(floor($numero) ,0, "," ,".");
}

///Quita decimales
function redondearNumero($numero){
return floor($numero);
}

//numero par o impar
function esPar($numero){
   $resto = $numero%2;
   if (($resto==0) && ($numero!=0)) {
        return true;
   }
   else{
        return false;
   } 
}

/** 
 * A function for easily uploading files. This function will automatically generate a new 
 *        file name so that files are not overwritten. 
 * Taken From: http://www.bin-co.com/php/scripts/upload_function/ 
 * Arguments:    $file_id- The name of the input field contianing the file. 
 *                $folder    - The folder to which the file should be uploaded to - it must be writable. OPTIONAL 
 *                $types    - A list of comma(,) seperated extensions that can be uploaded. If it is empty, anything goes OPTIONAL 
 * Returns  : This is somewhat complicated - this function returns an array with two values... 
 *                The first element is randomly generated filename to which the file was uploaded to. 
 *                The second element is the status - if the upload failed, it will be 'Error : Cannot upload the file 'name.txt'.' or something like that 
 */ 

 function upload ( $file_id , $folder = "" , $types = "" ) { 
    if(! $_FILES [ $file_id ][ 'name' ]) return array( '' , 'Archivo no especificado' ); 
 
 $file_title = $_FILES [ $file_id ][ 'name' ]; 
 //Get file extension 
 $ext_arr = split ( "\." , basename ( $file_title )); 
 $ext = strtolower ( $ext_arr [ count ( $ext_arr )- 1 ]); //Get the last extension 
 
    //Not really uniqe - but for all practical reasons, it is 
 $uniqer = substr ( md5 ( uniqid ( rand (), 1 )), 0 , 5 ); 
 $file_name = $uniqer . '_' . $file_title ; //Get Unique Name 
 
 $all_types = explode ( "," , strtolower ( $types )); 
    if( $types ) { 
        if( in_array ( $ext , $all_types )); 
        else { 
 $result = "'" . $_FILES [ $file_id ][ 'name' ]. "' no es un archivo valido." ; //Show error if any. 
 return array( '' , $result ); 
        } 
    } 
 
 //Where the file must be uploaded to 
 if( $folder ) $folder .= '/' ; //Add a '/' at the end of the folder 
 $uploadfile = $folder . $file_name ; 
 $result = '' ; 
 if(! file_exists ( $folder )) { 
	  mkdir($folder, 0755);
 } 
 //Move the file from the stored location to the new location 
 if (! move_uploaded_file ( $_FILES [ $file_id ][ 'tmp_name' ], $uploadfile )) { 
 $result = "No se pudo subir el archivo '" . $_FILES [ $file_id ][ 'name' ]. "'" ; //Show error if any. 

 $file_name = '' ; 
 
    } else { 
        if(! $_FILES [ $file_id ][ 'size' ]) { //Check if the file is made 
 @ unlink ( $uploadfile ); //Delete the Empty file 
 $file_name = '' ; 
 $result = "Archivo vacio - por favor suba un archivo valido." ; //Show the error message 
 } else { 
 chmod ( $uploadfile , 0777 ); //Make it universally writable. 
 } 
    } 
 
    return array( $uploadfile , $result ); 
 } 

?>