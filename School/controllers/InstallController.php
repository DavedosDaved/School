<?php
require_once "models/Install.php";
require_once "views/InstallView.php";

class InstallController
{
    private Install $model;

    public function __construct(PDO $pdo)
    {
        $this->model = new Install($pdo);
    }

    public function handleRequest(string $view)
    {
        // --- POST műveletek ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (isset($_POST['install-db'])) {
                $this->model->generate();
                header("Location: index.php?view=install");
                exit;
            }

            if (isset($_POST['delete-db'])) {
                $this->model->delete();
                header("Location: index.php?view=install");
                exit;
            }
        }

        // --- Nézetek ---
        switch ($view) {
            case 'install':
                InstallView::editDatabase();
                break;

        }
    }
}
