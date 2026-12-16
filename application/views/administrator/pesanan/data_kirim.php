<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Data Pengiriman</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/pesanan'); ?>">Pesanan</a></li>
                        <li class="breadcrumb-item active">Data Pengiriman</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pesanan #<?= htmlspecialchars((string) ($pesanan['id_pesanan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                <div class="card-body">
                    <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars((string) ($pesanan['tanggal_pesanan'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars((string) ($pesanan['nama_pelanggan'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars((string) ($pesanan['alamat'] ?? '-'), ENT_QUOTES, 'UTF-8') . ', ' . htmlspecialchars((string) ($pesanan['kota'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                    <hr>

                    <?php if (!empty($pengiriman)) : ?>
                        <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars((string) ($pengiriman['tanggal_kirim'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>Ekspedisi:</strong> <?= htmlspecialchars((string) ($pengiriman['ekspedisi'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                        <p><strong>No. Resi:</strong> <?= htmlspecialchars((string) ($pengiriman['no_resi'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php else : ?>
                        <div class="alert alert-info">Belum ada data pengiriman.</div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url('admin/pesanan'); ?>" class="btn btn-secondary">Kembali</a>
                    <a href="<?= base_url('admin/pesanan/input-kirim/' . ($pesanan['id_pesanan'] ?? '')); ?>" class="btn btn-primary">Input Pengiriman</a>
                </div>
            </div>
        </div>
    </section>
</div>
