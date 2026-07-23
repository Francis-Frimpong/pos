<?php require_once __DIR__ . '/../pages/partials/pageHeader.php'; ?>


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        Edit Category
    </h2>

    <a href="/pos/categories" class="btn btn-secondary">
        Back
    </a>

</div>


<div class="row">

    <div class="col-lg-6">

        <div class="card shadow p-4">

            <form method="POST" action="/pos/categories/update">

                <input 
                    type="hidden"
                    name="id"
                    value="<?= $category['id'] ?>"
                >


                <div class="mb-3">

                    <label class="form-label">
                        Category Name
                    </label>


                    <input 
                        type="text"
                        class="form-control"
                        name="category"
                        value="<?= htmlspecialchars($category['name'] ?? '') ?>"
                        placeholder="Enter category name"
                    >

                </div>


                <button 
                    type="submit"
                    class="btn btn-primary w-100">

                    Update Category

                </button>


            </form>

        </div>

    </div>

</div>


<?php require_once __DIR__ . '/../pages/partials/pageFooter.php'; ?>