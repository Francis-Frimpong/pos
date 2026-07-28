<?php
$totalItems = 0;
$subtotal = 0;


if(isset($_SESSION['cart']))
{

    foreach($_SESSION['cart'] as $item)
    {

        $totalItems += $item['quantity'];

        $subtotal += $item['subtotal'];

    }

}


$total = $subtotal;

?>

<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>

<div class="card shadow-lg">


    <div class="card-header bg-primary text-white py-3">

        <h3 class="mb-0">
            🛒 New Sale
        </h3>

    </div>



    <div class="card-body">


        <div class="row">


            <!-- LEFT SIDE -->

            <div class="col-lg-8">


                <!-- CUSTOMER INFORMATION -->

                <div class="card shadow-sm border-0 mb-4">


                    <div class="card-body">


                        <form 
                            method="POST"
                            action="/pos/sales/add-item">


                            <!-- ADD PRODUCT -->


                            <h5 class="mb-3 mt-3">
                                Add Product
                            </h5>



                            <div class="row align-items-end">


                                <div class="col-md-6 mb-3">


                                    <label class="form-label">
                                        Product
                                    </label>


                                    <select
                                        name="product_id"
                                        class="form-select">


                                        <option>
                                            Select Product
                                        </option>


                                        <?php foreach($products as $product): ?>


                                            <option value="<?= $product['id'] ?>">


                                                <?= htmlspecialchars($product['name']) ?>


                                            </option>


                                        <?php endforeach; ?>


                                    </select>


                                </div>




                                <div class="col-md-3 mb-3">


                                    <label class="form-label">
                                        Quantity
                                    </label>


                                    <input
                                        type="number"
                                        name="quantity"
                                        class="form-control"
                                        min="1">


                                </div>




                                <div class="col-md-3 mb-3">


                                    <button
                                        type="submit"
                                        class="btn btn-success w-100">


                                        Add Item


                                    </button>


                                </div>


                            </div>



                        </form>



                    </div>


                </div>





                <!-- CART TABLE -->


                <div class="card shadow-sm border-0">


                    <div class="card-body">


                        <h5 class="mb-3">
                            Sale Items
                        </h5>



                        <div class="table-responsive">


                            <table class="table table-hover align-middle">


                                <thead>


                                    <tr>


                                        <th>
                                            Product
                                        </th>


                                        <th>
                                            Price
                                        </th>


                                        <th>
                                            Qty
                                        </th>


                                        <th>
                                            Subtotal
                                        </th>


                                        <th>
                                            Action
                                        </th>


                                    </tr>


                                </thead>




                                <tbody>



                                    <!-- Example cart item -->

                                    <tr>


                                        <td>
                                            Coca Cola
                                        </td>


                                        <td>
                                            GHS 15.00
                                        </td>


                                        <td>
                                            2
                                        </td>


                                        <td>
                                            GHS 30.00
                                        </td>


                                        <td>


                                            <button
                                                class="btn btn-sm btn-danger">


                                                Remove


                                            </button>


                                        </td>


                                    </tr>



                                </tbody>


                            </table>


                        </div>


                    </div>


                </div>


            </div>





            <!-- RIGHT SIDE -->


            <div class="col-lg-4">





                <!-- ORDER SUMMARY -->


                <div class="card bg-dark text-white shadow-sm">


                    <div class="card-body">


                        <h4 class="mb-4">
                            Order Summary
                        </h4>



                        <div class="d-flex justify-content-between mb-3">


                            <span>
                                Total Items
                            </span>


                            <strong>
                                <?= htmlspecialchars($totalItems) ?>
                            </strong>


                        </div>




                        <div class="d-flex justify-content-between mb-3">


                            <span>
                                Subtotal
                            </span>


                            <strong>
                                GHS <?= number_format($subtotal,2) ?>
                            </strong>


                        </div>



                        <hr>




                        <div class="d-flex justify-content-between mb-4">


                            <h5>
                                Total
                            </h5>


                            <h5>
                                GHS <?= number_format($total,2) ?>
                            </h5>


                        </div>





                        <!-- COMPLETE SALE -->


                        <form 
                            method="POST"
                            action="/pos/sales">

                            
                            <div class="row">


                                <h5 class="mb-3">
                                    Customer Information
                                </h5>
                                <div class="col-md-6 mb-3">
                                    
                                    
                                    <label class="form-label">
                                        Customer Name
                                    </label>
                                    
                                    
                                    <input
                                    type="text"
                                    name="customer_name"
                                    class="form-control"
                                    placeholder="Walk-in Customer">
                                    
                                    
                                </div>
                                
                                
                                
                                
                                <div class="col-md-6 mb-3">
                                    
                                    
                                    <label class="form-label">
                                        Payment Method
                                    </label>
                                    
                                    
                                    <select
                                    name="payment_method"
                                    class="form-select">
                                    
                                    
                                    <option value="Cash">
                                        Cash
                                    </option>
                                    
                                    
                                    <option value="Mobile Money">
                                        Mobile Money
                                    </option>
                                    
                                    
                                    <option value="Card">
                                        Card
                                    </option>
                                    
                                    
                                </select>
                                
                                
                            </div>

                             <div class="col-md-6 mb-3">
                                    
                                    
                                    <label class="form-label">
                                        Cashier
                                    </label>
                                    
                                    
                                    <input
                                    type="text"
                                    name="cashier_name"
                                    class="form-control"
                                    placeholder="Cashier">
                                    
                                    
                                </div>
                        </div>

                            <button
                                type="submit"
                                class="btn btn-success w-100 mb-2">


                                Complete Sale


                            </button>



                        </form>



                        <button
                            class="btn btn-outline-light w-100">


                            Clear Cart


                        </button>



                    </div>


                </div>


            </div>



        </div>


    </div>


</div>
<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>
