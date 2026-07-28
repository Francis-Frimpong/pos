<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Pos.php';

use PDO;
use App\Database\Database;
use App\Models\Product;
use App\Models\Pos;
USE Exception;



class PosController
{

    private $product;
    private $pdo;
    private $pos;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->pdo = $pdo;
        $this->product = new Product($pdo);
        $this->pos = new Pos($pdo);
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
        if($_SERVER['REQUEST_METHOD'] !== 'POST'){
            return;
        }


        $customerName = trim($_POST['customer_name']);
        $paymentMethod = trim($_POST['payment_method']);
        $cashier = trim($_POST['cashier_name']);


        $totalAmount = 0;

        foreach($_SESSION['cart'] as $item){

            $totalAmount += $item['subtotal'];

        }


        try {
           
            $this->pdo->beginTransaction();


            // Create sale first
            $saleId = $this->pos->createSale(
                $customerName,
                $paymentMethod,
                $cashier,
                $totalAmount
            );
           

            // Generate invoice
            $invoiceNumber = "INV-" . str_pad($saleId, 6, "0", STR_PAD_LEFT);



            // Update invoice number
            $this->pos->updateInvoiceNumber(
                $saleId,
                $invoiceNumber
            );


            foreach($_SESSION['cart'] as $item){

                $this->pos->createSaleItem(
                    $saleId,
                    $item['product_id'],
                    $item['quantity'],
                    $item['price'],
                    $item['subtotal']
                );


                $this->product->decreaseStock(
                    $item['product_id'],
                    $item['quantity']
                );

            }


            $this->pdo->commit();

            unset($_SESSION['cart']);

            header("Location: /pos/receipt?id=".$saleId);
            exit;


        } catch(Exception $e){

            $this->pdo->rollBack();

            echo $e->getMessage();

        }

       

    }
}