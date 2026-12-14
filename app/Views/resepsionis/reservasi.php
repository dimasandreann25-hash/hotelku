<?php $this->layout('resepsionis', ['judul' => 'Daftar Reservasi', 'aktif' => 'reservasi', 'crumb' => 'Reservasi']); ?>
<section class="rs-hero">
    <div class="rs-hero-copy">
        <span class="rs-eyebrow">Front Desk • Hotelku</span>
        <h1>Daftar Reservasi</h1>
        <p>Pantau pemesanan tamu, proses check-in dengan verifikasi identitas dan serah kunci, lalu selesaikan check-out lengkap dengan invoice.</p>
        <div class="rs-hero-actions">
            <a class="rs-btn rs-btn-light" href="<?= e(rsUrlReservasi(['status' => 'Dikonfirmasi', 'tgl' => 'masuk', 'halaman' => 0])) ?>"><?= ikon('login') ?>Kedatangan hari ini</a>
            <a class="rs-btn rs-btn-light" href="<?= e(rsUrlReservasi(['status' => 'Check-in', 'tgl' => '', 'halaman' => 0])) ?>"><?= ikon('people') ?>Tamu menginap</a>
        </div>
    </div>
</section>

<section class="rs-stats" aria-label="Ringkasan reservasi">
    <article class="rs-stat rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('calendar') ?></span><span class="rs-stat-label">Hasil ditemukan</span></div><strong data-count><?= number_format($totalHasil, 0, ',', '.') ?></strong><small>Sesuai pencarian dan filter</small></article>
    <article class="rs-stat is-info rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('login') ?></span><span class="rs-stat-label">Siap check-in</span></div><strong data-count><?= number_format($ringkas['siap'], 0, ',', '.') ?></strong><small>Reservasi berstatus Dikonfirmasi</small></article>
    <article class="rs-stat is-ok rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('key') ?></span><span class="rs-stat-label">Sedang menginap</span></div><strong data-count><?= number_format($ringkas['menginap'], 0, ',', '.') ?></strong><small>Tamu yang sudah check-in</small></article>
    <article class="rs-stat is-warn rs-reveal"><div class="rs-stat-top"><span class="rs-stat-ico"><?= ikon('logout') ?></span><span class="rs-stat-label">Jadwal check-out</span></div><strong data-count><?= number_format($ringkas['keluar'], 0, ',', '.') ?></strong><small>Hari ini atau sudah lewat</small></article>
</section>

