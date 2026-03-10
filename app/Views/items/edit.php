<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h4 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i> Edit Item: <?= $data['item']->name ?></h4>
            </div>
            <div class="card-body p-4 bg-light">
                <form action="<?= URLROOT ?>/items/edit/<?= $data['item']->id ?>" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SKU Code *</label>
                            <input type="text" name="sku" class="form-control" required value="<?= $data['item']->sku ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Barcode (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" name="barcode" class="form-control" value="<?= $data['item']->barcode ?>">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Item Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= $data['item']->name ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach($data['categories'] as $cat) : ?>
                                    <option value="<?= $cat->id ?>" <?= $data['item']->category_id == $cat->id ? 'selected' : '' ?>><?= $cat->name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Supplier</label>
                            <input type="text" name="supplier" class="form-control" value="<?= $data['item']->supplier ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Unit Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" name="price" class="form-control" required value="<?= $data['item']->price ?>">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Quantity *</label>
                            <input type="number" name="quantity" class="form-control" required value="<?= $data['item']->quantity ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Min Stock Level *</label>
                            <input type="number" name="min_stock_level" class="form-control" required value="<?= $data['item']->min_stock_level ?>">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top text-end">
                        <a href="<?= URLROOT ?>/items" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="bi bi-save me-1"></i> Update Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
