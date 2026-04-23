<?= view('layout/header') ?>

<div class="page-content pt-5 mt-5">
    <section class="stats-facts py-5 py-lg-11 py-xl-12 position-relative overflow-hidden">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">

                    <div class="mb-4 text-center">
                        <h2 class="mb-2">Edit Product</h2>
                        <p class="text-muted">Edit informasi produk</p>
                    </div>

                    <form method="post" action="<?= base_url('products/update/' . $product['id']) ?>" class="card p-4 shadow-sm">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="name" 
                                name="name" 
                                value="<?= esc($product['name'] ?? '') ?>" 
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea 
                                class="form-control" 
                                id="description" 
                                name="description" 
                                rows="4"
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
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?= view('layout/footer') ?>