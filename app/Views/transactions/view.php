<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="bi bi-file-earmark-text text-primary me-2"></i> Transaction Details</h2>
            <button class="btn btn-outline-secondary shadow-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print Receipt</button>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-5">
                <div class="row border-bottom pb-4 mb-4">
                    <div class="col-md-6 border-end d-flex align-items-center">
                        <div class="text-center w-100">
                            <h3 class="fw-bold"><i class="bi bi-receipt mb-2 text-muted"></i> IMS Invoice</h3>
                            <h5 class="text-muted mb-0">Ref: <span class="fw-bold text-dark"><?= $data['transaction']->reference_no ?></span></h5>
                        </div>
                    </div>
                    <div class="col-md-6 ps-md-4">
                        <div class="fw-bold text-muted mb-1 text-uppercase">Transaction ID: <span class="text-dark">#<?= sprintf('%05d', $data['transaction']->id) ?></span></div>
                        <div class="fw-bold text-muted mb-1 text-uppercase">Type: 
                            <span class="text-uppercase badge bg-<?= $data['transaction']->type == 'issue' ? 'warning text-dark' : 'success' ?>"><?= $data['transaction']->type ?></span>
                        </div>
                        <div class="fw-bold text-muted mb-1 text-uppercase">Date: <span class="text-dark"><?= date('F d, Y h:i A', strtotime($data['transaction']->created_at)) ?></span></div>
                        <div class="fw-bold text-muted text-uppercase">Handled By: <span class="text-dark"><i class="bi bi-person me-1"></i> <?= $data['transaction']->user_name ?></span></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="50%">Item Name</th>
                                <th width="15%" class="text-end">Unit Price</th>
                                <th width="10%" class="text-center">Qty</th>
                                <th width="15%" class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = 0; $count = 1; ?>
                            <?php foreach($data['transaction']->items as $item): ?>
                            <?php $subtotal = $item->quantity * $item->price; $total += $subtotal; ?>
                            <tr>
                                <td class="text-muted"><?= $count++ ?></td>
                                <td class="fw-semibold"><?= $item->item_name ?></td>
                                <td class="text-end">$<?= number_format($item->price, 2) ?></td>
                                <td class="text-center fw-bold bg-light"><?= $item->quantity ?></td>
                                <td class="text-end fw-semibold">$<?= number_format($subtotal, 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <td colspan="3" class="text-end text-uppercase fw-bold">Total Items:</td>
                                <td class="text-center fw-bold fs-5"><?= $data['transaction']->total_items ?></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end text-uppercase fw-bold">Grand Total:</td>
                                <td class="text-end fw-bold fs-5">$<?= number_format($total, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-top text-center text-muted">
                    <small>Auto-generated receipt from IMS System.<br>Thank you for your transaction.</small>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
