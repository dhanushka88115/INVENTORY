<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i> Transactions History</h2>
    <div>
        <a href="<?= URLROOT ?>/transactions/export" class="btn btn-outline-success shadow-sm me-2"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export</a>
        <a href="<?= URLROOT ?>/transactions/create" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i> New Transaction</a>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Transaction ID</th>
                        <th>Type</th>
                        <th>Reference No</th>
                        <th>Total Items</th>
                        <th>Total Amount</th>
                        <th>User</th>
                        <th>Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data['transactions']) > 0): ?>
                        <?php foreach($data['transactions'] as $tx) : ?>
                            <tr>
                                <td class="fw-bold text-secondary">#<?= sprintf('%05d', $tx->id) ?></td>
                                <td>
                                    <?php if($tx->type == 'issue'): ?>
                                        <span class="badge bg-warning text-dark"><i class="bi bi-arrow-down-right"></i> Issue (Out)</span>
                                    <?php elseif($tx->type == 'receive'): ?>
                                        <span class="badge bg-success"><i class="bi bi-arrow-up-right"></i> Receive (In)</span>
                                    <?php else: ?>
                                        <span class="badge bg-info text-dark"><i class="bi bi-arrow-left-right"></i> Adj.</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $tx->reference_no ?></td>
                                <td><?= $tx->total_items ?></td>
                                <td class="fw-semibold text-primary">$<?= number_format($tx->total_price, 2) ?></td>
                                <td><i class="bi bi-person me-1"></i> <?= $tx->user_name ?></td>
                                <td class="text-muted"><small><?= date('M d, Y h:i A', strtotime($tx->created_at)) ?></small></td>
                                <td class="text-center">
                                    <a href="<?= URLROOT ?>/transactions/view_details/<?= $tx->id ?>" class="btn btn-sm btn-outline-secondary shadow-sm">View <i class="bi bi-chevron-right ms-1"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">No transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
