<?php 
namespace App\Models;
USE PDO;


class Pos
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function createSale($customer_name,$payment_method,$cashier,$total_amount)
    {
        $sql = "
            INSERT INTO sales (
                    customer_name, 
                    payment_method,
                    cashier_name,
                    total_amount
                )
            VALUES(?,?,?,?)
        ";
       
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $customer_name,
            $payment_method,
            $cashier,
            $total_amount
        ]);
        

        return $this->pdo->lastInsertId();

    }

    public function createSaleItem($sale_id,$product_id,$quantity,$selling_price,$subtotal)
    {
         $sql = "
            INSERT INTO sale_items(
                    sale_id,
                    product_id,
                    quantity,
                    selling_price,
                    subtotal
                )
            VALUES(?,?,?,?,?)
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $sale_id,
            $product_id,
            $quantity,
            $selling_price,
            $subtotal
        ]);
        
    }

    public function updateInvoiceNumber($saleId, $invoiceNumber)
    {
        $sql = "
            UPDATE sales
            SET invoice_number = ?
            WHERE id = ?
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            $invoiceNumber,
            $saleId
        ]);

        return $stmt;
    }

     public function findSale($id)
    {
        $sql = "
            SELECT *
            FROM sales
            WHERE id = ?
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findSaleItems($saleId)
    {
        $sql = "
            SELECT 
                sale_items.*,
                products.name AS product_name
            FROM sale_items

            JOIN products
            ON sale_items.product_id = products.id

            WHERE sale_id = ?
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$saleId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}