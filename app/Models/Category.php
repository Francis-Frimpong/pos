<?php
namespace App\Models;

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
}

// SELECT categories.name, products.name
// FROM categories
// LEFT JOIN products ON products.category_id = categories.id;