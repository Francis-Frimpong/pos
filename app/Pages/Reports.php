<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>



<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
Reports Dashboard
</h2>

<a href="/pos/reports/pdf?start_date=<?= $_GET['start_date'] ?>&end_date=<?= $_GET['end_date'] ?>"
class="btn btn-danger">
Generate PDF
</a>

</div>


<!-- FILTERS -->

<div class="card shadow p-3 mb-4">

<div class="row g-3">

<div class="col-md-4">
<form method="GET">

    <label class="form-label">
        From Date
    </label>
    
    <input type="date" class="form-control" name="start_date">
    
</div>

<div class="col-md-4">
    
    <label class="form-label">
        To Date
    </label>
    
    <input type="date" class="form-control" name="end_date">
    
</div>

<div class="col-md-4 d-flex align-items-end">
    
    <button class="btn btn-primary w-100">
        Generate Report
    </button>
    
</div>
</form>

</div>

</div>



<!-- SUMMARY CARDS -->

<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="card shadow report-card">

<h6>Total Revenue</h6>

<h3>GHS <?= number_format(htmlspecialchars($periodRevenue['revenue'] ?? 0), 2) ?></h3>

</div>

</div>


<div class="col-md-3">

<div class="card shadow report-card">

<h6>Total Sales</h6>

<h3><?= htmlspecialchars($totalSales['total_sales'] ?? 0) ?></h3>

</div>

</div>


<div class="col-md-3">

<div class="card shadow report-card">

<h6>Products Sold</h6>

<h3><?= htmlspecialchars($productSold['product_sold'] ?? 0) ?></h3>

</div>

</div>


<div class="col-md-3">

<div class="card shadow report-card">

<h6>Average Sale</h6>

<h3>GHS <?= number_format(htmlspecialchars($averageAmount['average_amount'] ?? 0), 2)?></h3>

</div>

</div>

</div>



<!-- CHART PLACEHOLDERS -->

<div class="row g-4 mb-4">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header">

Sales Trend

</div>

<div class="card-body text-center">

<div style="height:300px;background:#f8f9fa;border-radius:10px;display:flex;align-items:center;justify-content:center;">
<?php if(empty($salesTrend)):?>
<h1>📈 Sales Chart Here</h1>
<?php else:?>
<canvas id="salesChart"></canvas>
<?php endif?>

</div>

</div>

</div>

</div>



<div class="col-lg-4">

<div class="card shadow">

<div class="card-header">

Payment Methods

</div>

<div class="card-body">

<table class="table">
<?php if(empty($paymentMethods)):?>
    report not generated
<?php else:?>
<?php foreach($paymentMethods as $method): ?>

<tr>

<td>
<?= htmlspecialchars($method['payment_method']) ?>
</td>

<td>
<?= htmlspecialchars(round($method['percentage'], 2)) ?>%
</td>

</tr>

<?php endforeach; ?>
<?php endif?>

</table>

</div>

</div>

</div>

</div>



<!-- BEST SELLING PRODUCTS -->

<div class="card shadow mb-4">

<div class="card-header">

Best Selling Products

</div>

<div class="card-body">

<table class="table table-hover">
<?php if (empty($bestSellingProds)):?>
    <h3 class="text-center text-muted my-4">No report generated.</h3>
<?php else:?>    

<thead>

<tr>

<th>Product</th>
<th>Units Sold</th>
<th>Revenue</th>

</tr>

</thead>

<tbody>
    <?php foreach($bestSellingProds as $bestproduct):?>

<tr>

<td><?= htmlspecialchars($bestproduct['name']) ?></td>
<td><?= htmlspecialchars($bestproduct['unit_sold']) ?></td>
<td>GHS <?= number_format(htmlspecialchars($bestproduct['revenue'] ?? 0),2) ?></td>

</tr>
<?php endforeach?>
</tbody>
<?php endif?>

</table>

</div>

</div>



<!-- INVENTORY STATUS -->

<div class="card shadow">

<div class="card-header">

Inventory Status

</div>

<div class="card-body">

<table class="table table-hover">
<?php if (empty($inventoryStatus)):?>
    <h3 class="text-center text-muted my-4">No report generated.</h3>
<?php else:?>   
<thead>

<tr>

<th>Product</th>
<th>Current Stock</th>
<th>Status</th>

</tr>

</thead>

<tbody>
<?php foreach($inventoryStatus as $status):?>
<tr>

<td><?= htmlspecialchars($status['name']) ?></td>

<td><?= htmlspecialchars($status['quantity']) ?></td>

<td>

<span class="<?php
    if($status['quantity'] <= 10){
        echo 'badge bg-warning';
        }elseif ($status['quantity'] === 0){
            echo 'badge bg-danger';
            }else{
            echo 'badge bg-success';
        }
?>">

<?php if($status['quantity'] <= 10): ?>
    Low Stock
<?php elseif($status['quantity'] === 0): ?>
    Out of Stock
<?php else: ?>
    In Stock
<?php endif ?>

</span>

</td>

</tr>

<?php endforeach?>
</tbody>
<?php endif?>

</table>

</div>

</div>



<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