<section class="rs-panel" aria-labelledby="judulDaftar">
    <div class="rs-panel-head">
        <div>
            <h2 class="rs-panel-title" id="judulDaftar">Reservasi Tamu</h2>
            <p class="rs-panel-desc">Cari berdasarkan nomor reservasi, nama tamu, email, atau tipe kamar. Klik baris untuk melihat detail.</p>
        </div>
    </div>

    <div class="rs-tabs" role="navigation" aria-label="Filter status">
        <a class="<?= $statusFilter === '' ? 'active' : '' ?>" href="<?= e(rsUrlReservasi(['status' => '', 'halaman' => 0])) ?>">Semua <span class="count"><?= (int) $totalSemua ?></span></a>
        <?php foreach ($tabUrut as $namaTab): ?>
            <a class="<?= $statusFilter === $namaTab ? 'active' : '' ?>" href="<?= e(rsUrlReservasi(['status' => $namaTab, 'halaman' => 0])) ?>"><?= e($namaTab) ?> <span class="count"><?= (int) ($hitungStatus[$namaTab] ?? 0) ?></span></a>
        <?php endforeach; ?>
    </div>

    <form class="rs-filters" method="GET" action="<?= url('resepsionis/reservasi') ?>">
        <div class="rs-field">
            <label class="rs-label" for="q">Cari reservasi</label>
            <span class="rs-input-wrap"><?= ikon('search') ?><input class="rs-control" id="q" name="q" type="search" value="<?= e($kataKunci) ?>" placeholder="Contoh: nama tamu atau RES-12"></span>
        </div>
        <div class="rs-field sm">
            <label class="rs-label" for="tgl">Jadwal</label>
            <select class="rs-control" id="tgl" name="tgl">
                <option value="">Semua tanggal</option>
                <option value="masuk" <?= $filterTgl === 'masuk' ? 'selected' : '' ?>>Check-in hari ini</option>
                <option value="keluar" <?= $filterTgl === 'keluar' ? 'selected' : '' ?>>Check-out hari ini / lewat</option>
            </select>
        </div>
        <?php if ($statusFilter !== ''): ?><input type="hidden" name="status" value="<?= e($statusFilter) ?>"><?php endif; ?>
        <button class="rs-btn rs-btn-primary" type="submit"><?= ikon('search') ?>Terapkan</button>
        <?php if ($kataKunci !== '' || $statusFilter !== '' || $filterTgl !== ''): ?><a class="rs-btn" href="<?= url('resepsionis/reservasi') ?>">Reset</a><?php endif; ?>
    </form>

    <?= rsTampilFlash($flash) ?>
    <?php if ($pesanError !== ''): ?><div class="rs-alert err" role="alert"><?= ikon('alert') ?><span><?= e($pesanError) ?></span></div><?php endif; ?>

    <?php if ($pesanError === '' && empty($reservasi)): ?>
        <div class="rs-empty">
            <span class="medal"><?= ikon('calendar') ?></span>
            <h3><?= ($kataKunci !== '' || $statusFilter !== '' || $filterTgl !== '') ? 'Reservasi tidak ditemukan' : 'Belum ada reservasi' ?></h3>
            <p><?= ($kataKunci !== '' || $statusFilter !== '' || $filterTgl !== '') ? 'Coba ubah kata pencarian atau pilih status yang lain.' : 'Reservasi tamu akan muncul di halaman ini setelah tercatat.' ?></p>
        </div>
    <?php elseif ($pesanError === ''): ?>
        <div class="rs-table-wrap">
            <table class="rs-table">
                <thead><tr><th>Nomor</th><th>Tamu</th><th>Tipe &amp; Kamar</th><th>Tanggal Menginap</th><th>Malam</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($reservasi as $row): ?>
                    <?php
                    $idRow = (int) $row['id_reservasi'];
                    $status = trim((string) ($row['status_reservasi'] ?? ''));
                    $nomorKamarRow = $dataJs[$idRow]['kamar'] ?? '—';
                    ?>
                    <tr class="rs-row" data-id="<?= $idRow ?>">
                        <td><span class="rs-code">RES-<?= $idRow ?></span></td>
                        <td><span class="rs-guest"><strong><?= e($row['nama_pelanggan'] ?? 'Nama belum tersedia') ?></strong><small><?= e($row['email'] ?? '—') ?></small></span></td>
                        <td><span class="rs-guest"><strong><?= e($row['nama_tipe'] ?? '—') ?></strong><small>Kamar <?= e($nomorKamarRow) ?></small></span></td>
                        <td><span class="rs-date-range"><span><?= e(tgl($row['tanggal_checkin'] ?? '')) ?></span><small>sampai <?= e(tgl($row['tanggal_checkout'] ?? '')) ?></small></span></td>
                        <td><?= (int) ($row['lama_menginap'] ?? 0) ?></td>
                        <td><span class="rs-status <?= e(kelasStatusReservasi($status)) ?>"><?= e($status !== '' ? $status : 'Belum ada status') ?></span></td>
                        <td>
                            <div class="rs-actions">
                                <button type="button" class="rs-btn rs-btn-sm" data-detail="<?= $idRow ?>"><?= ikon('eye') ?>Detail</button>
                                <?php if ($status === 'Dikonfirmasi'): ?>
                                    <button type="button" class="rs-btn rs-btn-sm rs-btn-ok" data-checkin="<?= $idRow ?>"><?= ikon('login') ?>Check-in</button>
                                <?php elseif ($status === 'Check-in'): ?>
                                    <a class="rs-btn rs-btn-sm" href="<?= url('resepsionis/layanan') ?>?res=<?= $idRow ?>"><?= ikon('service') ?>Layanan</a>
                                    <button type="button" class="rs-btn rs-btn-sm rs-btn-primary" data-checkout="<?= $idRow ?>"><?= ikon('logout') ?>Check-out</button>
                                <?php elseif (strtolower($status) === 'selesai'): ?>
                                    <a class="rs-btn rs-btn-sm" href="<?= url('resepsionis/invoice') ?>?id=<?= $idRow ?>"><?= ikon('receipt') ?>Invoice</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="rs-panel-foot">
            <span>Menampilkan <?= number_format(count($reservasi), 0, ',', '.') ?> dari <?= number_format($totalHasil, 0, ',', '.') ?> reservasi</span>
            <?php if ($totalHalaman > 1): ?>
                <nav class="rs-pager" aria-label="Halaman reservasi">
                    <a class="<?= $halaman <= 1 ? 'disabled' : '' ?>" href="<?= e(rsUrlReservasi(['halaman' => max(1, $halaman - 1)])) ?>" aria-label="Halaman sebelumnya"><?= ikon('left') ?></a>
                    <?php for ($nomor = max(1, $halaman - 2); $nomor <= min($totalHalaman, $halaman + 2); $nomor++): ?>
                        <a class="<?= $nomor === $halaman ? 'current' : '' ?>" href="<?= e(rsUrlReservasi(['halaman' => $nomor])) ?>" <?= $nomor === $halaman ? 'aria-current="page"' : '' ?>><?= $nomor ?></a>
                    <?php endfor; ?>
                    <a class="<?= $halaman >= $totalHalaman ? 'disabled' : '' ?>" href="<?= e(rsUrlReservasi(['halaman' => min($totalHalaman, $halaman + 1)])) ?>" aria-label="Halaman berikutnya"><?= ikon('right') ?></a>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php
