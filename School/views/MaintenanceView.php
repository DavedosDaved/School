<?php

class MaintenanceView
{
    public static function render()
    {
        echo <<<HTML
            <h1>Karbantartás</h1>
            <p>Üdvözöljük! Kérjük, válasszon a lenti menüből.</p>
            <a href="index.php?view=subjects">Tantárgyak</a> |
            <a href="index.php?view=classes">Osztályok</a> |
            <a href="index.php?view=students">Tanulók</a> |
            <a href="index.php?view=marks">Osztályzatok</a> |
            <a href="?view=install">Install</a> |
        HTML;
    }
}