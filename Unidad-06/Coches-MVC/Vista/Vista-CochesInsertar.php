<?php include_once("Coches-MVC/Vista/template/header.inc.php"); ?>
        <form action="?opcion=insertar" method="post">
            <label for="coche">Coche: </label>
            <input type="text" id="coche" name="coche">
            <input type="submit" id="sbInsertar" name="sbInsertar" value="Insertar coche">
        </form>
<?php include_once("Coches-MVC/Vista/template/footer.inc.php"); ?>