$fieldDasar = '<input type="hidden" name="token_aksi" value="' . e($tokenAksi) . '">'
    . '<input type="hidden" name="kembali_q" value="' . e($kataKunci) . '">'
    . '<input type="hidden" name="kembali_status" value="' . e($statusFilter) . '">'
    . '<input type="hidden" name="kembali_tgl" value="' . e($filterTgl) . '">'
    . '<input type="hidden" name="kembali_halaman" value="' . (int) $halaman . '">';
?>

<!-- ============ MODAL CHECK-IN ============ -->
<div class="rs-modal-ov" id="modalCheckin" role="dialog" aria-modal="true" aria-labelledby="ciJudul">
    <div class="rs-modal">
        <div class="rs-modal-head">
            <small>Memproses Check-in</small>
            <h3 id="ciJudul">Check-in <span data-f="kode"></span></h3>
            <p><span data-f="nama"></span> • Kamar <span data-f="kamar"></span></p>
            <button type="button" class="rs-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>

        <form method="POST" action="<?= url('resepsionis/reservasi') ?>" id="formCheckin" autocomplete="off">
            <?= $fieldDasar ?>
            <input type="hidden" name="aksi_reservasi" value="checkin">
            <input type="hidden" name="id_reservasi" value="" data-f-input="id">
            <ol class="rs-steps" data-steps>
                <li class="active"><span>Verifikasi Identitas</span></li>
                <li><span>Serah Kunci</span></li>
            </ol>
            <div class="rs-modal-body">
                <div class="rs-pane active" data-pane="1">
                    <h4>Memverifikasi identitas tamu</h4>
                    <p>Minta tamu menunjukkan identitas asli, lalu cocokkan dengan data pemesanan di bawah.</p>
                    <div class="rs-info-grid">
                        <div class="rs-info"><span>Nama pemesan</span><b data-f="nama"></b></div>
                        <div class="rs-info"><span>Tanggal menginap</span><b><span data-f="masuk"></span> – <span data-f="keluar"></span></b></div>
                        <div class="rs-info"><span>Tipe kamar</span><b data-f="tipe"></b></div>
                        <div class="rs-info"><span>Pembayaran</span><b data-f="statusBayar"></b></div>
                    </div>
                    <div class="rs-alert warn flat" data-f-show="bayarBelum" style="display:none"><?= ikon('alert') ?><span>Pembayaran reservasi ini belum terverifikasi. Check-in tidak dapat diselesaikan sebelum pembayaran diverifikasi (menu Verifikasi Pembayaran).</span></div>
                    <div class="rs-form-grid">
                        <div class="full">
                            <span class="rs-label">Jenis identitas</span>
                            <div class="rs-seg" style="margin-top:8px">
                                <label><input type="radio" name="jenis_identitas" value="KTP" checked><span><?= ikon('idcard') ?>KTP</span></label>
                                <label><input type="radio" name="jenis_identitas" value="SIM"><span><?= ikon('idcard') ?>SIM</span></label>
                                <label><input type="radio" name="jenis_identitas" value="Paspor"><span><?= ikon('idcard') ?>Paspor</span></label>
                                <label><input type="radio" name="jenis_identitas" value="Lainnya"><span>Lainnya</span></label>
                            </div>
                        </div>
                        <div class="full rs-field">
                            <label class="rs-label" for="ciNomor">Nomor identitas</label>
                            <input class="rs-control" id="ciNomor" name="nomor_identitas" type="text" maxlength="30" placeholder="Nomor pada identitas tamu" required>
                            <span class="rs-hint">Data identitas hanya dipakai untuk catatan check-in dan ditampilkan tersamar.</span>
                        </div>
                        <label class="rs-check full"><input type="checkbox" name="nama_sesuai" value="1" required><span><b>Nama pada identitas sesuai dengan pemesan</b><small>Foto, nama, dan masa berlaku identitas sudah diperiksa.</small></span></label>
                    </div>
                    <div class="rs-reject-link" style="margin-top:16px"><button type="button" class="rs-btn rs-btn-danger rs-btn-sm" data-buka-tolak><?= ikon('x') ?>Tolak check-in</button></div>
                </div>

                <div class="rs-pane" data-pane="2">
                    <h4>Menyerahkan kunci kamar</h4>
                    <p>Serahkan kunci kamar kepada tamu dan jelaskan fasilitas serta jam check-out.</p>
                    <div class="rs-info-grid">
                        <div class="rs-info"><span>Nomor kamar</span><b data-f="kamar"></b></div>
                        <div class="rs-info"><span>Jam check-out</span><b><?= e($pengaturan['jam_checkout']) ?> WIB</b></div>
                        <div class="rs-info"><span>Check-out</span><b data-f="keluar"></b></div>
                    </div>
                    <div class="rs-form-grid">
                        <div class="rs-field">
                            <label class="rs-label" for="ciKunci">Jumlah kunci diserahkan</label>
                            <select class="rs-control" id="ciKunci" name="jumlah_kunci">
                                <option value="1">1 kunci</option>
                                <option value="2" selected>2 kunci</option>
                                <option value="3">3 kunci</option>
                                <option value="4">4 kunci</option>
                            </select>
                        </div>
                        <div class="rs-field">
                            <label class="rs-label" for="ciCatatan">Catatan (opsional)</label>
                            <input class="rs-control" id="ciCatatan" name="catatan_checkin" type="text" maxlength="300" placeholder="Misalnya: permintaan extra bed">
                        </div>
                        <label class="rs-check full"><input type="checkbox" name="kunci_diserahkan" value="1" required><span><b>Kunci kamar sudah diserahkan kepada tamu</b><small>Tamu telah menerima kunci dan informasi kamar.</small></span></label>
                    </div>
                </div>
            </div>
            <div class="rs-modal-foot">
                <button type="button" class="rs-btn" data-tutup>Batal</button>
                <div class="grp">
                    <button type="button" class="rs-btn" data-prev style="display:none"><?= ikon('left') ?>Kembali</button>
                    <button type="button" class="rs-btn rs-btn-primary" data-next>Lanjut: Serah Kunci<?= ikon('arrow') ?></button>
                    <button type="submit" class="rs-btn rs-btn-ok" data-selesai style="display:none"><?= ikon('check') ?>Selesaikan Check-in</button>
                </div>
            </div>
        </form>

        <!-- Extend: Menolak Check-in -->
        <form method="POST" action="<?= url('resepsionis/reservasi') ?>" id="formTolak" style="display:none" data-hk-confirm data-hk-type="danger" data-hk-title="Tolak check-in?" data-hk-message="Alasan penolakan akan dicatat dan tamu diberi tahu. Status reservasi tetap Dikonfirmasi." data-hk-confirm-text="Ya, Tolak Check-in">
            <?= $fieldDasar ?>
            <input type="hidden" name="aksi_reservasi" value="tolak_checkin">
            <input type="hidden" name="id_reservasi" value="" data-f-input="id">
            <div class="rs-modal-body">
                <div class="rs-reject open" style="margin-top:0">
                    <h5>Menolak check-in</h5>
                    <p class="rs-hint" style="margin:0 0 14px">Alasan dicatat dan tamu menerima pemberitahuan. Status reservasi tetap Dikonfirmasi sehingga bisa diproses ulang setelah masalah selesai.</p>
                    <div class="rs-form-grid">
                        <div class="full rs-field">
                            <label class="rs-label" for="tolakAlasan">Alasan penolakan</label>
                            <select class="rs-control" id="tolakAlasan" name="alasan_tolak" required>
                                <option value="">Pilih alasan</option>
                                <?php foreach ($daftarAlasanTolak as $alasan): ?><option value="<?= e($alasan) ?>"><?= e($alasan) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="full rs-field">
                            <label class="rs-label" for="tolakCatatan">Catatan</label>
                            <textarea class="rs-control" id="tolakCatatan" name="catatan_tolak" maxlength="300" placeholder="Wajib diisi jika alasan Lainnya"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="rs-modal-foot">
                <button type="button" class="rs-btn" data-batal-tolak><?= ikon('left') ?>Kembali ke check-in</button>
                <button type="submit" class="rs-btn rs-btn-danger"><?= ikon('x') ?>Konfirmasi Penolakan</button>
            </div>
        </form>
    </div>
