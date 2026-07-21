<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>


<div class="d-flex justify-content-between mb-4">


<h2>
Dashboard
</h2>


<button class="btn btn-primary">

+ New Sale

</button>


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
GHS 2,450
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
45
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
120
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
8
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


<tr>

<td>
INV-00001
</td>

<td>
Walk-in Customer
</td>

<td>
GHS 150
</td>

<td>
21/07/26
</td>


</tr>



<tr>

<td>
INV-00002
</td>

<td>
Kwame
</td>

<td>
GHS 80
</td>

<td>
21/07/26
</td>


</tr>



</tbody>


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



<div class="card-body">


<ul class="list-group">


<li class="list-group-item d-flex justify-content-between">

Coca Cola

<span class="badge bg-danger">
5 left
</span>

</li>


<li class="list-group-item d-flex justify-content-between">

Bread

<span class="badge bg-warning">
10 left
</span>

</li>



<li class="list-group-item d-flex justify-content-between">

Rice

<span class="badge bg-danger">
3 left
</span>

</li>


</ul>


</div>


</div>


</div>


<?php require_once __DIR__ .'/../Pages/partials/pageFooter.php';?>