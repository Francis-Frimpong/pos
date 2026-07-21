<?php
namespace App\Controllers;

// require_once __DIR__ . '/../Database/Database.php';
// require_once __DIR__ . '/../Models/Dashboard.php';

// use App\Database\Database;
// use App\Models\Dashboard;

class PosController
{

    // private $dashboard;

    // public function __construct()
    // {
    //     $pdo = Database::getConnection();
    //     $this->dashboard = new Dashboard($pdo);
    // }


    public function index()
    {
        $pageTitle = 'POS / Sales';

        require __DIR__ . '/../Pages/Pos.php';

    }
}