</div>

<!-- ============ MODAL CHECK-OUT ============ -->
<div class="rs-modal-ov" id="modalCheckout" role="dialog" aria-modal="true" aria-labelledby="coJudul">
    <div class="rs-modal wide">
        <div class="rs-modal-head">
            <small>Memproses Check-out</small>
            <h3 id="coJudul">Check-out <span data-f="kode"></span></h3>
            <p><span data-f="nama"></span> • Kamar <span data-f="kamar"></span></p>
            <button type="button" class="rs-modal-x" data-tutup aria-label="Tutup"><?= ikon('x') ?></button>
        </div>
        <form method="POST" action="<?= url('resepsionis/reservasi') ?>" id="formCheckout" autocomplete="off">
            <?= $fieldDasar ?>
            <input type="hidden" name="aksi_reservasi" value="checkout">
            <input type="hidden" name="id_reservasi" value="" data-f-input="id">
            <ol class="rs-steps" data-steps>
                <li class="active"><span>Periksa Biaya Tambahan</span></li>
                <li><span>Total Tagihan</span></li>
                <li><span>Penagihan &amp; Invoice</span></li>
            </ol>
            <div class="rs-modal-body">
                <div class="rs-pane active" data-pane="1">
                    <h4>Memeriksa biaya tambahan</h4>
                    <p>Periksa kamar dan fasilitas, lalu tinjau layanan tambahan yang belum ditagih.</p>
                    <label class="rs-check" style="margin-bottom:16px"><input type="checkbox" name="kamar_diperiksa" value="1" required><span><b>Kamar, minibar, dan fasilitas sudah diperiksa</b><small>Tidak ada barang tertinggal dan kondisi kamar sudah dicek.</small></span></label>
                    <div class="rs-alert warn flat" data-f-show="terlambat" style="display:none"><?= ikon('clock') ?><span>Check-out melewati jam <?= e($pengaturan['jam_checkout']) ?> WIB. Pertimbangkan biaya keterlambatan pada kolom biaya lain.</span></div>
                    <span class="rs-label">Layanan tambahan tercatat</span>
                    <div class="rs-table-wrap" style="margin:8px 0 18px;border:1px solid var(--line);border-radius:16px">
                        <table class="rs-table" style="min-width:0">
                            <thead><tr><th>Layanan</th><th>Jml</th><th class="num">Subtotal</th><th>Status</th></tr></thead>
                            <tbody data-f-layanan></tbody>
                        </table>
                    </div>
                    <div class="rs-form-grid">
                        <div class="rs-field">
                            <label class="rs-label" for="coBiayaLain">Biaya lain (denda / kerusakan)</label>
                            <input class="rs-control" id="coBiayaLain" name="biaya_lain" type="number" min="0" max="100000000" step="1000" value="0" inputmode="numeric">
                        </div>
                        <div class="rs-field">
                            <label class="rs-label" for="coKet">Keterangan biaya lain</label>
                            <input class="rs-control" id="coKet" name="ket_biaya_lain" type="text" maxlength="200" placeholder="Wajib diisi bila ada biaya lain">
                        </div>
                    </div>
                </div>

                <div class="rs-pane" data-pane="2">
                    <h4>Menghitung total tagihan</h4>
                    <p>Rincian dihitung otomatis dari invoice, layanan tambahan, dan pengaturan pajak hotel.</p>
                    <table class="rs-bill" data-f-bill></table>
                    <div class="rs-bill-total"><span>Total tagihan akhir</span><strong data-f="totalAkhir"></strong></div>
                </div>

                <div class="rs-pane" data-pane="3">
                    <h4>Penagihan dan pembaruan invoice</h4>
                    <p data-f="infoTagih"></p>
                    <div class="rs-pay-box" data-pay-box>
                        <h5>Menagih biaya tambahan</h5>
                        <p class="rs-hint" style="margin:0 0 14px">Total yang ditagihkan: <b data-f="totalTambahan"></b></p>
                        <div class="rs-form-grid">
                            <div class="rs-field">
                                <label class="rs-label" for="coMetode">Metode pembayaran</label>
                                <select class="rs-control" id="coMetode" name="metode_tagih">
                                    <option value="">Pilih metode</option>
                                    <?php foreach ($daftarMetodeTagih as $metode): ?><option value="<?= e($metode) ?>"><?= e($metode) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="rs-field">
                                <span class="rs-label">Status pembayaran</span>
                                <div class="rs-seg" style="margin-top:2px">
                                    <label><input type="radio" name="status_tagih" value="Lunas" checked><span>Lunas sekarang</span></label>
                                    <label><input type="radio" name="status_tagih" value="Ditunda"><span>Ditagihkan nanti</span></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="rs-alert ok flat" style="margin-top:16px"><?= ikon('receipt') ?><span>Saat disimpan, invoice diperbarui, kamar dibebaskan, dan tamu menerima notifikasi check-out.</span></div>
                </div>
            </div>
            <div class="rs-modal-foot">
                <button type="button" class="rs-btn" data-tutup>Batal</button>
                <div class="grp">
                    <button type="button" class="rs-btn" data-prev style="display:none"><?= ikon('left') ?>Kembali</button>
                    <button type="button" class="rs-btn rs-btn-primary" data-next>Lanjut<?= ikon('arrow') ?></button>
                    <button type="submit" class="rs-btn rs-btn-ok" data-selesai style="display:none"><?= ikon('check') ?>Selesaikan Check-out</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============ DRAWER DETAIL ============ -->
<div class="rs-drawer-ov" id="drawerOv"></div>
<aside class="rs-drawer" id="drawer" aria-hidden="true" aria-label="Detail reservasi">
    <div class="rs-drawer-head"><small>Detail Reservasi</small><h3 data-d="kode"></h3><button type="button" class="rs-modal-x" data-drawer-tutup aria-label="Tutup"><?= ikon('x') ?></button></div>
    <div class="rs-drawer-body" data-d-body></div>
    <div class="rs-drawer-foot" data-d-foot></div>
</aside>


<?php $this->layoutEnd([
    'halaman' => 'reservasi',
    'reservasi' => (object) $dataJs,
    'pajak' => $pengaturan['pajak_persen'],
    'service' => $pengaturan['biaya_service_persen'],
    'jamCheckout' => $pengaturan['jam_checkout'],
]); ?>
