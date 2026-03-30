<?php

class LayoutView
{
    public static function head($title = "Iskolai nyilvántartó rendszer")
    {
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="hu">
        <head>
            <meta charset="UTF-8">
            <title>{$title}</title>
        </head>
        <body>
        HTML;
    }

    public static function menu()
    {
        echo <<<HTML
        <nav>
            <a href="index.php?view=home">Kezdőlap</a> |
            <a href="?view=lists">Listák</a> |
            <a href="?view=maintenance">Karbantartás</a> 
        </nav>
        <hr>
        HTML;
    }

    public static function footer()
    {
        echo <<<HTML
        <hr>
        <footer>
            <p>Gerő Dávid v8 &copy; 2026</p>
        </footer>
        </body>
        </html>
        HTML;
    }
}
