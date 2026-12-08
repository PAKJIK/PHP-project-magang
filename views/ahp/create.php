<?php
/**
 * @var array $kriteria
 * @var array $errors
 * @var array $old
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-plus-circle me-2 text-primary"></i>Buat Perhitungan Baru</h4>
        <p class="text-muted mb-0 small">Mulai sesi perhitungan Analytical Hierarchy Process</p>
    </div>
    <a href="<?= e(url('ahp/index')) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Card Form -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="judul" class="form-label fw-semibold">
                        Judul Perhitungan <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                           id="judul"
                           name="judul"
                           value="<?= e($old['judul']) ?>"
                           placeholder="Contoh: Prioritas Layanan Administrasi Kependudukan"
                           required>
                    <?php if (isset($errors['judul'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['judul']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <label for="tanggal" class="form-label fw-semibold">
                        Tanggal <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           class="form-control <?= isset($errors['tanggal']) ? 'is-invalid' : '' ?>"
                           id="tanggal"
                           name="tanggal"
                           value="<?= e($old['tanggal']) ?>"
                           required>
                    <?php if (isset($errors['tanggal'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['tanggal']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                    <textarea class="form-control"
                              id="keterangan"
                              name="keterangan"
                              rows="3"
                              placeholder="Keterangan tambahan (opsional)"><?= e($old['keterangan']) ?></textarea>
                </div>

                <div class="col-12">
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <h6 class="fw-semibold mb-2"><i class="fas fa-info-circle me-2 text-info"></i>Kriteria yang Akan Digunakan</h6>
                            <?php if (!empty($kriteria)): ?>
                                <div class="row g-2">
                                    <?php foreach ($kriteria as $k): ?>
                                        <div class="col-md-6">
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-primary me-2"><?= e($k['kode']) ?></span>
                                                <span class="fw-semibold"><?= e($k['nama']) ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Tidak ada kriteria aktif. Silakan tambahkan kriteria terlebih dahulu.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary shadow-sm" <?= empty($kriteria) ? 'disabled' : '' ?>>
                    <i class="fas fa-save me-2"></i>Buat & Lanjutkan
                </button>
                <a href="<?= e(url('ahp/index')) ?>" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
