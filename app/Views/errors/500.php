<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>500 - Hotelku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/hotelku-responsive.css') : '' ?>">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="text-center p-4"><h1 class="display-4 fw-bold">500</h1>
<p class="lead mb-1">Terjadi kesalahan pada server</p><p class="text-muted"><?= htmlspecialchars((string) ($pesan ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
<a class="btn btn-primary" href="<?= \App\Core\Url::to('') ?>">Kembali ke beranda</a></div></body></html>
