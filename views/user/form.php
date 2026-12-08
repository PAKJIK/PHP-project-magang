<?php
/**
 * @var array|null $user
 * @var array $errors
 * @var array $old
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-users me-2 text-primary"></i>
            <?= isset($user) ? 'Edit User' : 'Tambah User' ?>
        </h4>
        <p class="text-muted mb-0 small">
            <?= isset($user) ? 'Perbarui data user' : 'Tambahkan user baru' ?>
        </p>
    </div>
    <a href="<?= e(url('user/index')) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Card Form -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="username" class="form-label fw-semibold">
                        Username <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                           id="username"
                           name="username"
                           value="<?= e($old['username']) ?>"
                           placeholder="Username"
                           required>
                    <?php if (isset($errors['username'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['username']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-8">
                    <label for="nama_lengkap" class="form-label fw-semibold">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama_lengkap']) ? 'is-invalid' : '' ?>"
                           id="nama_lengkap"
                           name="nama_lengkap"
                           value="<?= e($old['nama_lengkap']) ?>"
                           placeholder="Nama Lengkap"
                           required>
                    <?php if (isset($errors['nama_lengkap'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['nama_lengkap']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           value="<?= e($old['email']) ?>"
                           placeholder="Email (opsional)">
                </div>

                <div class="col-md-6">
                    <label for="role" class="form-label fw-semibold">
                        Role <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="role" name="role">
                        <option value="user" <?= $old['role'] === 'user' ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= $old['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold">
                        <?= isset($user) ? 'Password Baru (opsional)' : 'Password <span class="text-danger">*</span>' ?>
                    </label>
                    <input type="password"
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                           id="password"
                           name="password"
                           placeholder="<?= isset($user) ? 'Kosongkan jika tidak ingin mengubah' : 'Password' ?>">
                    <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="password_confirm" class="form-label fw-semibold">
                        <?= isset($user) ? 'Konfirmasi Password Baru' : 'Konfirmasi Password <span class="text-danger">*</span>' ?>
                    </label>
                    <input type="password"
                           class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>"
                           id="password_confirm"
                           name="password_confirm"
                           placeholder="Konfirmasi Password">
                    <?php if (isset($errors['password_confirm'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['password_confirm']) ?></div>
                    <?php endif; ?>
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
                            Aktifkan user
                        </label>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-save me-2"></i>
                    <?= isset($user) ? 'Perbarui' : 'Simpan' ?>
                </button>
                <a href="<?= e(url('user/index')) ?>" class="btn btn-outline-secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
