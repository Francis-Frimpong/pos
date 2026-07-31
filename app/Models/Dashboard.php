<?php
namespace App\Models;
USE PDO;

class Dashboard
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getTodayTotal()
    {
        $sql = "
            SELECT
                SUM(total_amount) as today_sales
            FROM sales
            WHERE DATE(created_at) = CURDATE()
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function totalTransaction()
    {
        $sql = "
            SELECT COUNT(customer_name) 
                AS transaction
            FROM sales
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function totalProduct()
    {
        $sql = "
            SELECT COUNT(name)
                AS product_name
            FROM products
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function lowStock()
    {
        $sql = "
            SELECT COUNT(*)
                AS low_stock
            FROM products
            WHERE quantity <= 10;
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}