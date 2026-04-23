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
                        <h2 class="mb-0">Show Users</h2>
                        <a href="<?= base_url('users/create') ?>" class="btn btn-primary">
                            Add New User
                        </a>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <form class="d-flex me-3" method="get" action="<?= site_url('/users') ?>">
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
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)) : ?>
                                    <?php foreach ($users as $user) : ?>
                                        <tr>
                                            <td><?= esc($user['id']) ?></td>
                                            <td><?= esc($user['username']) ?></td>
                                            <td><?= esc($user['email']) ?></td>
                                
                                            <td class="text-nowrap">
                                                <a href="<?= base_url('users/view/' . $user['id']) ?>"
                                                class="btn btn-xs btn-outline-info me-1">
                                                    View
                                                </a>

                                                <a href="<?= base_url('users/edit/' . $user['id']) ?>"
                                                class="btn btn-xs btn-outline-warning me-1">
                                                    Edit
                                                </a>

                                                <form action="<?= base_url('users/delete/' . $user['id']) ?>"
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