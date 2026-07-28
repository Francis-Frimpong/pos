<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Saleshistory.php';
require_once __DIR__ . '/../Models/Pos.php';


use App\Database\Database;
use App\Models\Saleshistory;
use App\Models\Pos;


class SaleshistoryController
{

    private $sales;
    private $pos;



    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->pos = new Pos($pdo);
        $this->sales = new Saleshistory($pdo);
    }


    public function index()
    {
        $pageTitle = 'Sales History';
        $todayTotal = $this->sales->getTodayTotal();
        $todayTransaction = $this->sales->getTodayTransaction();
        $averageSale = $this->sales->getAverageSale();

         if(isset($_GET['from_date']) && isset($_GET['to_date'])){

            $transactions = $this->sales->filterTransactions(
                $_GET['from_date'],
                $_GET['to_date']
            );

            } else {

                $transactions = $this->sales->getAllTransactions();

        }


        require __DIR__ . '/../Pages/Saleshistory.php';

    }

    public function show()
    {
        $saleId = $_GET['id'];

        $sale = $this->pos->findSale($saleId);

        $items = $this->pos->findSaleItems($saleId);

        require "../app/Pages/receipt.php";
    }

}