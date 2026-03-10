<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>

<div class="container-fluid">
    <h3 class="mb-4 text-secondary"><i class="bi bi-speedometer2"></i> Dashboard View</h3>

    <div class="row g-4 mb-4">
        <!-- Stock Alerts -->
        <div class="col-md-4">
            <div class="card bg-danger text-white shadow h-100 py-2 border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-uppercase mb-1">Low Stock Alerts</div>
                        <div class="h3 mb-0 fw-bold"><?= count($data['low_stock_items']); ?> Items</div>
                    </div>
                    <i class="bi bi-exclamation-triangle-fill fs-1 text-white-50"></i>
                </div>
            </div>
        </div>

        <!-- Total Items -->
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow h-100 py-2 border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-uppercase mb-1">Total Items in System</div>
                        <div class="h3 mb-0 fw-bold"><?= $data['total_items'] ?> Items</div>
                    </div>
                    <i class="bi bi-box-seam fs-1 text-white-50"></i>
                </div>
            </div>
        </div>

        <!-- Total Issued -->
        <div class="col-md-4">
            <div class="card bg-success text-white shadow h-100 py-2 border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-uppercase mb-1">Total Issued Quality</div>
                        <div class="h3 mb-0 fw-bold"><?= $data['total_issued'] ?> Pcs</div>
                    </div>
                    <i class="bi bi-cart-check fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert details-->
    <?php if(count($data['low_stock_items']) > 0): ?>
    <div class="alert alert-warning border-start border-warning border-4 shadow-sm" role="alert">
        <h5 class="alert-heading fw-bold"><i class="bi bi-bell-fill mb-2"></i> Action Required! Low Stock Detected.</h5>
        <hr>
        <div class="table-responsive">
            <table class="table table-sm table-warning mb-0 align-middle">
                <thead>
                    <tr><th>SKU</th><th>Name</th><th>Min Stock</th><th>Current QTY</th></tr>
                </thead>
                <tbody>
                    <?php foreach($data['low_stock_items'] as $item): ?>
                    <tr>
                        <td><?= $item->sku ?></td>
                        <td><?= $item->name ?></td>
                        <td><?= $item->min_stock_level ?></td>
                        <td class="text-danger fw-bold"><?= $item->quantity ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-3 border-0 rounded-top d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary"><i class="bi bi-arrow-left-right me-2"></i> Recent Transactions</h6>
                    <a href="<?= URLROOT ?>/transactions" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 p-2">
                            <thead class="table-light"><tr><th>Type</th><th>Ref#</th><th>Items</th><th>Date</th></tr></thead>
                            <tbody>
                                <?php foreach($data['recent_transactions'] as $tx): ?>
                                <tr>
                                    <td><span class="badge bg-<?= $tx->type == 'issue' ? 'warning text-dark' : 'success' ?>"><?= ucfirst($tx->type) ?></span></td>
                                    <td><?= $tx->reference_no ?></td>
                                    <td><?= $tx->total_items ?></td>
                                    <td class="text-muted"><small><?= date('M d, H:i', strtotime($tx->created_at)) ?></small></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Audit Logs -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-3 border-0 rounded-top">
                    <h6 class="m-0 fw-bold text-secondary"><i class="bi bi-shield-lock me-2"></i> Recent Audit Logs</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light"><tr><th>User</th><th>Action</th><th>Target</th><th>Time</th></tr></thead>
                            <tbody>
                                <?php foreach($data['recent_audits'] as $audit): ?>
                                <tr>
                                    <td><small class="fw-bold"><?= $audit->username ?? 'System' ?></small></td>
                                    <td>
                                        <span class="badge bg-<?= ($audit->action == 'delete' || $audit->action == 'logout') ? 'danger' : (($audit->action == 'create' || $audit->action == 'login') ? 'success' : 'info') ?>"><?= strtoupper($audit->action) ?></span>
                                    </td>
                                    <td><small><?= $audit->table_name ?> (<?= $audit->record_id ?>)</small></td>
                                    <td class="text-muted"><small><?= date('M d, H:i', strtotime($audit->created_at)) ?></small></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
