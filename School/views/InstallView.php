<?php
class InstallView
{

    public static function editDatabase()
    {
        echo<<<HTML
        <h1>Install</h1>
        <form method="post" action="index.php?view=install">
        <button type="submit" name="install-db">Adatbazis feltoltese</button>
        <button type="submit" name="delete-db">Adatbazis torlese</button>
        </form>
        HTML;
    }
        
    

}

?>