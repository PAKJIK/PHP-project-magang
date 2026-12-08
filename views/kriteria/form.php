<?php
/**
 * @var array|null $kriteria
 * @var array $errors
 * @var array $old
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-list-check me-2 text-primary"></i>
            <?= isset($kriteria) ? 'Edit Kriteria' : 'Tambah Kriteria' ?>
        </h4>
        <p class="text-muted mb-0 small">
            <?= isset($kriteria) ? 'Perbarui data kriteria' : 'Tambahkan kriteria penilaian baru' ?>
        </p>
    </div>
    <a href="<?= e(url('kriteria/index')) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Card Form -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="kode" class="form-label fw-semibold">
                        Kode Kriteria <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['kode']) ? 'is-invalid' : '' ?>"
                           id="kode"
                           name="kode"
                           value="<?= e($old['kode']) ?>"
                           placeholder="Contoh: K1"
                           required>
                    <?php if (isset($errors['kode'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['kode']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-8">
                    <label for="nama" class="form-label fw-semibold">
                        Nama Kriteria <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           id="nama"
                           name="nama"
                           value="<?= e($old['nama']) ?>"
                           placeholder="Contoh: Tingkat Urgensi"
                           required>
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control"
                              id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              placeholder="Deskripsi kriteria (opsional)"><?= e($old['deskripsi']) ?></textarea>
                </div>

                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input"
                               type="checkbox"
                               role="switch"
                               id="is_active"
                               name="is_active"
                               <?= (int) $old['is_active'] === 1 ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Aktifkan kriteria
                        </label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-save me-2"></i>
                    <?= isset($kriteria) ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= e(url('kriteria/index')) ?>" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
