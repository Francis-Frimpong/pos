<?php
namespace App\Models;
USE PDO;

class Reports
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function totalPeriodRevenue($startDate, $endDate)
    {
        $sql = "
            SELECT SUM(total_amount) as revenue
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return  $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function totalSales($startDate, $endDate)
    {
        $sql = "
            SELECT COUNT(*) as total_sales
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function productSold($startDate, $endDate)
    {
        $sql = "
            SELECT SUM(quantity) as product_sold
            FROM sale_items
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

      public function averageAmount($startDate, $endDate)
    {
        $sql = "
            SELECT AVG(total_amount) as average_amount
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return  $stmt->fetch(PDO::FETCH_ASSOC);

    }

    public function bestSellingProd($startDate, $endDate)
    {
        $sql = "
            SELECT
                products.name,
                SUM(sale_items.quantity) AS unit_sold,
                SUM(sale_items.subtotal) AS revenue
            FROM products
            LEFT JOIN sale_items
                ON products.id = sale_items.product_id
            WHERE DATE(sale_items.created_at) BETWEEN ? AND ?
            GROUP BY products.id, products.name
            ORDER BY unit_sold DESC
            LIMIT 10
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function inventoryStatus($startDate, $endDate)
    {
        $sql = "
            SELECT
                products.name,
                products.quantity,
                SUM(sale_items.quantity) AS unit_sold
            FROM products
            LEFT JOIN sale_items
                ON products.id = sale_items.product_id
            WHERE DATE(sale_items.created_at) BETWEEN ? AND ?
            GROUP BY products.id, products.name
            ORDER BY unit_sold DESC
            LIMIT 10
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salesTrend($startDate, $endDate)
    {
       $sql = "
        SELECT
            DATE(created_at) AS sale_date,
            SUM(total_amount) AS amount
        FROM sales
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at)
    ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function paymentMethods($startDate, $endDate)
    {
        $sql = "
            SELECT
                payment_method,
                COUNT(*) AS usage_count
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY payment_method
        ";

         $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function transactionCount($startDate, $endDate)
    {
        $sql = "
            SELECT COUNT(*) AS total_transactions
            FROM sales
            WHERE DATE(created_at) BETWEEN ? AND ?
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$startDate, $endDate]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
