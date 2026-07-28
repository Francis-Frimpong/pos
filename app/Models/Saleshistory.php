<?php
namespace App\Models;
USE PDO;

class Saleshistory
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo =$pdo;
    }

    public function getTodayTotal()
    {
        $sql = "
            SELECT SUM(total_amount) as today_sales
            FROM sales 
            WHERE DATE(created_at) = CURDATE()
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTodayTransaction()
    {
        $sql = "
            SELECT COUNT(customer_name) 
                AS transaction FROM sales
            WHERE DATE(created_at) = CURDATE()
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAverageSale()
    {
         $sql = "
            SELECT AVG(total_amount) as avg_sale
            FROM sales 
            WHERE DATE(created_at) = CURDATE()
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllTransactions()
    {
        $sql = "SELECT *
                FROM sales
                ORDER BY created_at DESC;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filterTransactions($fromDate, $toDate)
    {
        $sql = "
            SELECT *
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
            ORDER BY created_at DESC;
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$fromDate, $toDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
