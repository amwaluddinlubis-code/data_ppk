<?php
/** Potongan tabel Pemilih Aktif (HTMX). Variabel dari Pemilih::dataAktif(). */
helper('tabel');
$awal = $total === 0 ? 0 : (($halaman - 1) * $perHal) + 1;
$paginasi = ['urlTabel' => $urlTabel, 'target' => $target, 'saring' => $saring, 'total' => $total, 'halaman' => $halaman, 'totalHal' => $totalHal, 'perHal' => $perHal];
?>
<?= view('layout/_paginasi_htmx', array_merge($paginasi, ['bagian' => 'atas'])) ?>
<div class="overflow-x-auto">
    <table class="table table-zebra table-sm w-full">
        <thead>
            <tr>
                <th>NO</th>
                <th><?= judulUrut('DESA', 'desa', $urut, $arah, $urlTabel, $target, $saring) ?></th>
                <th><?= judulUrut('TPS', 'tps', $urut, $arah, $urlTabel, $target, $saring) ?></th>
                <th>NKK</th>
                <th>NIK</th>
                <th><?= judulUrut('NAMA', 'nama', $urut, $arah, $urlTabel, $target, $saring) ?></th>
                <th><?= judulUrut('TGL LAHIR', 'tgllhr', $urut, $arah, $urlTabel, $target, $saring) ?></th>
                <th>L/P</th>
                <th><?= judulUrut('UMUR', 'umur', $urut, $arah, $urlTabel, $target, $saring) ?></th>
                <th><?= judulUrut('KET', 'ket', $urut, $arah, $urlTabel, $target, $saring) ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rows === []) : ?>
                <tr><td colspan="10" class="text-center opacity-60">Tidak ada data yang cocok.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $i => $r) : ?>
                <tr>
                    <td><?= $awal + $i ?></td>
                    <td><?= esc($r['DESA']) ?></td>
                    <td><?= esc($r['TPS']) ?></td>
                    <td class="font-mono text-xs"><?= esc(kelompokAngka($r['NKK'])) ?></td>
                    <td class="font-mono text-xs"><?= esc(kelompokAngka($r['NIK'])) ?></td>
                    <td><?= esc($r['NAMA']) ?></td>
                    <td><?= esc($r['TGLLHR']) ?></td>
                    <td><?= esc($r['JK']) ?></td>
                    <td><?= esc($r['UMUR']) ?></td>
                    <td><?= \App\Libraries\Keterangan::lencana((string) $r['KET']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= view('layout/_paginasi_htmx', array_merge($paginasi, ['bagian' => 'bawah'])) ?>
