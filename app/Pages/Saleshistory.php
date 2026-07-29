<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>





<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

Sales History

</h2>


<a class="btn btn-primary" href="/pos/sales">

+ New Sale

</a>


</div>




<!-- SUMMARY CARDS -->


<div class="row g-4 mb-4">



<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Today's Sales
</h6>


<h3>
GHS <?= number_format(htmlspecialchars($todayTotal['today_sales'] ?? 0), 2) ?>
</h3>


</div>


</div>





<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Transactions Today
</h6>


<h3>
<?= htmlspecialchars($todayTransaction['transaction']) ?>
</h3>


</div>


</div>





<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Average Sale
</h6>


<h3>
    GHS <?= number_format(htmlspecialchars($averageSale['avg_sale'] ?? 0), 2) ?>
</h3>


</div>


</div>



</div>







<form method="GET" action="/pos/sales-history">

    <div class="card shadow p-3 mb-4">

        <div class="row g-3">

            <div class="col-md-5">

                <label class="form-label">
                    From Date
                </label>

                <input
                    type="date"
                    name="from_date"
                    class="form-control">

            </div>

            <div class="col-md-5">

                <label class="form-label">
                    To Date
                </label>

                <input
                    type="date"
                    name="to_date"
                    class="form-control">

            </div>

            <div class="col-md-2 d-flex align-items-end">

                <button
                    type="submit"
                    class="btn btn-primary w-100">

                    🔍 Search

                </button>

            </div>

        </div>

    </div>

</form>





<!-- SALES TABLE -->


<div class="card shadow">


<div class="card-header">


All Sales Transactions


</div>




<div class="card-body">


<table class="table table-hover align-middle">
<?php if (empty($transactions)):?>
    <h3 class="text-center text-muted my-4">No transaction recorded.</h3>
<?php else:?>    

<thead>


<tr>


<th>
Invoice
</th>


<th>
Customer
</th>


<th>
Payment
</th>


<th>
Amount
</th>


<th>
Cashier
</th>


<th>
Date
</th>


<th>
Action
</th>



</tr>


</thead>




<tbody>

<?php foreach($transactions as $transaction):?>

<tr>


<td>

<?= htmlspecialchars($transaction['invoice_number']) ?>

</td>


<td>

<?= htmlspecialchars($transaction['customer_name']) ?>

</td>


<td>

<span class="badge <?php 
    if ($transaction['payment_method'] === 'Cash') {
        echo 'bg-success';
    } elseif ($transaction['payment_method'] === 'Mobile Money') {
        echo 'bg-warning';
    } else {
        echo 'bg-primary';
    }
?>">
    <?= htmlspecialchars($transaction['payment_method']) ?>
</span>

</td>


<td>

GHS <?= htmlspecialchars($transaction['total_amount']) ?>

</td>


<td>

<?= htmlspecialchars($transaction['cashier_name']) ?>

</td>


<td>

     <?= (new DateTime($transaction['created_at']))->format('d F Y') ?>

</td>


<td>


<a class="btn btn-sm btn-primary" href=" /pos/receipt?id=<?= htmlspecialchars($transaction['id']) ?>">

View Receipt

</a>


</td>



</tr>

<?php endforeach?>


</tbody>

<?php endif?>

</table>



</div>



</div>


<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
