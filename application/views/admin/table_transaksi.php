<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 font-weight-bold" style="color:#ff6600;">Data Transaksi</h1>

    <?php if ($this->session->flashdata('msg')) : ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm rounded" role="alert">
        <strong>Success!</strong> <?= $this->session->flashdata('msg') ?>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
    <?php endif ?>

    <div class="card shadow-sm border-0 rounded-lg">
        <div class="card-header text-white d-flex justify-content-between align-items-center rounded-top"
            style="background: linear-gradient(135deg, #ff9933, #ff6600);">
            <h6 class="mb-0 font-weight-bold">List Transaksi</h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="dataTable">

                    <thead style="background:#fff3e6;" class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama User</th>
                            <th>Merk Laptop</th>
                            <th>Jenis Laptop</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $n = 1; foreach ($transaksi as $key) : ?>
                        <tr style="transition:0.2s;">
                            <td class="text-center align-middle"><?= $n++ ?></td>
                            <td class="align-middle"><?= htmlspecialchars($key->nama_user) ?></td>
                            <td class="align-middle text-center"><?= htmlspecialchars($key->nama_merk) ?></td>
                            <td class="align-middle"><?= htmlspecialchars($key->jenis_laptop) ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($key->jumlah) ?></td>

                            <!-- STATUS -->
                            <td class="text-center align-middle">
                                <?php if ($key->status == 'Y') : ?>
                                <span
                                    style="background:#e6fff2;color:#00a65a;padding:6px 12px;border-radius:20px;font-weight:600;">
                                    Dibayar
                                </span>
                                <?php else : ?>
                                <span
                                    style="background:#ffecec;color:#ff4d4f;padding:6px 12px;border-radius:20px;font-weight:600;">
                                    Belum
                                </span>
                                <?php endif ?>
                            </td>

                            <!-- AKSI -->
                            <td class="text-center align-middle">
                                <?php if ($key->status == 'N') : ?>
                                <a class="btn btn-sm text-white rounded-pill"
                                    style="background: linear-gradient(135deg, #28a745, #20c997); border:none;"
                                    href="<?= site_url('transaksi/status_transaksi/' . $key->id_transaksi) ?>"
                                    onclick="return confirm('Tandai sebagai sudah dibayar?')">
                                    <i class="fas fa-check"></i> Bayar
                                </a>
                                <?php else : ?>
                                <a class="btn btn-sm text-white rounded-pill"
                                    style="background: linear-gradient(135deg, #ffc107, #ff9800); border:none;"
                                    href="<?= site_url('transaksi/status_transaksi/' . $key->id_transaksi) ?>"
                                    onclick="return confirm('Ubah ke belum dibayar?')">
                                    <i class="fas fa-undo"></i> Batal
                                </a>
                                <?php endif ?>
                            </td>
                        </tr>
                        <?php endforeach ?>

                        <?php if (empty($transaksi)) : ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada data transaksi.
                            </td>
                        </tr>
                        <?php endif ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
