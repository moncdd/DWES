<?php

/**
 * front-controller: es el controlador principal que recibe 
 * TODAS las peticiones del usuario. 
 * En función de la acción del usuario, se cargará el controlador
 * correspondiente.
 * 
 */

// recibimos las peticiones de los usuarios recogiendo las variables get
// comprobamos el valor de la variable get "opcion" y, en función
// de su valor, redirigimos o cargamos el controlador
if($_SERVER["REQUEST_METHOD"] === "GET")
{
    if(isset($_GET["opcion"]))
    {
        switch($_GET["opcion"])
        {
            case "insertar": echo "controlador insert";
                             break;
            case "actualizar": echo "controlador actualizar";
                               break;   
            case "eliminar": echo "controlador eliminar";
                             break;   
            case "consultar": include_once("Coches-MVC\Controlador\Controlador-CochesListar.inc.php");
                              break;  
            default:  echo "Opción NO permitida";
                      break;                                                                            
        }
    }
    else include_once("Coches-MVC\Controlador\Controlador-CochesListar.inc.php");
}

?>