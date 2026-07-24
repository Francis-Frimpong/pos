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
            INV-000001
        </span>

    </div>


    <div class="row">

        <span>
            Date:
        </span>

        <span>
            24 July 2026
        </span>

    </div>


    <div class="row">

        <span>
            Customer:
        </span>

        <span>
            Walk-in Customer
        </span>

    </div>


    <div class="row">

        <span>
            Payment:
        </span>

        <span>
            Cash
        </span>

    </div>



    <hr>


    <div class="items-header">

        <span>
            Item
        </span>

        <span>
            Total
        </span>

    </div>


    <div class="item">

        <span>
            Coca Cola x2
        </span>

        <span>
            30.00
        </span>

    </div>


    <div class="item">

        <span>
            Bread x3
        </span>

        <span>
            45.00
        </span>

    </div>



    <hr>



    <div class="row">

        <span>
            Subtotal
        </span>

        <span>
            GHS 75.00
        </span>

    </div>


    <div class="row total">

        <span>
            Total
        </span>

        <span>
            GHS 75.00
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