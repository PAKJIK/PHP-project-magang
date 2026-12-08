<?php
/**
 * @var array|null $alternatif
 * @var array $errors
 * @var array $old
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-layer-group me-2 text-primary"></i>
            <?= isset($alternatif) ? 'Edit Alternatif' : 'Tambah Alternatif' ?>
        </h4>
        <p class="text-muted mb-0 small">
            <?= isset($alternatif) ? 'Perbarui data alternatif layanan' : 'Tambahkan alternatif layanan baru' ?>
        </p>
    </div>
    <a href="<?= e(url('alternatif/index')) ?>" class="btn btn-secondary shadow-sm">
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
                        Kode Alternatif <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['kode']) ? 'is-invalid' : '' ?>"
                           id="kode"
                           name="kode"
                           value="<?= e($old['kode']) ?>"
                           placeholder="Contoh: A1"
                           required>
                    <?php if (isset($errors['kode'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['kode']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-8">
                    <label for="nama" class="form-label fw-semibold">
                        Nama Alternatif <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           id="nama"
                           name="nama"
                           value="<?= e($old['nama']) ?>"
                           placeholder="Contoh: KTP-el"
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
                              placeholder="Deskripsi alternatif layanan (opsional)"><?= e($old['deskripsi']) ?></textarea>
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
                            Aktifkan alternatif
                        </label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-save me-2"></i>
                    <?= isset($alternatif) ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= e(url('alternatif/index')) ?>" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
