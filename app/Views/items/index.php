<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold"><i class="bi bi-boxes text-primary me-2"></i> Inventory Items</h2>
    <div>
        <a href="<?= URLROOT ?>/items/export" class="btn btn-outline-success shadow-sm me-2"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV</a>
        <a href="<?= URLROOT ?>/items/add" class="btn btn-primary shadow-sm"><i class="bi bi-plus-lg me-1"></i> Add Item</a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4 rounded-4">
    <div class="card-body bg-light border-bottom p-3">
        <form action="<?= URLROOT ?>/items" method="GET" class="row gx-2 gy-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name, SKU, or Barcode..." value="<?= $data['search'] ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach($data['categories'] as $cat): ?>
                        <option value="<?= $cat->id ?>" <?= ($data['cat_selected'] == $cat->id) ? 'selected' : '' ?>><?= $cat->name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-dark w-100"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
        </form>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>SKU / Barcode</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Cost ($)</th>
                        <th>Stock Qty</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data['items']) > 0): ?>
                        <?php foreach($data['items'] as $item) : ?>
                            <tr>
                                <td>
                                    <strong><?= $item->sku ?></strong><br>
                                    <small class="text-muted"><i class="bi bi-upc-scan me-1"></i> <?= $item->barcode ?: 'N/A' ?></small>
                                </td>
                                <td class="fw-semibold text-primary"><?= $item->name ?></td>
                                <td><span class="badge bg-secondary"><?= $item->category_name ?></span></td>
                                <td><?= number_format($item->price, 2) ?></td>
                                <td>
                                    <?php if($item->quantity <= $item->min_stock_level): ?>
                                        <span class="badge bg-danger rounded-pill px-3 py-2 fs-6 shadow-sm"><?= $item->quantity ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2 fs-6 shadow-sm"><?= $item->quantity ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <a href="<?= URLROOT ?>/items/edit/<?= $item->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                                        <form action="<?= URLROOT ?>/items/delete/<?= $item->id ?>" method="POST" class="d-inline mb-0" onsubmit="return confirm('Delete this item?');">
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-4 text-muted">No items found matching criteria.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
