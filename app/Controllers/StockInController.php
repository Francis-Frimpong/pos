<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/StockIn.php';
require_once __DIR__ . '/../Models/Product.php';

use App\Database\Database;
use App\Models\StockIn;
use App\Models\Product;

class StockInController
{

    private $stockIn;
    private $product;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->stockIn = new StockIn($pdo);
        $this->product = new Product($pdo);
    }


    public function index()
    {
        $products = $this->product->all();
        $pageTitle = 'Stock In';

        require __DIR__ . '/../Pages/Stockin.php';

    }

    public function store()
    {
        if($_SERVER["REQUEST_METHOD"] != 'POST'){
            return;
        }

        $productId = $_POST['product_id'];
        $quantity = $_POST['quantity'];
        $costPrice = $_POST['cost_price'];
        $date = $_POST['date'];
        $supplier = $_POST['supplier'];


        // Save stock history
        $this->stockIn->create(
            $productId,
            $quantity,
            $costPrice,
            $date,
            $supplier
        );


        // Update current stock
        $this->product->increaseStock(
            $productId,
            $quantity
        );


        header('Location: /pos/products');
        exit;
    }
}