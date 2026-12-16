<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Input Pengiriman</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan'); ?>">Pesanan</a></li>
                        <li class="breadcrumb-item active">Input Pengiriman</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Form Pengiriman Pesanan #<?= htmlspecialchars((string) ($pesanan['id_pesanan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>

                <form method="post" action="">
                    <div class="card-body">
                        <?= $this->session->flashdata('message'); ?>

                        <?php if (validation_errors()) : ?>
                            <div class="alert alert-danger">
                                <?= validation_errors(); ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="tanggal_kirim">Tanggal Kirim</label>
                            <input
                                type="date"
                                class="form-control"
                                name="tanggal_kirim"
                                id="tanggal_kirim"
                                value="<?= htmlspecialchars((string) ($pengiriman['tanggal_kirim'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8'); ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="ekspedisi">Ekspedisi</label>
                            <input
                                type="text"
                                class="form-control"
                                name="ekspedisi"
                                id="ekspedisi"
                                placeholder="Contoh: JNE, J&T, SiCepat"
                                value="<?= htmlspecialchars((string) ($pengiriman['ekspedisi'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="no_resi">No. Resi</label>
                            <input
                                type="text"
                                class="form-control"
                                name="no_resi"
                                id="no_resi"
                                value="<?= htmlspecialchars((string) ($pengiriman['no_resi'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                                maxlength="100"
                                required
                            >
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="<?= base_url('admin/pesanan'); ?>" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
