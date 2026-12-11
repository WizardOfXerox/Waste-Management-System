<?php
require_once 'config.php';

$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $code = trim($_POST['bin_code'] ?? '');
        $loc  = trim($_POST['location'] ?? '');
        if ($code !== '') {
            $stmt = $pdo->prepare('INSERT INTO waste_bins (bin_code, location, is_active) VALUES (:c, :l, 1)');
            $stmt->execute(['c' => $code, 'l' => $loc ?: null]);
            $flash = ['success', "Added bin {$code}."];
        }
    } elseif ($action === 'update') {
        $id     = (int)($_POST['bin_id'] ?? 0);
        $loc    = trim($_POST['location'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;
        $stmt = $pdo->prepare('UPDATE waste_bins SET location = :l, is_active = :a WHERE bin_id = :id');
        $stmt->execute(['l' => $loc ?: null, 'a' => $active, 'id' => $id]);
        $flash = ['success', 'Updated bin configuration.'];
    }
}

$bins = $pdo->query('SELECT * FROM waste_bins ORDER BY bin_id ASC')->fetchAll();

ob_start();
?>
<?php if ($flash): ?>
  <div class="alert alert-<?= e($flash[0]) ?> alert-dismissible fade show">
    <?= e($flash[1]) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-12 col-lg-4">
    <div class="card card-clean p-4">
      <h5 class="fw-bold mb-3"><i class="bi bi-trash-fill me-2"></i> Register New Waste Bin</h5>
      <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="mb-3">
          <label class="form-label">Bin Code (must match ESP32) <span class="text-danger">*</span></label>
          <input type="text" name="bin_code" class="form-control" placeholder="e.g. BIN_01" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Location / Station</label>
          <input type="text" name="location" class="form-control" placeholder="e.g. Main Hallway - Dry Waste">
        </div>
        <button type="submit" class="btn btn-success w-100"><i class="bi bi-plus-lg"></i> Add Waste Bin</button>
      </form>
    </div>
  </div>

  <div class="col-12 col-lg-8">
    <div class="card card-clean p-4">
      <h5 class="fw-bold mb-3"><i class="bi bi-check-circle-fill me-2"></i>Registered Waste Bins</h5>
      <div class="table-responsive">
        <table class="table lms-table align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Bin Code</th>
              <th>Location</th>
              <th>Status</th>
              <th>Installed</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bins as $b): ?>
              <tr>
                <form method="post">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="bin_id" value="<?= (int)$b['bin_id'] ?>">
                  <td><?= (int)$b['bin_id'] ?></td>
                  <td class="h6"><?= e($b['bin_code']) ?></td>
                  <td><input type="text" name="location" class="form-control form-control-sm" value="<?= e($b['location']) ?>"></td>
                  <td>
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" name="is_active" <?= (int)$b['is_active'] === 1 ? 'checked' : '' ?>>
                      <label class="form-check-label small"><?= (int)$b['is_active'] === 1 ? 'Active' : 'Inactive' ?></label>
                    </div>
                  </td>
                  <td class="small text-muted"><?= e($b['installed_at']) ?></td>
                  <td><button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-2"></i>Save</button></td>
                </form>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
$pageTitle = 'Bin Management';
$activePage = 'bins';
require 'layout.php';