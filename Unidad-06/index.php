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
            case "insertar": include_once("Coches-MVC\Controlador\Controlador-CochesInsertar.inc.php");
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
else if($_SERVER["REQUEST_METHOD"] === "POST")
{
    
    // Alternativa A: filtramos por la petición get pero recogemos las variables post
    if(isset($_GET["opcion"]))
    {
        switch($_GET["opcion"])
        {
            case "insertar": include_once("Coches-MVC\Controlador\Controlador-CochesInsertar.inc.php");
                             break;
            default:  echo "Opción NO permitida";
                      break;                                                                            
        }
    } // no contemplamos un post desde fuera de la lógica
    /*
    // Alñternativa B: filtramos en vez de por la URL, por los nombres submit de los formularios
    if(isset($_POST["sbInsertar"]))
        include_once("Coches-MVC\Controlador\Controlador-CochesInsertar.inc.php");
    */
}

?>