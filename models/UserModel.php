<?php
error_log("UserModel.php NEW VERSION loaded!");
/**
 * Model User
 * Query database untuk autentikasi dan manajemen user
 */

require_once ROOT_PATH . 'config/database.php';

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    private function hasRoleColumn(): bool
    {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'");
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getAll(): array
    {
        $hasRole = $this->hasRoleColumn();
        $roleCol = $hasRole ? ', role' : '';
        
        $sql = "SELECT id, username, nama_lengkap, email, foto, is_active, created_at $roleCol
                FROM users
                ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll();
        
        if (!$hasRole) {
            foreach ($users as &$user) {
                $user['role'] = $user['username'] === 'admin' ? 'admin' : 'user';
            }
        }
        
        return $users;
    }

    public function findByUsername(string $username): ?array
    {
        $hasRole = $this->hasRoleColumn();
        $roleCol = $hasRole ? ', role' : '';
        
        $sql = "SELECT id, username, password, nama_lengkap, email, foto, is_active $roleCol
                FROM users
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);

        $user = $stmt->fetch();
        
        if ($user && !$hasRole) {
            $user['role'] = $user['username'] === 'admin' ? 'admin' : 'user';
        }

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $hasRole = $this->hasRoleColumn();
        $roleCol = $hasRole ? ', role' : '';
        
        $sql = "SELECT id, username, nama_lengkap, email, foto, is_active, created_at $roleCol
                FROM users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $user = $stmt->fetch();
        
        if ($user && !$hasRole) {
            $user['role'] = $user['username'] === 'admin' ? 'admin' : 'user';
        }

        return $user ?: null;
    }

    public function verifyLogin(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);

        if (!$user) {
            return null;
        }

        if ((int) $user['is_active'] !== 1) {
            return null;
        }

        if (!password_verify($password, $user['password'])) {
            return null;
        }

        unset($user['password']);

        return $user;
    }

    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username = :username';
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
        }

        $stmt = $this->db->prepare($sql);
        $params = ['username' => $username];
        if ($excludeId !== null) {
            $params['id'] = $excludeId;
        }
        $stmt->execute($params);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $hasRole = $this->hasRoleColumn();
        
        if ($hasRole) {
            $sql = 'INSERT INTO users (username, password, nama_lengkap, email, role, is_active)
                    VALUES (:username, :password, :nama_lengkap, :email, :role, :is_active)';
            $params = [
                'username' => $data['username'],
                'password' => password_hash($data['password'], PASSWORD_BCRYPT),
                'nama_lengkap' => $data['nama_lengkap'],
                'email' => $data['email'],
                'role' => $data['role'],
                'is_active' => $data['is_active']
            ];
        } else {
            $sql = 'INSERT INTO users (username, password, nama_lengkap, email, is_active)
                    VALUES (:username, :password, :nama_lengkap, :email, :is_active)';
            $params = [
                'username' => $data['username'],
                'password' => password_hash($data['password'], PASSWORD_BCRYPT),
                'nama_lengkap' => $data['nama_lengkap'],
                'email' => $data['email'],
                'is_active' => $data['is_active']
            ];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $hasRole = $this->hasRoleColumn();
        
        if ($hasRole) {
            $sql = 'UPDATE users 
                    SET username = :username, 
                        nama_lengkap = :nama_lengkap, 
                        email = :email, 
                        role = :role, 
                        is_active = :is_active';
            $params = [
                'id' => $id,
                'username' => $data['username'],
                'nama_lengkap' => $data['nama_lengkap'],
                'email' => $data['email'],
                'role' => $data['role'],
                'is_active' => $data['is_active']
            ];
        } else {
            $sql = 'UPDATE users 
                    SET username = :username, 
                        nama_lengkap = :nama_lengkap, 
                        email = :email, 
                        is_active = :is_active';
            $params = [
                'id' => $id,
                'username' => $data['username'],
                'nama_lengkap' => $data['nama_lengkap'],
                'email' => $data['email'],
                'is_active' => $data['is_active']
            ];
        }

        if (!empty($data['password'])) {
            $sql .= ', password = :password';
            $params['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        $sql .= ' WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $sql = 'DELETE FROM users WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
