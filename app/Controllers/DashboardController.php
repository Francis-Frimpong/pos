<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Dashboard.php';

use App\Database\Database;
use App\Models\Dashboard;

class DashboardController
{

    private $dashboard;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->dashboard = new Dashboard($pdo);
    }


    public function index()
    {
        $pageTitle = 'Dashboard';

        $todaysTotal = $this->dashboard->getTodayTotal();

        $totalTransactions = $this->dashboard->totalTransaction();

        $productTotal = $this->dashboard->totalProduct();

        $lowStock = $this->dashboard->lowStock();

        $lowStockTable = $this->dashboard->lowStockTable();

        $recentSales = $this->dashboard->recentSale();


        require __DIR__ . '/../Pages/Dashboard.php';

    }
}