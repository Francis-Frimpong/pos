<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>
    <div class="d-flex justify-content-between align-items-center mb-4">


<h2>

Add Product

</h2>


<a href="#" class="btn btn-secondary">

Back

</a>


</div>





<div class="row justify-content-center">


<div class="col-lg-7">


<div class="card shadow p-4">


<h5 class="mb-4">

Product Information

</h5>




<form method="POST" action="/pos/products/add">



<!-- PRODUCT NAME -->


<div class="mb-3">


<label class="form-label">

Product Name

</label>


<input 
type="text"
class="form-control"
name="name"
placeholder="Enter product name">


</div>







<!-- DESCRIPTION -->


<div class="mb-3">


<label class="form-label">

Description

</label>


<textarea 
class="form-control"
rows="4"
name="description"
placeholder="Enter product description"></textarea>


</div>








<!-- CATEGORY -->


<div class="mb-3">


<label class="form-label">

Category

</label>


<select class="form-select" name="category">
<option>
    Select Category
</option>
<?php foreach( $categories as $category):?>

<option value="<?= $category['id'] ?>">
<?= htmlspecialchars($category['name']) ?>
</option>

<?php endforeach?>

</select>


</div>








<div class="row">


<!-- COST PRICE -->


<div class="col-md-6">


<div class="mb-3">


<label class="form-label">

Cost Price

</label>


<div class="input-group">


<span class="input-group-text">

GHS

</span>


<input 
type="number"
class="form-control"
name="cost-price"
placeholder="0.00">


</div>


</div>


</div>





<!-- SELLING PRICE -->


<div class="col-md-6">


<div class="mb-3">


<label class="form-label">

Selling Price

</label>


<div class="input-group">


<span class="input-group-text">

GHS

</span>


<input 
type="number"
class="form-control"
name="selling-price"
placeholder="0.00">


</div>


</div>


</div>



</div>








<button class="btn btn-primary w-100">

Save Product

</button>




</form>



</div>


</div>


</div>


<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
