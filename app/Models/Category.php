<?php
namespace App\Models;
USE Exception;
USE PDO;

class Category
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
                categories.id,
                categories.name,
                products.quantity,
                categories.created_at
            FROM categories
            LEFT JOIN products 
            ON categories.id = products.category_id
        
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($name)
    {
        $sql = "INSERT INTO categories(name) VALUES (?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$name]);
        return $stmt;
    }


   public function find($id)
    {
        $sql = "SELECT id, name FROM categories WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($name, $id)
    {
        try{

            $sql = "UPDATE categories SET name = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$name, $id]);
            $stmt->rowCount();
        }catch(Exception $e){
            throw $e;
        }
    }

    public function delete($id)
    {
        $sql = "
            DELETE FROM categories
            WHERE id = ?
            AND NOT EXISTS(
                SELECT 1
                FROM products
                WHERE category_id = ?
            )
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id, $id]);
        return $stmt->rowCount();
    }
}

