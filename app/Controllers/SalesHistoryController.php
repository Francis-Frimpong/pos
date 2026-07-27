<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Saleshistory.php';

use App\Database\Database;
use App\Models\Saleshistory;

class SaleshistoryController
{

    private $saleshistory;


    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->saleshistory = new Saleshistory($pdo);
    }


    public function index()
    {
        $pageTitle = 'Sales History';
        $todayTotal = $this->saleshistory->getTodayTotal();
        $todayTransaction = $this->saleshistory->getTodayTransaction();
        $averageSale = $this->saleshistory->getAverageSale();

        $getTransactions = $this->saleshistory->getAllTransactions();


        require __DIR__ . '/../Pages/Saleshistory.php';

    }
}