<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php $sandiReset = session()->getFlashdata('sandi_reset'); ?>
<?php if (is_array($sandiReset)) : ?>
    <div class="alert alert-warning shadow-sm mb-4 text-sm block">
        <div class="font-bold">Kata sandi sementara untuk <?= esc($sandiReset['username']) ?> — tampil hanya satu kali</div>
        <div class="flex flex-wrap items-center gap-2 mt-2">
            <code id="sandi-reset-sekali" class="bg-base-100 px-3 py-2 rounded font-bold text-base"><?= esc($sandiReset['sandi']) ?></code>
            <button type="button" class="btn btn-info btn-outline btn-sm tooltip btn-square" onclick="salinSandiReset(this)" aria-label="Salin" data-tip="Salin"><i class="fas fa-copy"></i></button>
        </div>
        <p class="mt-2">Serahkan langsung kepada pengguna yang bersangkutan. Ia wajib menggantinya saat pertama masuk; sandi ini tidak ditampilkan lagi sesudah halaman ditinggalkan.</p>
    </div>
<?php endif; ?>
<div class="grid gap-4 lg:grid-cols-5">
    <div class="card bg-base-100 shadow-sm lg:col-span-2">
        <div class="card-body">
            <h2 class="card-title text-base">Tambah Pengguna</h2>
            <form method="post" action="<?= base_url('pengguna/tambah') ?>" class="flex flex-col gap-3">
                <?= csrf_field() ?>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Nama lengkap</span>
                    <input type="text" name="nama" value="<?= esc(old('nama') ?? '') ?>" class="input input-bordered w-full" required>
                </label>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Nama pengguna</span>
                    <input type="text" name="username" value="<?= esc(old('username') ?? '') ?>" class="input input-bordered w-full" required>
                </label>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Kata sandi awal (minimal 8 karakter)</span>
                    <input type="text" name="sandi" class="input input-bordered w-full" required>
                    <span class="label-text-alt">Pengguna wajib menggantinya saat pertama masuk.</span>
                </label>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Peran</span>
                    <select name="peran" class="select select-bordered w-full">
                        <option value="operator">Operator — olah data wilayahnya (PPK/PPS)</option>
                        <option value="viewer">Pemeriksa — baca + cetak saja</option>
                        <option value="admin">Admin Kabupaten — semua wilayah</option>
                    </select>
                </label>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Kecamatan cakupan (PPK/PPS)</span>
                    <select name="kecamatan_id" id="pilih-kecamatan" class="select select-bordered w-full">
                        <option value="">— Pilih kecamatan —</option>
                        <?php foreach ($daftarKecamatan as $kec) : ?>
                            <option value="<?= (int) $kec['id'] ?>" <?= (string) old('kecamatan_id') === (string) $kec['id'] ? 'selected' : '' ?>><?= esc(ucwords(strtolower($kec['nama']))) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="label-text-alt">Wajib untuk PPK/PPS. Admin Kabupaten mengabaikan isian ini.</span>
                </label>
                <label class="form-control w-full">
                    <span class="label-text font-semibold">Desa (khusus PPS)</span>
                    <select name="kelurahan_id" id="pilih-desa" class="select select-bordered w-full">
                        <option value="">— Seluruh kecamatan (PPK) —</option>
                        <?php foreach ($daftarDesaSemua as $desa) : ?>
                            <option value="<?= (int) $desa['id'] ?>" data-kec="<?= (int) $desa['kecamatan_id'] ?>" <?= (string) old('kelurahan_id') === (string) $desa['id'] ? 'selected' : '' ?>><?= esc($desa['nama']) ?> — <?= esc(ucwords(strtolower($desa['kecamatan_nama']))) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="label-text-alt">Pilih desa bila akun ini untuk PPS desa tersebut; daftar menyaring mengikuti kecamatan di atas.</span>
                </label>
                <button type="submit" class="btn btn-primary mt-1 tooltip" aria-label="Tambah Pengguna" data-tip="Tambah Pengguna"><i class="fas fa-user-plus"></i></button>
            </form>
        </div>
    </div>

    <div class="card bg-base-100 shadow-sm lg:col-span-3">
        <div class="card-body">
            <h2 class="card-title text-base">Daftar Pengguna</h2>
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr><th>Nama</th><th>Pengguna</th><th>Peran</th><th>Wilayah</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $p) : ?>
                        <tr>
                            <td><?= esc($p['nama']) ?></td>
                            <td><?= esc($p['username']) ?></td>
                            <td><?= esc(\App\Models\UserModel::labelPeran($p['peran'])) ?></td>
                            <td><?= esc(\App\Models\UserModel::labelTingkat($p)) ?></td>
                            <td>
                                <?php if ((int) $p['aktif'] === 1) : ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else : ?>
                                    <span class="badge badge-error">Nonaktif</span>
                                <?php endif; ?>
                                <?php if ((int) $p['harus_ganti_sandi'] === 1) : ?>
                                    <span class="badge badge-warning">Wajib ganti sandi</span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="join">
                                    <form method="post" action="<?= base_url('pengguna/' . $p['id'] . '/aktif') ?>" class="join-item">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-xs tooltip btn-square btn-outline <?= (int) $p['aktif'] === 1 ? 'btn-warning' : 'btn-success' ?>" aria-label="<?= (int) $p['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>" data-tip="<?= (int) $p['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>"><i class="fas <?= (int) $p['aktif'] === 1 ? 'fa-user-slash' : 'fa-user-check' ?>"></i></button>
                                    </form>
                                    <form method="post" action="<?= base_url('pengguna/' . $p['id'] . '/reset-sandi') ?>" class="join-item" onsubmit="return mintaKonfirmasi(this, 'Reset Kata Sandi', 'Buat kata sandi sementara baru untuk <?= esc($p['username'], 'js') ?>? Sandi lama langsung tidak berlaku. Sandi baru hanya tampil satu kali sesudah reset.', 'Ya, Reset Sandi', 'btn-warning');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-warning btn-outline btn-xs tooltip btn-square" aria-label="Reset Sandi" data-tip="Reset Sandi"><i class="fas fa-key"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="text-xs opacity-60 mt-2">Reset membuat kata sandi sementara <strong>acak yang berbeda untuk setiap akun</strong> dan hanya menampilkannya satu kali kepada admin.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
function salinSandiReset(tombol) {
    var teks = document.getElementById('sandi-reset-sekali').textContent.trim();
    if (navigator.clipboard) {
        navigator.clipboard.writeText(teks).then(function () {
            tombol.textContent = 'Tersalin';
            setTimeout(function () { tombol.textContent = 'Salin'; }, 2000);
        });
    }
}
// Saring pilihan desa mengikuti kecamatan cakupan yang dipilih.
// Opsi dibangun ulang per kecamatan — bukan disembunyikan — karena
// select ditingkatkan menjadi combobox oleh layout yang membangun
// daftarnya dari opsi yang ada di DOM.
(function () {
    var kec = document.getElementById('pilih-kecamatan');
    var desa = document.getElementById('pilih-desa');
    if (!kec || !desa) return;
    var semuaOpsi = Array.prototype.map.call(desa.options, function (o) {
        return { value: o.value, text: o.textContent, kec: o.dataset.kec || '' };
    });
    function saring() {
        var k = kec.value;
        var terpilih = desa.value;
        var cocok = semuaOpsi.filter(function (o) {
            return !o.kec || k === '' || o.kec === k;
        });
        desa.innerHTML = '';
        cocok.forEach(function (o) {
            var op = document.createElement('option');
            op.value = o.value;
            op.textContent = o.text;
            if (o.kec) op.dataset.kec = o.kec;
            desa.appendChild(op);
        });
        var masihAda = cocok.some(function (o) { return o.value === terpilih; });
        desa.value = masihAda ? terpilih : '';
    }
    kec.addEventListener('change', saring);
    saring();
})();
<?= $this->endSection() ?>
