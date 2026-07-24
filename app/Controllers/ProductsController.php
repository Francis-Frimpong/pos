<?php
namespace App\Controllers;

use App\Database\Database;
use App\Models\Product;
use App\Models\Category;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Category.php';


class ProductsController
{

    private $product;
    private $category;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->product = new Product($pdo);
        $this->category = new Category($pdo);
    }


    public function index()
    {
        $products = $this->product->all();
        $pageTitle = 'Products';

        require __DIR__ . '/../Pages/Products.php';

    }

    public function create()
    {
        $categories = $this->category->all();
        $pageTitle = "Add Product";

        require __DIR__ .'/../Pages/AddProduct.php';

    }

    public function store()
    {
        if($_SERVER["REQUEST_METHOD"] != 'POST'){
            return;
        }

        $productName = trim($_POST['name'] ?? '');
        $productDescription = trim($_POST['description']);
        $productCategory = trim($_POST['category']);
        $costPrice = trim($_POST['cost-price']);
        $sellingPrice = trim($_POST['selling-price']);

        if(
            empty($productName) || 
            empty($productDescription) || 
            empty($productCategory) || 
            empty($costPrice) || 
            empty($sellingPrice) 
        
        ){
            header('Location:/pos/products');
            exit;
        }

        $this->product->create($productName, $productDescription, $productCategory, $costPrice, $sellingPrice);

        header('Location:/pos/products');
        exit;


        
    }

   public function edit()
   {
        $categories = $this->category->all();

        $pageTitle = "Edit Product";

        $id = $_GET['id'] ?? null;

        if(!$id){
            header('Location: /pos/products');
            exit; 
        }

        $product = $this->product->find($id);
        require __DIR__ . '/../Pages/EditProduct.php';
   }

    public function update()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'];

            $productName = trim($_POST['name'] ?? '');
            $productDescription = trim($_POST['description']);
            $productCategory = trim($_POST['category']);
            $costPrice = trim($_POST['cost-price']);
            $sellingPrice = trim($_POST['selling-price']);

            $this->product->update($productName,$productDescription,$productCategory,$costPrice,$sellingPrice,$id);

            header('Location: /pos/products');
        }
    }

    public function destroy()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $productId = trim($_POST['product_id']);

            $this->product->delete($productId);
            header('location: /pos/products');
        }
    }
}