<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Pos.php';

use PDO;
use App\Database\Database;
use App\Models\Pos;


class ReceiptController
{
    private $pdo;
    private $pos;


    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->pdo = $pdo;
        $this->pos = new Pos($pdo);

    }

    public function show()
    {
        $saleId = $_GET['id'];

        $sale = $this->pos->findSale($saleId);

        $items = $this->pos->findSaleItems($saleId);

        require "../app/Pages/receipt.php";
    }
}
