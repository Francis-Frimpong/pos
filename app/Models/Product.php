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

    public function find($id)
    {
        $sql = "SELECT id, name,description,category_id,cost_price, selling_price FROM products WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function update($productName, $productDescription, $productCategory, $costPrice, $sellingPrice,$id)
    {
          try{

            $sql = "UPDATE products 
                    SET name = ?, 
                        description = ?,
                        category_id = ?,
                        cost_price = ?,
                        selling_price = ?
                      WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$productName, $productDescription, $productCategory, $costPrice, $sellingPrice, $id]);
            $stmt->rowCount();
        }catch(Exception $e){
            throw $e;
        }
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

    public function increaseStock($productId,$quantity)
    {
        $sql = "
            UPDATE products 
                SET quantity = quantity + ?
            WHERE id = ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$quantity, $productId]);
        return $stmt;
    }
    public function decreaseStock($productId,$quantity)
    {
        $sql = "
            UPDATE products 
                SET quantity = quantity - ?
            WHERE id = ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$quantity, $productId]);
        return $stmt;
    }
}