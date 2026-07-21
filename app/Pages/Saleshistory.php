<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>





<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

Sales History

</h2>


<button class="btn btn-primary">

+ New Sale

</button>


</div>




<!-- SUMMARY CARDS -->


<div class="row g-4 mb-4">



<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Today's Sales
</h6>


<h3>
GHS 2,450
</h3>


</div>


</div>





<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Transactions Today
</h6>


<h3>
35
</h3>


</div>


</div>





<div class="col-md-4">


<div class="card shadow summary-card">


<h6>
Average Sale
</h6>


<h3>
GHS 70
</h3>


</div>


</div>



</div>







<!-- FILTER AREA -->


<div class="card shadow p-3 mb-4">


<div class="row g-3">


<div class="col-md-5">


<label class="form-label">

Search Invoice / Customer

</label>


<input 
class="form-control"
placeholder="INV-00001 or customer name">


</div>




<div class="col-md-3">


<label class="form-label">

From Date

</label>


<input 
type="date"
class="form-control">


</div>




<div class="col-md-3">


<label class="form-label">

To Date

</label>


<input 
type="date"
class="form-control">


</div>




<div class="col-md-1 d-flex align-items-end">


<button class="btn btn-primary w-100">

🔍

</button>


</div>



</div>


</div>







<!-- SALES TABLE -->


<div class="card shadow">


<div class="card-header">


All Sales Transactions


</div>




<div class="card-body">


<table class="table table-hover align-middle">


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



<tr>


<td>

INV-00001

</td>


<td>

Walk-in Customer

</td>


<td>

<span class="badge bg-success">

Cash

</span>

</td>


<td>

GHS 150

</td>


<td>

Francis

</td>


<td>

21/07/2026

</td>


<td>


<button class="btn btn-sm btn-primary">

View Receipt

</button>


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

<span class="badge bg-warning">

Mobile Money

</span>

</td>


<td>

GHS 85

</td>


<td>

Francis

</td>


<td>

21/07/2026

</td>


<td>


<button class="btn btn-sm btn-primary">

View Receipt

</button>


</td>



</tr>






<tr>


<td>

INV-00003

</td>


<td>

Ama

</td>


<td>

<span class="badge bg-info">

Card

</span>

</td>


<td>

GHS 230

</td>


<td>

Francis

</td>


<td>

20/07/2026

</td>


<td>


<button class="btn btn-sm btn-primary">

View Receipt

</button>


</td>



</tr>



</tbody>


</table>



</div>



</div>


<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
