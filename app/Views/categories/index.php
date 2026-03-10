<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-tags text-primary me-2"></i> Categories</h2>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="bi bi-plus-lg me-1"></i> Add Category</button>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="30%">Name</th>
                        <th width="50%">Description</th>
                        <th class="text-center" width="20%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($data['categories']) > 0): ?>
                        <?php foreach($data['categories'] as $cat) : ?>
                            <tr>
                                <td class="fw-bold text-secondary"><?= $cat->name ?></td>
                                <td class="text-muted"><?= $cat->description ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary shadow-sm edit-btn" data-bs-toggle="modal" data-bs-target="#editCategoryModal" data-id="<?= $cat->id ?>" data-name="<?= htmlspecialchars($cat->name) ?>" data-desc="<?= htmlspecialchars($cat->description) ?>"><i class="bi bi-pencil-square"></i></button>
                                    <form action="<?= URLROOT ?>/categories/delete/<?= $cat->id ?>" method="POST" class="d-inline mb-0" onsubmit="return confirm('Delete this category? Items under this category might be affected.');">
                                        <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center py-4 text-muted">No categories created yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= URLROOT ?>/categories/add" method="POST">
          <div class="modal-header bg-light">
            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i> Add New Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Category Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Category</button>
          </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= URLROOT ?>/categories/edit" method="POST">
          <input type="hidden" name="id" id="edit_cat_id">
          <div class="modal-header bg-light">
            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Category Name *</label>
                <input type="text" name="name" id="edit_cat_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" id="edit_cat_desc" class="form-control" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Update Category</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.edit-btn');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_cat_id').value = this.dataset.id;
            document.getElementById('edit_cat_name').value = this.dataset.name;
            document.getElementById('edit_cat_desc').value = this.dataset.desc;
        });
    });
});
</script>

<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
