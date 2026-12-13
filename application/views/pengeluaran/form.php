<?php
$is_edit = isset($row);
$action  = $is_edit ? 'pengeluaran/ubah/' . $row->id : 'pengeluaran/tambah';
$kategori_list = ['Makanan', 'Transportasi', 'Pendidikan', 'Hiburan', 'Kos/Tempat Tinggal', 'Lainnya'];
$kategori_now  = set_value('kategori', $is_edit ? $row->kategori : '');
?>

<h3 class="mb-3"><?= $title; ?></h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?= base_url($action); ?>" method="post">

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="<?= set_value('tanggal', $is_edit ? $row->tanggal : date('Y-m-d')); ?>">
                <div class="text-danger small"><?= form_error('tanggal'); ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategori_list as $k): ?>
                        <option value="<?= $k; ?>" <?= ($kategori_now == $k) ? 'selected' : ''; ?>><?= $k; ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="text-danger small"><?= form_error('kategori'); ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control"
                       value="<?= set_value('keterangan', $is_edit ? $row->keterangan : ''); ?>">
                <div class="text-danger small"><?= form_error('keterangan'); ?></div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control"
                       value="<?= set_value('nominal', $is_edit ? $row->nominal : ''); ?>">
                <div class="text-danger small"><?= form_error('nominal'); ?></div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('pengeluaran'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>