<!-- HERO -->
<section class="row g-5 align-items-end pb-5 mb-5" style="border-bottom:1px solid #123B2C;">
    <div class="col-lg-7 rv">
        <p class="kicker mb-3">Catatan Harian · Uang Saku</p>
        <h1 style="font-size:clamp(3rem,7vw,5.5rem);line-height:1;">Tahu Kemana<br><em>Uangmu Pergi?.</em></h1>
    </div>
    <div class="col-lg-5 rv" style="border-left:1px solid #123B2C;padding-left:2rem;">
        <p class="mb-4">
            <span style="float:left;font-size:4.5rem;line-height:.8;padding:.4rem .6rem 0 0;">C</span>atat pengeluaran harianmu, kenali kebiasaan belanjamu,
            dan jaga uang saku tetap cukup sampai akhir bulan.
        </p>
        <a href="<?= base_url('pengeluaran/tambah'); ?>" class="btn btn-primary btn-lg me-2">Catat baru</a>
        <a href="<?= base_url('pengeluaran'); ?>" class="btn btn-secondary btn-lg">Lihat data</a>
    </div>
</section>

<!-- STATISTIK -->
<section class="row text-center mb-5 pb-5" style="border-bottom:4px double #123B2C;">
    <div class="col-md-4 py-3 rv">
        <p class="kicker mb-2">Total Pengeluaran</p>
        <div style="font-size:clamp(2rem,4vw,3rem);font-style:italic;">Rp <?= number_format($total, 0, ',', '.'); ?></div>
    </div>
    <div class="col-md-4 py-3 rv" style="border-left:1px solid #123B2C;border-right:1px solid #123B2C;">
        <p class="kicker mb-2">Jumlah Transaksi</p>
        <div style="font-size:clamp(2rem,4vw,3rem);font-style:italic;"><?= $jumlah; ?> catatan</div>
    </div>
    <div class="col-md-4 py-3 rv">
        <p class="kicker mb-2">Rata-rata per Transaksi</p>
        <div style="font-size:clamp(2rem,4vw,3rem);font-style:italic;">
            Rp <?= number_format($jumlah > 0 ? $total / $jumlah : 0, 0, ',', '.'); ?>
        </div>
    </div>
</section>

<div class="row g-5 mb-5">
    <!-- PER KATEGORI -->
    <div class="col-lg-5 rv">
        <h2 class="mb-1"><em>Per kategori</em></h2>
        <p class="kicker mb-4">Ke mana uangmu pergi</p>
        <?php if (empty($kategori)): ?>
            <p>Belum ada data.</p>
        <?php else: foreach ($kategori as $k):
            $persen = $total > 0 ? round($k->total / $total * 100) : 0; ?>
            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <span><?= html_escape($k->kategori); ?></span>
                    <span>Rp <?= number_format($k->total, 0, ',', '.'); ?> · <?= $persen; ?>%</span>
                </div>
                <div style="height:3px;background:#E6EEE9;margin-top:6px;">
                    <div style="height:3px;background:#123B2C;width:<?= $persen; ?>%;"></div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

    <!-- TRANSAKSI TERBARU -->
    <div class="col-lg-7 rv">
        <div class="d-flex justify-content-between align-items-baseline">
            <h2 class="mb-1"><em>Terbaru</em></h2>
            <a href="<?= base_url('pengeluaran'); ?>" class="kicker">Lihat semua →</a>
        </div>
        <p class="kicker mb-3">Lima catatan terakhir</p>
        <?php if (empty($terbaru)): ?>
            <p>Belum ada data.</p>
        <?php else: foreach ($terbaru as $p): ?>
            <div class="d-flex justify-content-between align-items-baseline py-3" style="border-top:1px solid #123B2C;">
                <div>
                    <div style="font-size:1.25rem;"><?= html_escape($p->keterangan); ?></div>
                    <div class="kicker"><?= date('d-m-Y', strtotime($p->tanggal)); ?> · <?= html_escape($p->kategori); ?></div>
                </div>
                <div style="font-size:1.25rem;font-style:italic;">Rp <?= number_format($p->nominal, 0, ',', '.'); ?></div>
            </div>
        <?php endforeach; endif; ?>
        <div style="border-top:1px solid #123B2C;"></div>
    </div>
</div>