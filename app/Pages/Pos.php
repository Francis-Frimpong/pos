<?php require_once __DIR__ .'/../pages/partials/pageHeader.php';?>

<div class="container py-5">

    <div class="card shadow-lg main-card">

        <div class="card-header bg-primary text-white py-3">
            <h3 class="mb-0">
                🛒 POS
            </h3>
        </div>

        <div class="card-body p-4">

            <div class="row">

                <!-- FORM -->

                <div class="col-lg-8">

                    <h5 class="mb-3">
                        Sale Information
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Customer Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Enter customer name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Cashier
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                placeholder="Cashier name">
                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Product Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Enter product name">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            class="form-control"
                            rows="4"
                            placeholder="Product description, notes, special instructions..."></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Price (GHS)
                            </label>

                            <input
                                type="number"
                                class="form-control">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Quantity
                            </label>

                            <input
                                type="number"
                                class="form-control">

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Payment Method
                        </label>

                        <select class="form-select">

                            <option>Cash</option>
                            <option>Mobile Money</option>
                            <option>Card</option>

                        </select>

                    </div>

                </div>

                <!-- SUMMARY -->

                <div class="col-lg-4">

                    <div class="summary-card p-4">

                        <h4 class="mb-4">
                            Order Summary
                        </h4>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>
                            <strong>GHS 0.00</strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax</span>
                            <strong>GHS 0.00</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <h5>Total</h5>
                            <h5>GHS 0.00</h5>
                        </div>

                        <div class="d-grid gap-2 mt-4">

                            <button class="btn btn-light">
                                💾 Save Sale
                            </button>

                            <button class="btn btn-success">
                                🖨 Print Receipt
                            </button>

                            <button class="btn btn-outline-light">
                                🗑 Clear Form
                            </button>

                        </div>

                    </div>

                    <!-- RECEIPT PREVIEW -->

                    <div class="card mt-4 shadow-sm">

                        <div class="card-body">

                            <h6 class="text-center">
                                Receipt Preview
                            </h6>

                            <hr>

                            <p>
                                Customer: Francis
                            </p>

                            <p>
                                Product: Coca Cola
                            </p>

                            <p>
                                Qty: 2
                            </p>

                            <p>
                                Total: GHS 30.00
                            </p>

                            <hr>

                            <p class="text-center mb-0">
                                Thank You
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php require_once __DIR__ .'/../pages/partials/pageFooter.php';?>