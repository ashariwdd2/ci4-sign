<?= view('layout/header') ?>

<div class="page-content pt-5 mt-5">
    <section class="stats-facts py-5 py-lg-11 py-xl-12 position-relative overflow-hidden">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">

                    <div class="mb-4 text-center">
                        <h2 class="mb-2">Details Product</h2>
                        <p class="text-muted">Tambahkan produk baru ke dalam sistem</p>
                    </div>

                    <div class="card p-4 shadow-sm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="name" 
                                name="name" 
                                value="<?= esc($product['name'] ?? '') ?>" 
                                readonly
                            >
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea 
                                class="form-control" 
                                id="description" 
                                name="description" 
                                rows="4"
                                readonly
                            ><?= esc($product['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label">Price</label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="price" 
                                name="price" 
                                step="0.01"
                                value="<?= esc($product['price'] ?? '') ?>"
                                readonly
                            >
                        </div>

                        <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary">
                            Back to Products
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<?= view('layout/footer') ?>