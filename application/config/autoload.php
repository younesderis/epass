<?php
function autoload($class) {
    if(file_exists(LIBS_PATH . strtolower($class) . ".php")) 
	{
        require_once(LIBS_PATH . strtolower($class) . ".php");		
    } else {
        exit ('The file ' . strtolower($class) . '.php is missing in the libs folder.');
    }
}
spl_autoload_register("autoload");
?>
