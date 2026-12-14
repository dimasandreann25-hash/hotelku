<?php $this->layout('customer', 'Cari Kamar', url('customer/cari_kamar') . '', $hk_ctx); ?>
<?php  hk_flash_show(); ?>

<section class="hk-hero is-small">
    <img class="hk-hero-img" src="<?= e(hk_img('pool', 1800)) ?>" alt="Kolam renang resort" fetchpriority="high" onerror="this.style.display='none'">
    <div class="hk-hero-shade"></div>
    <div class="hk-container hk-hero-inner">
        <span class="hk-eyebrow"><i class="bi bi-stars"></i> Pilihan kamar Hotelku</span>
        <h1>Temukan kamar yang <em>paling pas</em>.</h1>
        <p>Atur tanggal dan jumlah tamu, kami tampilkan kamar yang benar-benar tersedia.</p>
    </div>
</section>

<div class="hk-container">
    <form class="hk-search hk-float" id="form-cari" method="get" action="<?= url('customer/cari_kamar') ?>" aria-label="Form pencarian kamar">
        <div class="hk-field"><label for="checkin"><i class="bi bi-calendar-event"></i> Check-in</label>
            <input type="date" class="form-control" id="checkin" name="checkin" min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkin) ?>" required></div>
        <div class="hk-field"><label for="checkout"><i class="bi bi-calendar-check"></i> Check-out</label>
            <input type="date" class="form-control" id="checkout" name="checkout" min="<?= e($checkin) ?>" value="<?= e($checkout) ?>" required></div>
        <div class="hk-field"><label for="tamu"><i class="bi bi-people"></i> Tamu</label>
            <select class="form-select" id="tamu" name="tamu"><?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>" <?= $tamu === $i ? 'selected' : '' ?>><?= $i ?> orang</option><?php endfor; ?></select></div>
        <div class="hk-field"><label for="tipe"><i class="bi bi-door-open"></i> Tipe kamar</label>
            <select class="form-select" id="tipe" name="tipe"><option value="">Semua tipe</option><?php foreach ($daftar_tipe as $t): ?><option value="<?= (int) $t['id_tipe_kamar'] ?>" <?= (string) $tipe_filter === (string) $t['id_tipe_kamar'] ? 'selected' : '' ?>><?= e($t['nama_tipe']) ?></option><?php endforeach; ?></select></div>
        <button type="submit" name="cari" value="1" class="hk-btn hk-btn-ocean"><i class="bi bi-search"></i> Cari kamar</button>
        <div class="hk-nights"><i class="bi bi-moon-stars"></i> <span>Lama menginap: <b id="nights"><?= (int) $jumlah_malam ?></b> malam</span></div>
    </form>

    <section class="hk-section hk-pad-b" aria-live="polite">
        <?php if ($dicari && $error !== ''): ?>
            <div class="hk-alert is-bad" role="alert"><i class="bi bi-exclamation-circle-fill"></i><div><strong>Pencarian belum bisa dilakukan</strong><?= e($error) ?></div></div>

        <?php elseif ($dicari && count($hasil_kamar) > 0): ?>
            <div class="hk-sec-head">
                <div><span class="hk-kicker">Hasil pencarian</span><h2>Kamar yang tersedia</h2><p><?= e(hk_tgl($checkin)) ?> → <?= e(hk_tgl($checkout)) ?> · <?= (int) $jumlah_malam ?> malam · <?= (int) $tamu ?> tamu</p></div>
                <div class="hk-toolbar mb-0">
                    <span class="hk-pill"><i class="bi bi-check-circle-fill"></i> <?= count($hasil_kamar) ?> tipe tersedia</span>
                    <select class="form-select hk-sort" id="urut" aria-label="Urutkan hasil"><option value="asc">Harga terendah</option><option value="desc">Harga tertinggi</option><option value="cap">Kapasitas terbesar</option></select>
                </div>
            </div>
            <div class="hk-rooms" id="hasil">
                <?php foreach ($hasil_kamar as $kamar):
                    $id_tipe = (int) $kamar['id_tipe_kamar'];
                    $nama_tipe = (string) $kamar['nama_tipe'];
                    $sudah = in_array($id_tipe, $favorit_ids, true);
                    $total = (float) $kamar['harga_permalam'] * $jumlah_malam;
                ?>
                <article class="hk-room" data-harga="<?= (float) $kamar['harga_permalam'] ?>" data-kap="<?= (int) $kamar['kapasitas'] ?>">
                    <div class="hk-room-photo">
                        <img src="<?= e(hk_room_photo($nama_tipe)) ?>" alt="<?= e($nama_tipe) ?>" loading="lazy" onerror="this.style.display='none'">
                        <button type="button" class="hk-heart <?= $sudah ? 'is-on' : '' ?>" data-fav="<?= $id_tipe ?>" data-token="<?= e($token_fav) ?>" aria-pressed="<?= $sudah ? 'true' : 'false' ?>" title="<?= $sudah ? 'Hapus dari favorit' : 'Simpan ke favorit' ?>"><i class="bi bi-heart<?= $sudah ? '-fill' : '' ?>"></i></button>
                        <span class="hk-tag is-ok"><i class="bi bi-check-circle-fill"></i> <?= (int) $kamar['jumlah_kamar_tersedia'] ?> kamar tersedia</span>
                    </div>
                    <div class="hk-room-body">
                        <div class="hk-room-title"><h3><?= e($nama_tipe) ?></h3><span class="hk-cap"><i class="bi bi-people"></i> <?= (int) $kamar['kapasitas'] ?> tamu</span></div>
                        <p><?= e($kamar['deskripsi'] ?: 'Kamar nyaman dengan fasilitas pilihan untuk pengalaman menginap yang menyenangkan.') ?></p>
                        <div class="hk-chips"><?php foreach (hk_room_chips($nama_tipe, $kamar['kapasitas']) as $c): ?><span><i class="bi bi-<?= e($c[0]) ?>"></i> <?= e($c[1]) ?></span><?php endforeach; ?></div>
                        <div class="hk-room-foot">
                            <div class="hk-price"><?= e(rupiah($kamar['harga_permalam'])) ?><small>per malam · total <?= (int) $jumlah_malam ?> malam <?= e(rupiah($total)) ?></small></div>
                            <a class="hk-btn hk-btn-gold hk-btn-sm" href="<?= url('customer/detail_reservasi') ?>?tipe=<?= $id_tipe ?>&amp;checkin=<?= e(urlencode($checkin)) ?>&amp;checkout=<?= e(urlencode($checkout)) ?>&amp;tamu=<?= (int) $tamu ?>">Pesan kamar <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

        <?php elseif ($dicari): ?>
            <div class="hk-empty"><i class="bi bi-calendar2-x"></i><h3>Belum ada kamar yang tersedia</h3><p>Coba ubah tanggal menginap, jumlah tamu, atau tipe kamar pilihanmu.</p><a href="<?= url('customer/cari_kamar') ?>" class="hk-btn hk-btn-line"><i class="bi bi-arrow-clockwise"></i> Atur ulang pencarian</a></div>

        <?php else: ?>
            <div class="hk-sec-head"><div><span class="hk-kicker">Koleksi kami</span><h2>Semua tipe kamar</h2><p>Lihat pilihan kamar, lalu cek ketersediaan sesuai tanggal perjalananmu.</p></div></div>
            <?php if (empty($katalog)): ?>
                <div class="hk-empty"><i class="bi bi-door-closed"></i><h3>Data kamar belum tersedia</h3><p>Silakan kembali beberapa saat lagi.</p></div>
            <?php else: ?>
            <div class="hk-rooms">
                <?php foreach ($katalog as $k):
                    $id_tipe = (int) $k['id_tipe_kamar'];
                    $sudah = in_array($id_tipe, $favorit_ids, true);
                ?>
                <article class="hk-room">
                    <div class="hk-room-photo">
                        <img src="<?= e(hk_room_photo($k['nama_tipe'])) ?>" alt="<?= e($k['nama_tipe']) ?>" loading="lazy" onerror="this.style.display='none'">
                        <button type="button" class="hk-heart <?= $sudah ? 'is-on' : '' ?>" data-fav="<?= $id_tipe ?>" data-token="<?= e($token_fav) ?>" aria-pressed="<?= $sudah ? 'true' : 'false' ?>" title="<?= $sudah ? 'Hapus dari favorit' : 'Simpan ke favorit' ?>"><i class="bi bi-heart<?= $sudah ? '-fill' : '' ?>"></i></button>
                        <span class="hk-tag"><i class="bi bi-people"></i> Hingga <?= (int) $k['kapasitas'] ?> tamu</span>
                    </div>
                    <div class="hk-room-body">
                        <div class="hk-room-title"><h3><?= e($k['nama_tipe']) ?></h3></div>
                        <p><?= e($k['deskripsi'] ?: 'Kamar nyaman dengan fasilitas pilihan untuk pengalaman menginap yang menyenangkan.') ?></p>
                        <div class="hk-chips"><?php foreach (hk_room_chips($k['nama_tipe'], $k['kapasitas']) as $c): ?><span><i class="bi bi-<?= e($c[0]) ?>"></i> <?= e($c[1]) ?></span><?php endforeach; ?></div>
                        <div class="hk-room-foot">
                            <div class="hk-price"><?= e(rupiah($k['harga_permalam'])) ?><small>per malam</small></div>
                            <a class="hk-btn hk-btn-ocean hk-btn-sm" href="<?= url('customer/cari_kamar') ?>?cari=1&amp;checkin=<?= e(urlencode($checkin)) ?>&amp;checkout=<?= e(urlencode($checkout)) ?>&amp;tamu=<?= (int) $tamu ?>&amp;tipe=<?= $id_tipe ?>">Cek ketersediaan</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>

