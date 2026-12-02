<?php

/**
 * Pembantu tampilan tabel HTMX: judul kolom yang bisa diurutkan.
 *
 * Mengembalikan tombol HTMX yang meminta ulang potongan tabel dengan
 * kunci urutan itu (arah dibalik bila kolom yang sama sedang aktif).
 *
 * @param array<string, mixed> $saring Parameter saringan saat ini.
 */
function judulUrut(string $label, string $kunci, string $urut, string $arah, string $urlTabel, string $target, array $saring): string
{
    $arahBaru = ($urut === $kunci && $arah === 'asc') ? 'desc' : 'asc';
    $params   = array_merge($saring, ['urut' => $kunci, 'arah' => $arahBaru, 'hal' => 1]);
    $params   = array_filter($params, static fn ($v) => $v !== '' && $v !== null);
    $url      = $urlTabel . '?' . http_build_query($params);
    $panah    = $urut === $kunci ? ($arah === 'asc' ? ' ▲' : ' ▼') : '';

    return '<button type="button" class="font-bold hover:text-primary" hx-get="' . esc($url, 'attr')
        . '" hx-target="' . esc($target, 'attr') . '" hx-swap="innerHTML">'
        . esc($label) . $panah . '</button>';
}

/**
 * Tampilkan NIK/NKK berkelompok 4-4-4-4 agar mudah dipindai.
 *
 * Hanya untuk tampilan; data tidak berubah. Nilai yang bukan digit
 * murni (mis. tersamarkan untuk peran Pemeriksa) dikembalikan apa
 * adanya agar penyamaran tidak rusak.
 */
function kelompokAngka(?string $nilai): string
{
    $nilai = (string) $nilai;
    if ($nilai === '' || ! ctype_digit($nilai) || strlen($nilai) <= 4) {
        return $nilai;
    }

    return implode(' ', str_split($nilai, 4));
}

/**
 * Total halaman dalam format ringkas untuk paginasi.
 *
 * Angka persis sampai 999 halaman; di atas itu dibulatkan ke ribuan
 * ("13,6 rb") agar total raksasa tidak mengganggu orientasi — rentang
 * baris dan lompat halaman tetap tersedia di paginasi.
 */
function halamanRingkas(int $totalHal): string
{
    if ($totalHal <= 999) {
        return number_format($totalHal, 0, ',', '.');
    }

    return number_format($totalHal / 1000, 1, ',', '.') . ' rb';
}
