-- =============================================
-- INSERT USER DEFAULT
-- Jalankan file ini di database setelah update-add-role.sql
-- =============================================

-- Admin Default
-- Username: admin
-- Password: admin123
-- Role: Admin
INSERT INTO users (username, password, nama_lengkap, email, role, is_active, created_at, updated_at)
VALUES (
    'admin',
    '$2y$10$4qw4EcOQZgqkpshFQHpBautX.f5Q5makCxPAP8kfMB1Mg/begr50a',
    'Administrator',
    'admin@example.com',
    'admin',
    1,
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    nama_lengkap = VALUES(nama_lengkap),
    email = VALUES(email),
    role = VALUES(role),
    is_active = VALUES(is_active),
    updated_at = NOW();

-- User Default
-- Username: user
-- Password: user123
-- Role: User
INSERT INTO users (username, password, nama_lengkap, email, role, is_active, created_at, updated_at)
VALUES (
    'user',
    '$2y$10$ihIdsYTJs91e.ZAnvVutbeHQtPjfWbeVVkHawPDsvr0oMvf3hLfmK',
    'User Biasa',
    'user@example.com',
    'user',
    1,
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    nama_lengkap = VALUES(nama_lengkap),
    email = VALUES(email),
    role = VALUES(role),
    is_active = VALUES(is_active),
    updated_at = NOW();