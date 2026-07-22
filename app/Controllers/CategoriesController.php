<?php
namespace App\Controllers;

use App\Database\Database;
use App\Models\Category;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Category.php';

class CategoriesController
{

    private $category;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->category = new Category($pdo);
    }


    public function index()
    {
        $categories = $this->category->all();
        $pageTitle = 'Categories';

        require __DIR__ . '/../Pages/Categories.php';

    }

    public function store()
    {
        if($_SERVER["REQUEST_METHOD"] !== 'POST'){
            return;
        }

        $categoryName = trim($_POST['category'] ?? '');

        if(empty($categoryName)){
            header('Location: /pos/categories');
            exit;
        }

        if(strlen($categoryName) < 3){
            header('Location: /pos/categories?error=invalid');
            exit;
        }

        $this->category->create($categoryName);

        header('Location: /pos/categories');
        exit;
    }

    function update()
    {

    }

    function destroy()
    {
        if($_SERVER["REQUEST_METHOD"] === 'POST'){
            $categoryId = trim($_POST['category_id']);

            $this->category->delete($categoryId);
            header('Location: /pos/categories');
        }
    }
}