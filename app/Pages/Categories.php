<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>



<div class="d-flex justify-content-between align-items-center mb-4">


<h2>
Categories
</h2>


<button 
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addCategory">

+ Add Category

</button>


</div>



<div class="card shadow">


<div class="card-body">


<table class="table table-hover">


<thead>

<tr>

<th>
#
</th>

<th>
Category Name
</th>

<th>
Products
</th>

<th>
Created Date
</th>

<th>
Action
</th>


</tr>


</thead>



<tbody>


<tr>

<td>
1
</td>


<td>
Beverages
</td>


<td>
25 Products
</td>


<td>
21 July 2026
</td>


<td>


<button class="btn btn-sm btn-warning">

Edit

</button>


<button class="btn btn-sm btn-danger">

Delete

</button>


</td>


</tr>




<tr>

<td>
2
</td>


<td>
Food Items
</td>


<td>
40 Products
</td>


<td>
20 July 2026
</td>


<td>


<button class="btn btn-sm btn-warning">

Edit

</button>


<button class="btn btn-sm btn-danger">

Delete

</button>


</td>


</tr>


</tbody>


</table>


</div>


</div>



</div>




<!-- Add Category Modal -->


<div class="modal fade" id="addCategory">


<div class="modal-dialog">


<div class="modal-content">



<div class="modal-header">


<h5>
Add Category
</h5>


<button 
class="btn-close"
data-bs-dismiss="modal">
</button>


</div>



<div class="modal-body">


<label class="form-label">

Category Name

</label>


<input 
type="text"
class="form-control"
placeholder="Enter category name">


</div>



<div class="modal-footer">


<button 
class="btn btn-secondary"
data-bs-dismiss="modal">

Close

</button>



<button class="btn btn-primary">

Save Category

</button>


</div>



</div>


</div>

<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>



