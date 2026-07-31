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

    public function lowStockTable()
    {
        $sql = "
            SELECT
                name,
                quantity
            FROM products
            WHERE quantity <= 10;
            LIMIT 5

        ";
        $stmt =$this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function recentSale()
    {
        $sql = "
            SELECT
                invoice_number,
                customer_name,
                total_amount,
                created_at
            FROM sales
            ORDER BY created_at DESC
            LIMIT 10;
        ";

        $stmt =$this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}