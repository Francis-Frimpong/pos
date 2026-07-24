<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>
    <div class="d-flex justify-content-between align-items-center mb-4">


<h2>

Edit Product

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




<form method="POST" action="/pos/products/update">

        <input 
            type="hidden"
            name="id"
            value="<?= $product['id'] ?>"
        >

<!-- PRODUCT NAME -->


<div class="mb-3">


<label class="form-label">

Product Name

</label>


<input 
type="text"
class="form-control"
name="name"
value="<?= htmlspecialchars($product['name'] )?>"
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
placeholder="Enter product description">
    <?= htmlspecialchars($product['description']) ?>
</textarea>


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

<option 
    value="<?= $category['id'] ?>"
    <?= $category['id'] == $product['category_id'] ? 'selected' : '' ?>>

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
value="<?= htmlspecialchars($product['cost_price']) ?>"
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
value="<?= htmlspecialchars($product['selling_price']) ?>"
placeholder="0.00">


</div>


</div>


</div>



</div>








<button class="btn btn-primary w-100">

update Product

</button>




</form>



</div>


</div>


</div>


<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
