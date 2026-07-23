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
<?php if(empty($categories)):?>
    <h3 class="text-center text-muted my-4">No product has been added!</h3>
<?php else:?>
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
    <?php foreach($categories AS $category):?>



        <tbody>


        <tr>

        <td>
            <?= htmlspecialchars($category['id']) ?>
        </td>


        <td>
            <?= htmlspecialchars($category['name']) ?>
        </td>


        <td>
            <?= htmlspecialchars($category['quantity']) ?> Products
        </td>


        <td>
            <?= (new DateTime($category['created_at']))->format('d F Y') ?>
        </td>


        <td>


        <a
            href="/pos/categories/edit?id=<?= $category['id'] ?>"
            class="btn btn-sm btn-warning"
        >

        Edit

        </a>

        <form action="/pos/categories/delete" method="POST">
            <input type="hidden" name="category_id" value="<?= $category['id'] ?>">
            <button class="btn btn-sm btn-danger">
    
                Delete
    
            </button>

        </form>


        </td>


        </tr>
        </tbody>
<?php endforeach?>
<?php endif?>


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

<form method="POST" action="/pos/categories">

    <input 
        type="text"
        class="form-control"
        name="category"
        placeholder="Enter category name">

    <div class="modal-footer">

        <button 
            type="button"
            class="btn btn-secondary"
            data-bs-dismiss="modal">
            Close
        </button>


        <button 
            type="submit"
            class="btn btn-primary">
            Save Category
        </button>

    </div>

</form>


</div>






</div>


</div>

<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>



