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

    public function createSale($customer_name,$payment_method,$total_amount)
    {
        $sql = "
            INSERT INTO sales (
                    customer_name, 
                    payment_method,
                    total_amount
                )
            VALUES(?,?,?)
        ";
       
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $customer_name,
            $payment_method,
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
}