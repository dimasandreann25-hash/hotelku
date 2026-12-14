<?php
namespace App\Core;

/**
 * Tingkat akses area admin.
 *  - gm    : General Manager / Assistant General Manager. Akses penuh (karyawan, laporan, pengaturan).
 *  - admin : Administrator operasional. Kamar, reservasi, pembayaran, pelanggan, layanan; TIDAK
 *            dapat mengelola karyawan/akun, melihat laporan, atau mengubah pengaturan sistem.
 */
final class Akses
{
    private const JABATAN_GM = ['general manager', 'assistant general manager', 'asisten general manager'];
    private const HALAMAN_GM = ['karyawan', 'laporan', 'pengaturan'];

    private static ?string $levelCache = null;
    private static string $labelCache = '';

    /** Pasang filter keluaran; nilai peran dikunci sekarang agar tidak bergantung pada sesi saat flush. */
    public static function pasangFilter(): void
    {
        self::$levelCache = self::level();
        self::$labelCache = self::label();
        ob_start([self::class, 'saring']);
    }

    public static function level(): string
    {
        $jabatan = strtolower(trim((string) ($_SESSION['jabatan'] ?? '')));
        return in_array($jabatan, self::JABATAN_GM, true) ? 'gm' : 'admin';
    }

    public static function adalahGm(): bool
    {
        return self::level() === 'gm';
    }

    /** Label jabatan untuk ditampilkan (bukan sekadar "Administrator"). */
    public static function label(): string
    {
        $jabatan = trim((string) ($_SESSION['jabatan'] ?? ''));
        if ($jabatan !== '') {
            return ucwords(strtolower($jabatan));
        }
        return self::adalahGm() ? 'General Manager' : 'Administrator';
    }

    /**
     * Untuk non-GM: sembunyikan tautan menu terlarang dan perbaiki label peran.
     * Dipasang sebagai output-buffer callback agar berlaku juga pada view lama yang
     * menyalin sidebar sendiri. Pembatasan sebenarnya tetap ada di LevelMiddleware.
     */
    public static function saring(string $html): string
    {
        $label = htmlspecialchars(self::$labelCache !== '' ? self::$labelCache : self::label(), ENT_QUOTES, 'UTF-8');
        $html = preg_replace('#(admin-profile-role[^>]*>)\s*Administrator\s*(<)#u', '$1' . $label . '$2', $html) ?? $html;
        if ((self::$levelCache ?? self::level()) === 'gm') {
            return $html;
        }
        $pola = '#<a\b[^>]*href="[^"]*/admin/(?:' . implode('|', self::HALAMAN_GM) . ')(?:\?[^"]*)?"[^>]*>.*?</a>#su';
        return preg_replace($pola, '', $html) ?? $html;
    }
}
