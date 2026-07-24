<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Stock In</h2>
    <button class="btn btn-primary">+ New Stock Entry</button>
</div>

<div class="row g-4">

    <!-- FORM -->
    <div class="col-lg-5">
        <form method="POST" action="/pos/stockin">
            <div class="card shadow p-4">
                <h5 class="mb-4">Add Stock</h5>

                <div class="mb-3">
                    <label class="form-label">Product</label>
                    <select class="form-select" name="product_id">
                        <option>Select Product</option>
                        <?php foreach($products as $product): ?>
                            <option value="<?= $product['id'] ?>">
                                <?= htmlspecialchars($product['name']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity Received</label>
                    <input type="number" class="form-control" name="quantity" placeholder="Enter quantity">
                </div>

                <div class="mb-3">
                    <label class="form-label">Cost Price</label>
                    <input type="number" class="form-control" name="cost_price" placeholder="Purchase price">
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier (Optional)</label>
                    <input type="text" class="form-control" name="supplier" placeholder="Supplier name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control">
                </div>

                <button class="btn btn-success w-100">Save Stock In</button>
            </div>
        </form>
    </div>

    <!-- SUMMARY -->
    <div class="col-lg-7">

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h6>Today's Stock Added</h6>
                    <h3>350</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h6>Products Updated</h6>
                    <h3>12</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow p-3">
                    <h6>Total Cost</h6>
                    <h3>GHS 5,000</h3>
                </div>
            </div>
        </div>

        <!-- RECENT STOCK -->
        <div class="card shadow">
            <div class="card-header">Recent Stock In</div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Cost</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Coca Cola</td>
                            <td>100</td>
                            <td>GHS 1000</td>
                            <td>21/07/26</td>
                        </tr>
                        <tr>
                            <td>Bread</td>
                            <td>50</td>
                            <td>GHS 400</td>
                            <td>21/07/26</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>