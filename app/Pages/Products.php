<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>

<div class="d-flex justify-content-between mb-4">


<h2>
Products
</h2>


<button class="btn btn-primary">

+ Add Product

</button>


</div>




<div class="card shadow">


<div class="card-body">


<table class="table table-hover">


<thead>

<tr>

<th>#</th>
<th>Name</th>
<th>Category</th>
<th>Cost Price</th>
<th>Selling Price</th>
<th>Stock</th>
<th>Action</th>

</tr>

</thead>



<tbody>


<tr>

<td>1</td>

<td>Coca Cola</td>

<td>Beverages</td>

<td>GHS 10</td>

<td>GHS 15</td>

<td>
<span class="badge bg-success">
100
</span>
</td>


<td>

<button class="btn btn-warning btn-sm">
Edit
</button>


<button class="btn btn-danger btn-sm">
Delete
</button>


</td>


</tr>




<tr>

<td>2</td>

<td>Bread</td>

<td>Food</td>

<td>GHS 8</td>

<td>GHS 12</td>

<td>

<span class="badge bg-warning">
10
</span>

</td>


<td>

<button class="btn btn-warning btn-sm">
Edit
</button>


<button class="btn btn-danger btn-sm">
Delete
</button>


</td>


</tr>


</tbody>


</table>


</div>


</div>




<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>