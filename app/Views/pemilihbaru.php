<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card bg-base-100 shadow" data-filter-panel x-data="{ memuat: false }"
     @htmx:before-request="memuat = true" @htmx:after-request="memuat = false">
    <div class="card-body p-4">
        <div class="flex items-center gap-2 mb-2">
            <span class="badge badge-info badge-sm hidden" x-bind:class="{ 'hidden': !memuat }">
                <span class="loading loading-spinner loading-xs"></span> Memuat…
            </span>
        </div>
        <div class="flex flex-wrap items-end gap-3 mb-4" data-filter-controls>
            <label class="form-control w-full sm:w-60">
                <span class="label"><span class="label-text font-semibold">DESA</span></span>
                <select class="select select-bordered select-sm" id="DESA" name="desa" data-clear-select="#TPS"
                        hx-get="<?= base_url('filter/tps-opsi') ?>" hx-target="#TPS" hx-swap="innerHTML"
                        hx-vals='{"sumber":"baru"}'>
                    <option value="">PILIH DESA</option>
                    <?php foreach ($arrDesa as $d) : ?>
                        <option value="<?= esc($d, 'attr') ?>"><?= esc($d) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="form-control w-full sm:w-36">
                <span class="label"><span class="label-text font-semibold">TPS</span></span>
                <select class="select select-bordered select-sm" id="TPS" name="tps">
                    <option value="">PILIH TPS</option>
                    <?php foreach ($tpsAwal as $nomor) : ?>
                        <option value="<?= esc($nomor, 'attr') ?>">TPS <?= esc($nomor) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="form-control w-full sm:w-52">
                <span class="label"><span class="label-text font-semibold">STATUS DP4</span></span>
                <select class="select select-bordered select-sm" id="DP4" name="dp4">
                    <option value="">PILIH STATUS</option>
                    <option value="1">ADA DI DP4</option>
                    <option value="0">TIDAK ADA DI DP4</option>
                </select>
            </label>
            <label class="form-control w-full sm:w-44">
                <span class="label"><span class="label-text font-semibold">L/P</span></span>
                <select class="select select-bordered select-sm" id="LP" name="lp">
                    <option value="">PILIH L/P</option>
                    <option value="L">LAKI-LAKI</option>
                    <option value="P">PEREMPUAN</option>
                </select>
            </label>
            <label class="form-control w-full sm:w-56">
                <span class="label"><span class="label-text font-semibold">CARI</span></span>
                <input type="text" class="input input-bordered input-sm" name="cari" placeholder="Nama / NIK…"
                       hx-get="<?= base_url('pemilih/tabelBaru') ?>" hx-target="#wadah-tabel-baru" hx-swap="innerHTML"
                       hx-trigger="input changed delay:500ms" hx-include="[name='desa'],[name='tps'],[name='lp'],[name='dp4']">
            </label>
            <?php // Tombol FILTER disembunyikan: filter ter-apply otomatis saat pilihan berubah (skrip layout mengklik tombol ini). ?>
            <button type="button" class="hidden" data-filter-apply
                    hx-get="<?= base_url('pemilih/tabelBaru') ?>" hx-target="#wadah-tabel-baru" hx-swap="innerHTML"
                    hx-include="[name='desa'],[name='tps'],[name='lp'],[name='dp4'],[name='cari']" aria-label="FILTER" data-tip="FILTER"><i class="fas fa-filter"></i></button>
            <div class="join flex-wrap">
                <button type="button" class="btn btn-warning btn-outline btn-sm tooltip btn-square join-item" data-filter-reset aria-label="RESET" data-tip="RESET"><i class="fas fa-undo"></i></button>
                <button type="button" class="btn btn-info btn-outline btn-sm tooltip btn-square join-item" onclick="eksporData('csv')" aria-label="EKSPOR CSV" data-tip="EKSPOR CSV"><i class="fas fa-file-csv"></i></button>
                <button type="button" class="btn btn-success btn-outline btn-sm tooltip btn-square join-item" onclick="eksporData('xlsx')" aria-label="EKSPOR EXCEL" data-tip="EKSPOR EXCEL"><i class="fas fa-file-excel"></i></button>
            </div>
        </div>

        <div class="mb-4 flex flex-wrap gap-2" data-filter-chips aria-live="polite" aria-label="Filter aktif" hidden></div>
        <div id="wadah-tabel-baru">
            <?= view('pemilih/_tabel_baru', $tabelAwal) ?>
        </div>
        <p class="text-xs opacity-60 mt-2">Baris berwarna biru muda = pemilih benar-benar baru (tidak ditemukan pada daftar tersaring).</p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('javascript') ?>
function eksporData(format) {
    var params = new URLSearchParams({
        desa: $('#DESA').val() || '',
        tps: $('#TPS').val() || '',
        lp: $('#LP').val() || '',
        dp4: $('#DP4').val() || '',
        format: format
    });
    window.location = "<?= base_url('ekspor/baru') ?>" + '?' + params.toString();
}

// Tabel halaman ini memakai HTMX (partial server-side).
<?= $this->endSection() ?>