<script>
(function () {
    var a = document.getElementById('checkin'), b = document.getElementById('checkout'), n = document.getElementById('nights');
    function pad(x) { return String(x).padStart(2, '0'); }
    function sync() {
        if (!a || !b || !a.value) { return; }
        var d = new Date(a.value + 'T00:00:00'); d.setDate(d.getDate() + 1);
        var min = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
        b.min = min;
        if (!b.value || b.value < min) { b.value = min; }
        var diff = Math.round((new Date(b.value + 'T00:00:00') - new Date(a.value + 'T00:00:00')) / 86400000);
        if (n && diff > 0) { n.textContent = diff; }
    }
    if (a && b) { a.addEventListener('change', sync); b.addEventListener('change', sync); sync(); }

    var urut = document.getElementById('urut'), grid = document.getElementById('hasil');
    if (urut && grid) {
        urut.addEventListener('change', function () {
            var cards = Array.prototype.slice.call(grid.children);
            cards.sort(function (x, y) {
                var hx = parseFloat(x.dataset.harga), hy = parseFloat(y.dataset.harga);
                if (urut.value === 'desc') { return hy - hx; }
                if (urut.value === 'cap') { return parseInt(y.dataset.kap, 10) - parseInt(x.dataset.kap, 10); }
                return hx - hy;
            });
            cards.forEach(function (c) { grid.appendChild(c); });
        });
    }
})();
</script>

<?php $this->layoutEnd(); ?>
