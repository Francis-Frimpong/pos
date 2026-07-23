<?php
namespace App\Models;
USE Exception;
USE PDO;

class Product
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all()
    {
        $sql = "
            SELECT
                products.id,
                products.name,
                categories.name AS category_name,
                products.cost_price,
                products.selling_price,
                products.quantity
            FROM products
            LEFT JOIN categories
            ON categories.id = products.category_id
        
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($productName, $productDescription, $productCategory, $costPrice, $sellingPrice)
    {
        $sql = "INSERT INTO products (name,description,category_id,cost_price, selling_price) VALUES (?,?,?,?,?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$productName, $productDescription,$productCategory,$costPrice, $sellingPrice]);
        return $stmt;

    }

    public function find()
    {

    }

    public function update()
    {

    }

    public function delete($id)
    {
        $sql = "
            DELETE FROM products WHERE id = ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}