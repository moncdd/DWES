<?php
if($_SERVER["REQUEST_METHOD"] === "POST")
{
    $target_path = "archivos/";
    $target_path = $target_path.basename( $_FILES['fileToUpload']['name']);

    if(move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target_path)) {
        echo "File uploaded successfully!";
    } else{
        echo "Sorry, file not uploaded, please try again!";
    } 
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Formulario de subida de ficheros</title>
    </head>
    <body>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post" enctype="multipart/form-data">
            <label for="file">Select File: </label>
            <input type="file" name="fileToUpload">
            <input type="submit" value="Subida" name="submit">
        </form>
    </body>    
</html>