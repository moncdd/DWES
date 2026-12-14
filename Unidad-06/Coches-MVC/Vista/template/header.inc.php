<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Coches-MVC</title>
        <link rel="stylesheet" href="<?= "Coches-MVC/Vista/css/style.css"; ?>">
    </head>
    <body>
        <header>
            <nav class="menu">
                <ul>
                    <li>
                        <a href="?opcion=insertar"
                        class="<?= $opcion == 'insertar' ? 'activo' : '' ?>">
                            Insertar coche
                        </a>
                    </li>

                    <li>
                        <a href="?opcion=consultar"
                        class="<?= $opcion == 'consultar' ? 'activo' : '' ?>">
                            Listar coches
                        </a>
                    </li>
                </ul>
            </nav>
        </header>