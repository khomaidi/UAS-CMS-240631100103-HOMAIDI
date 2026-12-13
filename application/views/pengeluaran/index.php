<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Daftar Pengeluaran</h3>
    <a href="<?= base_url('pengeluaran/tambah'); ?>" class="btn btn-primary">+ Tambah Data</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($pengeluaran)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($pengeluaran as $p): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d-m-Y', strtotime($p->tanggal)); ?></td>
                        <td><?= html_escape($p->kategori); ?></td>
                        <td><?= html_escape($p->keterangan); ?></td>
                        <td class="text-end">Rp <?= number_format($p->nominal, 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('pengeluaran/ubah/' . $p->id); ?>" class="btn btn-sm btn-warning">Ubah</a>
                            <a href="<?= base_url('pengeluaran/hapus/' . $p->id); ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Total Pengeluaran</td>
                        <td class="text-end">Rp <?= number_format($total, 0, ',', '.'); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>