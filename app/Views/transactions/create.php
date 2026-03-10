<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="row">
    <!-- Left Column: Items Selection -->
    <div class="col-lg-7 d-flex flex-column h-100 mb-4">
        <h3 class="mb-3 fw-bold"><i class="bi bi-cart-plus text-primary me-2"></i> Issue & Receive Stocks</h3>
        <div class="card shadow-sm border-0 rounded-4 flex-grow-1">
            <div class="card-header bg-white border-bottom p-3">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-upc-scan text-muted"></i></span>
                    <input type="text" id="barcode_input" class="form-control border-start-0 ps-0" placeholder="Scan Barcode / Enter SKU and press Enter" autofocus>
                </div>
            </div>
            <div class="card-body p-0" style="max-height: 50vh; overflow-y: auto;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="item_table">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Item Name</th>
                                <th>SKU</th>
                                <th>Qty Avail</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data['items'] as $item): ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?= $item->name ?></td>
                                <td><small class="text-muted"><?= $item->sku ?></small></td>
                                <td><span class="badge bg-<?= $item->quantity <= $item->min_stock_level ? 'danger' : 'success' ?> rounded-pill"><?= $item->quantity ?></span></td>
                                <td>$<?= number_format($item->price, 2) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="addToCart(<?= $item->id ?>, 1)"><i class="bi bi-plus"></i> Add</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Cart -->
    <div class="col-lg-5 mb-4">
        <div class="card shadow border-0 rounded-4 h-100">
            <form action="<?= URLROOT ?>/transactions/create" method="POST" id="transaction_form">
                <div class="card-header bg-primary text-white border-bottom p-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-cart3 me-2"></i> Cart List</h5>
                </div>
                
                <div class="card-body p-0" style="min-height: 250px;">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Del</th>
                                </tr>
                            </thead>
                            <tbody id="cart_body">
                                <!-- Ajax loaded content -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-light p-4 rounded-bottom-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Transaction Type</label>
                            <select name="type" class="form-select form-select-lg" required>
                                <option value="issue">Issue Stock (Out)</option>
                                <option value="receive">Receive Stock (In)</option>
                                <option value="adjustment">Stock Adjustment</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Reference Number</label>
                            <input type="text" name="reference_no" class="form-control form-control-lg" placeholder="e.g. INV-1001" required>
                        </div>
                        <div class="col-12 mt-4 d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg fw-bold py-3"><i class="bi bi-check-circle me-2"></i> Submit Transaction</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const baseUrl = '<?= URLROOT ?>';

    function loadCart() {
        $.ajax({
            url: baseUrl + '/transactions/get_cart_html',
            type: 'GET',
            success: function(response) {
                $('#cart_body').html(response);
            }
        });
    }

    function addToCart(itemId, qty) {
        $.ajax({
            url: baseUrl + '/transactions/add_to_cart',
            type: 'POST',
            data: { item_id: itemId, quantity: qty },
            dataType: 'json',
            success: function(res) {
                if(res.status == 'success') loadCart();
                else alert(res.message);
            }
        });
    }

    function removeFromCart(itemId) {
        $.ajax({
            url: baseUrl + '/transactions/remove_from_cart',
            type: 'POST',
            data: { item_id: itemId },
            dataType: 'json',
            success: function(res) {
                if(res.status == 'success') loadCart();
            }
        });
    }

    $(document).ready(function() {
        loadCart();

        $('#barcode_input').on('keypress', function(e) {
            if(e.which == 13) {
                e.preventDefault();
                let code = $(this).val();
                if(code != '') {
                    $.ajax({
                        url: baseUrl + '/transactions/search_barcode',
                        type: 'POST',
                        data: { barcode: code },
                        dataType: 'json',
                        success: function(res) {
                            if(res.status == 'success') {
                                addToCart(res.item.id, 1);
                                $('#barcode_input').val('');
                            } else {
                                alert(res.message);
                            }
                        }
                    });
                }
            }
        });
    });
</script>

<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
