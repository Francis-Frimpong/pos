<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>

<div class="d-flex justify-content-between mb-4">


<h2>
Products
</h2>


<a class="btn btn-primary" href="/pos/products/add">

+ Add Product

</a>


</div>




<div class="card shadow">


<div class="card-body">


<table class="table table-hover">
<?php if(empty($products)):?>
    <h3 class="text-center text-muted my-4">No product has been added!</h3>
<?php else:?>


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
    <?php foreach($products as $product):?>

    <tr>

    <td><?= htmlspecialchars($product['id']) ?></td>

    <td><?= htmlspecialchars($product['name']) ?></td>

    <td><?= htmlspecialchars($product['category_name']) ?></td>

    <td><?= $product['cost_price'] ?></td>

    <td><?= $product['selling_price'] ?></td>

    <td>
   <span class="<?=
    $product['quantity'] == 0
        ? 'badge bg-danger'
        : ($product['quantity'] <= 10
            ? 'badge bg-warning'
            : 'badge bg-success')
    ?>">

        <?= htmlspecialchars($product['quantity']) ?>

    </span>
    </td>


    <td>

    
             <div class="d-flex gap-2 align-items-center">

            <a
                href="/pos/products/edit?id=<?= $product['id'] ?>"
                class="btn btn-sm btn-warning">

                Edit

            </a>


            <form 
                action="/pos/products/delete" 
                method="POST"
                class="mb-0">

                <input 
                    type="hidden" 
                    name="product_id" 
                    value="<?= $product['id'] ?>">


                <button 
                    type="submit"
                    class="btn btn-sm btn-danger">

                    Delete

                </button>

            </form>

        </div>

    </td>


    </tr>

<?php endforeach; ?>
</tbody>
<?php endif;?>

</table>


</div>


</div>




<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>