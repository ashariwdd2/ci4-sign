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
                        <h2 class="mb-0">Input Signature</h2>
                        <a href="<?= base_url('report/create') ?>" class="btn btn-primary">
                            Add New Product
                        </a>
                    </div>

                    <form method="post" action="/report/store">
    <div class="mb-3">
        <label>Judul</label>
        <input name="report_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Isi</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Tanda Tangan</label><br>
        <canvas id="signature-pad" width="400" height="150"
                style="border:1px solid #000"></canvas>

        <input type="hidden" name="signature_data" id="signature">

        <br>
        <button type="button" id="clear" class="btn btn-warning btn-sm mt-2">
            Clear
        </button>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

                    </div>

                </div>
            </div>
        </div>
    </section>
</div>



<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
const canvas = document.getElementById('signature-pad');
const signaturePad = new SignaturePad(canvas);

document.querySelector('form').addEventListener('submit', function () {
    // always set the signature input (empty string if none)
    if (!signaturePad.isEmpty()) {
        document.getElementById('signature').value = signaturePad.toDataURL('image/png');
    } else {
        document.getElementById('signature').value = '';
    }
});

// Improve UX: warn user if they try to submit without signature (optional)
document.getElementById('clear').addEventListener('click', function () {
    document.getElementById('signature').value = '';
});

document.getElementById('clear').onclick = () => signaturePad.clear();
</script>
<?= view('layout/footer') ?>