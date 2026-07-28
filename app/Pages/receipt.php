<!DOCTYPE html>
<html>
<head>

<title>Receipt</title>

<style>

body {
    background: #f5f5f5;
    font-family: Arial, sans-serif;
}


.receipt {
    width: 320px;
    background: white;
    margin: 40px auto;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.15);
}


.text-center {
    text-align: center;
}


hr {
    border: none;
    border-top: 1px dashed #555;
    margin: 15px 0;
}


.row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}


.items-header {
    display: flex;
    justify-content: space-between;
    font-weight: bold;
}


.item {
    display: flex;
    justify-content: space-between;
    margin-top: 8px;
}


.total {
    font-size: 18px;
    font-weight: bold;
}


button {

    width: 100%;
    padding: 10px;
    margin-top: 20px;
    background: black;
    color:white;
    border:none;
    cursor:pointer;

}


@media print {

    button {
        display:none;
    }

    body {
        background:white;
    }

    .receipt {
        box-shadow:none;
    }

}


</style>

</head>


<body>


<div class="receipt">


    <div class="text-center">

        <h2>
            Francis Store
        </h2>

        <p>
            Quality Products, Best Prices
        </p>

    </div>


    <hr>


    <div class="row">

        <span>
            Invoice:
        </span>

        <span>
            <?= htmlspecialchars($sale['invoice_number']) ?>
        </span>

    </div>


    <div class="row">

        <span>
            Date:
        </span>

        <span>
              <?= (new DateTime($sale['created_at']))->format('d F Y') ?>
        </span>

    </div>


    <div class="row">

        <span>
            Customer:
        </span>

        <span>
            <?= htmlspecialchars($sale['customer_name']) ?>
        </span>

    </div>


    <div class="row">

        <span>
            Payment:
        </span>

        <span>
            <?= htmlspecialchars($sale['payment_method']) ?>
        </span>

    </div>

    <div class="row">

        <span>
            Cashier:
        </span>

        <span>
            <?= htmlspecialchars($sale['cashier_name']) ?>
        </span>

    </div>



    <hr>


    <div class="items-header">

        <span>
            Item
        </span>

        <span>
            Subtotal
        </span>

    </div>


    <?php foreach($items as $item): ?>
    <div class="item">
        <span>
            <?= htmlspecialchars($item['product_name']) ?> x<?= htmlspecialchars($item['quantity']) ?>
        </span>

        <span>
            <?= htmlspecialchars($item['subtotal']) ?>
        </span>
        
    </div>
    <?php endforeach ?>

    <hr>

    <div class="row total">

        <span>
            Total
        </span>

        <span>
            GHS <?= htmlspecialchars($sale['total_amount']) ?>
        </span>

    </div>



    <hr>


    <div class="text-center">

        <p>
            Thank you for your purchase!
        </p>

        <p>
            Visit Again
        </p>

    </div>


    <button onclick="window.print()">
        Print Receipt
    </button>


</div>


</body>

</html>