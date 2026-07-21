<?php
namespace App\Controllers;

// require_once __DIR__ . '/../Database/Database.php';
// require_once __DIR__ . '/../Models/Dashboard.php';

// use App\Database\Database;
// use App\Models\Dashboard;

class SalesHistoryController
{

    // private $dashboard;

    // public function __construct()
    // {
    //     $pdo = Database::getConnection();
    //     $this->dashboard = new Dashboard($pdo);
    // }


    public function index()
    {
        $pageTitle = 'Sales History';

        require __DIR__ . '/../Pages/Saleshistory.php';

    }
}