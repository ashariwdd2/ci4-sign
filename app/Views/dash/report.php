<?= view('layout/header') ?>
<style>
    .btn-xs {
    padding: 0.15rem 0.4rem;
    font-size: 0.75rem;
}
</style>

<div class="page-content pt-5 mt-5">
    <section class="stats-facts py-5 py-lg-11 py-xl-12 position-relative overflow-hidden">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-xxl-8">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="mb-0">Show Products</h2>
                        <a href="<?= base_url('report/create') ?>" class="btn btn-danger btn-sm float-end">
                            Add New Product
                        </a>
                        <a href="<?= base_url('report/pdf') ?>" class="btn btn-danger btn-sm float-end">
                            Cetak PDF
                        </a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <form class="d-flex me-3" method="get" action="<?= site_url('/products') ?>">
                            <div class="input-group">
                                <input type="search" name="q" class="form-control" placeholder="Search products..." value="<?= esc($q ?? '') ?>">
                                <?php if (!empty($q)): ?>
                                <a href="<?= site_url('/products') ?>" class="btn btn-outline-secondary">Clear</a>
                                <?php else: ?>
                                <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-3">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Report</th>
                                    <th>Description</th>
                                    <th>Signature</th>
                                    <th>User ID</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($report)) : ?>
                                    <?php foreach ($report as $item) : ?>
                                        <tr>
                                            <td><?= esc($item['id']) ?></td>
                                            <td><?= esc($item['report_name']) ?></td>
                                            <td><?= esc($item['description']) ?></td>
                                            <td class="text-center">
                                                <?php if (!empty($item['signature_data'])): ?>
                                                    <img 
                                                        src="<?= $item['signature_data'] ?>" 
                                                        alt="Signature"
                                                        height="60"
                                                        class="border rounded"
                                                    >
                                                <?php else: ?>
                                                    <span class="text-muted">No signature</span>
                                                <?php endif ?>
                                            </td>
                                            <td><?= esc($item['user_id']) ?></td>
                                            <td class="text-nowrap">
                                                <a href="<?= base_url('products/view/' . $item['id']) ?>"
                                                class="btn btn-xs btn-outline-info me-1">
                                                    View
                                                </a>

                                                <a href="<?= base_url('products/edit/' . $item['id']) ?>"
                                                class="btn btn-xs btn-outline-warning me-1">
                                                    Edit
                                                </a>

                                                <form action="<?= base_url('products/delete/' . $item['id']) ?>"
                                                    method="post"
                                                    class="d-inline">
                                                    <?= csrf_field() ?>
                                                    <button type="submit"
                                                            class="btn btn-xs btn-outline-danger"
                                                            onclick="return confirm('Are you sure?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            Data produk belum tersedia
                                        </td>
                                    </tr>
                                <?php endif ?>
                            </tbody>
                        </table>

                        <?php if (isset($pager)) : ?>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    Showing
                                    <?= (($pager->getCurrentPage() - 1) * $pager->getPerPage()) + 1 ?>
                                    to
                                    <?= min($pager->getCurrentPage() * $pager->getPerPage(), $pager->getTotal()) ?>
                                    of
                                    <?= $pager->getTotal() ?>
                                    items
                                </small>

                                <?= $pager->links('default', 'bootstrap_full') ?>
                            </div>
                        <?php endif ?>

                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?= view('layout/footer') ?>