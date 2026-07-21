<?php
namespace App\Controllers;

// require_once __DIR__ . '/../Database/Database.php';
// require_once __DIR__ . '/../Models/Dashboard.php';

// use App\Database\Database;
// use App\Models\Dashboard;

class ProductsController
{

    // private $dashboard;

    // public function __construct()
    // {
    //     $pdo = Database::getConnection();
    //     $this->dashboard = new Dashboard($pdo);
    // }


    public function index()
    {
        $pageTitle = 'Products';

        require __DIR__ . '/../Pages/Products.php';

    }
}