<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Product.php';

use App\Database\Database;
use App\Models\Product;

class PosController
{

    private $product;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->product = new Product($pdo);
    }


    public function index()
    {
        $pageTitle = 'POS / Sales';
        $products = $this->product->all();

        require __DIR__ . '/../Pages/Pos.php';

    }

    public function addItem()
    {
        session_start();

        
        $productId = $_POST['product_id'];

        $quantity = $_POST['quantity'];


        $product = $this->product->find($productId);



        if(!isset($_SESSION['cart']))
        {
            $_SESSION['cart'] = [];
        }



        $found = false;



        foreach($_SESSION['cart'] as $key => $item)
        {

            if($item['product_id'] == $productId)
            {

                $_SESSION['cart'][$key]['quantity'] += $quantity;


                $_SESSION['cart'][$key]['subtotal'] =
                    $_SESSION['cart'][$key]['quantity']
                    *
                    $_SESSION['cart'][$key]['price'];


                $found = true;

                break;

            }

        }



        if(!$found)
        {

            $_SESSION['cart'][] = [

                'product_id'=>$product['id'],

                'name'=>$product['name'],

                'price'=>$product['selling_price'],

                'quantity'=>$quantity,

                'subtotal'=>$product['selling_price'] * $quantity

            ];

        }

        
         header('Location:/pos/sales');

    }

    public function store()
    {
        
    }
}