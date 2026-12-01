<?php

use Controllers\criaturaController;
use Views\VistaCriatura;

spl_autoload_register(function(string $class){
    $path = str_replace("\\" , "/" , $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaCriatura();
$controller = new criaturaController($vista);

$controller -> demostrar();