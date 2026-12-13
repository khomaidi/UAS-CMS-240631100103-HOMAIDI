<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title; ?> | Catatan Pengeluaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,300..700;1,6..72,300..600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --hijau: #123B2C; --hijau2: #1F5A43; --tint: #E6EEE9; }
        body { font-family: 'Newsreader', 'Times New Roman', Times, serif; background: #fff; color: var(--hijau); font-size: 1.1rem; }
        a { color: var(--hijau); }
        h1, h2, h3, h4, h5 { font-weight: 400; letter-spacing: -.01em; }
        .kicker { font-size: .8rem; letter-spacing: .22em; text-transform: uppercase; }

        /* progress scroll di atas halaman */
        .progress-scroll { position: fixed; top: 0; left: 0; height: 4px; width: 100%; background: var(--hijau2); transform-origin: left; transform: scaleX(0); z-index: 2000; }
        @supports (animation-timeline: scroll()) {
            .progress-scroll { animation: tumbuh linear both; animation-timeline: scroll(root); }
            @keyframes tumbuh { to { transform: scaleX(1); } }
        }

        /* masthead */
        .masthead { border-bottom: 4px double var(--hijau); background: #fff; }
        .masthead .brand { font-size: clamp(1.6rem, 3vw, 2.2rem); font-style: italic; text-decoration: none; }
        .masthead .nav-link { color: var(--hijau); text-transform: uppercase; letter-spacing: .2em; font-size: .8rem; padding: .5rem 1rem; border-bottom: 2px solid transparent; }
        .masthead .nav-link:hover { border-bottom-color: var(--hijau); }
        .masthead .nav-link.active { border-bottom-color: var(--hijau); font-weight: 600; }
        .navbar-toggler { border-radius: 0; border-color: var(--hijau); }

        /* animasi muncul saat scroll */
        .rv { opacity: 0; transform: translateY(40px); transition: opacity .8s ease, transform .8s ease; }
        .rv.in { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: reduce) { .rv { opacity: 1; transform: none; transition: none; } }

        /* tema hijau untuk komponen Bootstrap */
        .btn { border-radius: 0; text-transform: uppercase; letter-spacing: .15em; font-size: .8rem; }
        .btn-primary { background: var(--hijau); border-color: var(--hijau); }
        .btn-primary:hover { background: var(--hijau2); border-color: var(--hijau2); }
        .btn-secondary { background: #fff; color: var(--hijau); border-color: var(--hijau); }
        .btn-secondary:hover { background: var(--tint); color: var(--hijau); border-color: var(--hijau); }
        .btn-warning { background: #fff; color: var(--hijau); border: 1px solid var(--hijau); }
        .btn-warning:hover { background: var(--hijau); color: #fff; }
        .btn-danger { background: #fff; color: #8a1c1c; border: 1px solid #8a1c1c; }
        .btn-danger:hover { background: #8a1c1c; color: #fff; }
        .card { border: 1px solid var(--hijau) !important; border-radius: 0; box-shadow: none !important; }
        .table-primary { --bs-table-bg: var(--hijau); --bs-table-color: #fff; --bs-table-border-color: var(--hijau2); }
        .table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-bg-type: var(--tint); }
        .form-control, .form-select { border-radius: 0; border-color: var(--hijau); }
        .form-control:focus, .form-select:focus { border-color: var(--hijau2); box-shadow: 0 0 0 .2rem rgba(31, 90, 67, .2); }
        .alert-success { background: var(--tint); color: var(--hijau); border: 1px solid var(--hijau); border-radius: 0; }
    </style>
</head>
<body>
<div class="progress-scroll"></div>

<?php $seg = $this->uri->segment(1); ?>
<header class="masthead">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="brand" href="<?= base_url(); ?>">Catatan Pengeluaran</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?= ($seg == '' || $seg == 'home') ? 'active' : ''; ?>" href="<?= base_url(); ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($seg == 'pengeluaran') ? 'active' : ''; ?>" href="<?= base_url('pengeluaran'); ?>">Data Pengeluaran</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container py-5">
<?php if ($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $this->session->flashdata('pesan'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>