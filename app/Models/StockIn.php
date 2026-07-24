<?php
namespace App\Models;
USE PDO;

class StockIn
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($productId, $quantity,$costPrice,$date,$supplier)
    {
        $sql = "INSERT INTO stock_in (product_id, quantity, cost_price, date, supplier) VALUES (?,?,?,?,?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$productId,$quantity,$costPrice,$date,$supplier]);
        return $stmt;
    }
}