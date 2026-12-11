<?php
// Incluimos la biblioteca de funciones
require_once("BibliotecaBD.inc.php");

if(isset($_GET["mostrar"])) 
    $mostrar = $_GET["mostrar"];
else 
    $mostrar = 10;

$totalPaginas = ceil(contarRegistros() / $mostrar);

if(isset($_GET["pag"]) && $_GET["pag"]>1) 
    $pag = $_GET["pag"];
else 
    $pag = 1;

$offset = ($pag - 1) * $mostrar;

$tupla = consultar($offset,$mostrar);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Paginación</title>
    </head>
    <body>
        <table style="border: 1px solid black;">
            <tr style="border: 1px solid black;">
                <th style="border: 1px solid black;">ID</th>
                <th style="border: 1px solid black;">Coche</th>
            </tr>
            <!-- "Pintar" las tuplas de base de datos -->
            <?php
            foreach($tupla as $row):
                echo '<tr style="border: 1px solid black;">
                        <td style="border: 1px solid black;">'.$row["id"].'</td>
                        <td style="border: 1px solid black;">'.$row["coche"].'</td>
                    </tr>';
            endforeach;   
            ?>
        </table>
        <?php if (isset($_GET["pag"]) && $_GET["pag"] > 1): ?>
            <a href="?pag=<?php echo $_GET['pag'] - 1; ?>&mostrar=<?php echo $mostrar; ?>">Anterior</a>
        <?php endif; ?>
 
        <?php if ($pag < $totalPaginas): ?>
            <a href="?pag=<?php echo $pag + 1; ?>&mostrar=<?php echo $mostrar; ?>">Siguiente</a>
        <?php endif; ?>
        <form action="<?= $_SERVER["PHP_SELF"]; ?>" method="get">
            <label for="mostrar">Mostrar</label>
            <select name="mostrar">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <input type="submit" name="enviar" value="enviar">
        </form>
    </body>
</html>        