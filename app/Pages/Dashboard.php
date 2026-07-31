<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>


<div class="d-flex justify-content-between mb-4">


<h2>
Dashboard
</h2>


<a class="btn btn-primary" href="/pos/sales">

+ New Sale

</a>


</div>




<!-- Summary Cards -->


<div class="row g-4">



<div class="col-md-3">


<div class="card shadow stat-card p-3">


<div class="icon">
💰
</div>


<h6>
Today's Sales
</h6>


<h3>
GHS <?= number_format(htmlspecialchars($todaysTotal['today_sales'] ?? 0), 2) ?>
</h3>


</div>


</div>




<div class="col-md-3">


<div class="card shadow stat-card p-3">


<div class="icon">
🧾
</div>


<h6>
Total Transactions
</h6>


<h3>
<?= htmlspecialchars($totalTransactions['transaction']) ?>
</h3>


</div>


</div>




<div class="col-md-3">


<div class="card shadow stat-card p-3">


<div class="icon">
📦
</div>


<h6>
Total Products
</h6>


<h3>
    <?= htmlspecialchars($productTotal['product_name']) ?>
</h3>


</div>


</div>




<div class="col-md-3">


<div class="card shadow stat-card p-3">


<div class="icon">
⚠
</div>


<h6>
Low Stock Items
</h6>


<h3>
    <?= htmlspecialchars($lowStock['low_stock']) ?>
</h3>


</div>


</div>



</div>





<div class="row mt-5">



<!-- Recent Sales -->


<div class="col-lg-8">


<div class="card shadow">


<div class="card-header">

Recent Sales

</div>



<div class="card-body">


<table class="table">
<?php if (empty($recentSales)):?>
    <h3 class="text-center text-muted my-4">No sales has been made.</h3>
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
Amount
</th>

<th>
Date
</th>


</tr>


</thead>



<tbody>

<?php foreach($recentSales as $sales):?>
<tr>

<td>
    <?= htmlspecialchars($sales['invoice_number']) ?>
</td>

<td>
    <?= htmlspecialchars($sales['customer_name'])?>
</td>

<td>
GHS <?= htmlspecialchars($sales['total_amount'])?>
</td>

<td>
<?= (new DateTime($sales['created_at']))->format('d F Y') ?>
</td>


</tr>
<?php endforeach ?>
</tbody>
<?php endif ?>


</table>



</div>


</div>


</div>





<!-- Low Stock -->


<div class="col-lg-4">


<div class="card shadow">


<div class="card-header">

Low Stock

</div>

<?php if(empty($lowStockTable)):?>
    No product has low stock.
<?php else:?>
<div class="card-body">


<ul class="list-group">

<?php foreach($lowStockTable as $stock): ?>
<li class="list-group-item d-flex justify-content-between">

<?= htmlspecialchars($stock['name']) ?>

<span class="<?=  $stock['quantity'] < 5 ? 'badge bg-danger': 'badge bg-warning'?>">
    <?= htmlspecialchars($stock['quantity']) ?> left
</span>

</li>
<?php endforeach?>

</ul>


</div>
<?php endif ?>


</div>


</div>


<?php require_once __DIR__ .'/../Pages/partials/pageFooter.php';?>