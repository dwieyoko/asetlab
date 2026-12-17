<?php
/**
 * AsetLab Platform - Authentication & Account API (JWT + RBAC)
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/auth_middleware.php';
require_once __DIR__ . '/services/MailService.php';

function ensurePasswordResetsTable(PDO $pdo): void {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS `password_resets` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `user_id` INT NOT NULL,
          `token_hash` VARCHAR(64) NOT NULL UNIQUE,
          `expires_at` DATETIME NOT NULL,
          `used_at` DATETIME NULL,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          INDEX `idx_pr_user` (`user_id`),
          CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? 'login';
$input  = getJsonInput();

try {
    if ($action === 'login') {
        if ($method !== 'POST') {
            sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
        }

        $email    = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');
        $remember = !empty($input['remember']);

        if ($email === '' || $password === '') {
            sendResponse(['status' => 'error', 'message' => 'Email dan kata sandi wajib diisi'], 400);
        }

        $stmt = $pdo->prepare(
            "SELECT id, name, email, whatsapp, password_hash, role, is_active, created_at
             FROM users
             WHERE email = ?
             LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            sendResponse(['status' => 'error', 'message' => 'Email atau kata sandi tidak sesuai'], 401);
        }

        if ((int) ($user['is_active'] ?? 1) !== 1) {
            sendResponse(['status' => 'error', 'message' => 'Akun Anda sedang dinonaktifkan. Hubungi administrator.'], 403);
        }

        unset($user['password_hash']);
        $ttl = $remember ? (60 * 60 * 24 * 30) : (60 * 60 * 24 * 7);
        $token = jwtEncode([
            'sub'   => (int) $user['id'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ], $ttl);

        sendResponse([
            'status'  => 'success',
            'message' => 'Login berhasil!',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    if ($action === 'register') {
        if ($method !== 'POST') {
            sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
        }

        $name     = trim((string) ($input['name'] ?? ''));
        $email    = strtolower(trim((string) ($input['email'] ?? '')));
        $whatsapp = preg_replace('/[^0-9+]/', '', (string) ($input['whatsapp'] ?? ''));
        $password = (string) ($input['password'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            sendResponse(['status' => 'error', 'message' => 'Nama lengkap, email, dan kata sandi wajib diisi'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            sendResponse(['status' => 'error', 'message' => 'Format alamat email tidak valid'], 400);
        }

        if (strlen($password) < 8) {
            sendResponse(['status' => 'error', 'message' => 'Kata sandi minimal 8 karakter'], 400);
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            sendResponse(['status' => 'error', 'message' => 'Email sudah terdaftar. Silakan masuk ke akun Anda.'], 409);
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $pdo->beginTransaction();

        // Selalu set role = 'client' untuk registrasi publik (anti privilege escalation)
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, whatsapp, password_hash, role, is_active)
             VALUES (?, ?, ?, ?, 'client', 1)"
        );
        $stmt->execute([$name, $email, $whatsapp ?: null, $hash]);
        $userId = (int) $pdo->lastInsertId();

        // Klaim otomatis riwayat guest checkout & lisensi sebelumnya yang memakai email yang sama
        try {
            $stmtLinkOrders = $pdo->prepare("UPDATE digital_orders SET user_id = ? WHERE buyer_email = ? AND user_id IS NULL");
            $stmtLinkOrders->execute([$userId, $email]);

            $stmtLinkLic = $pdo->prepare("UPDATE user_licenses SET user_id = ? WHERE buyer_email = ? AND user_id IS NULL");
            $stmtLinkLic->execute([$userId, $email]);
        } catch (PDOException $e) {
            // Abaikan jika tabel v2 belum dimigrasi
        }

        $pdo->commit();

        $user = [
            'id'        => $userId,
            'name'      => $name,
            'email'     => $email,
            'whatsapp'  => $whatsapp ?: null,
            'role'      => 'client',
            'is_active' => 1,
        ];

        $token = jwtEncode([
            'sub'   => $userId,
            'email' => $email,
            'role'  => 'client',
        ]);

        sendResponse([
            'status'  => 'success',
            'message' => 'Pendaftaran akun berhasil! Selamat datang di AsetLab.',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    if ($action === 'me') {
        $user = requireAuth($pdo);
        sendResponse([
            'status' => 'success',
            'user'   => $user,
        ]);
    }

    if ($action === 'change-password') {
        if ($method !== 'POST') {
            sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
        }

        $authUser        = requireAuth($pdo);
        $currentPassword = (string) ($input['current_password'] ?? '');
        $newPassword     = (string) ($input['new_password'] ?? '');

        if (strlen($newPassword) < 8) {
            sendResponse(['status' => 'error', 'message' => 'Kata sandi baru minimal 8 karakter'], 400);
        }

        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$authUser['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
            sendResponse(['status' => 'error', 'message' => 'Kata sandi saat ini tidak sesuai'], 400);
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmtUpd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmtUpd->execute([$newHash, $authUser['id']]);

        sendResponse([
            'status'  => 'success',
            'message' => 'Kata sandi berhasil diperbarui.',
        ]);
    }

    if ($action === 'forgot-password') {
        if ($method !== 'POST') {
            sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
        }

        $email = strtolower(trim((string) ($input['email'] ?? '')));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            sendResponse(['status' => 'error', 'message' => 'Masukkan alamat email yang valid.'], 400);
        }

        ensurePasswordResetsTable($pdo);

        $stmt = $pdo->prepare("SELECT id, name, email, is_active FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && (int) ($user['is_active'] ?? 1) === 1) {
            $rawToken  = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $rawToken);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Tandai token lama yang belum terpakai sebagai kedaluwarsa/terpakai
            $stmtClean = $pdo->prepare("UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL");
            $stmtClean->execute([(int) $user['id']]);

            $stmtIns = $pdo->prepare(
                "INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)"
            );
            $stmtIns->execute([(int) $user['id'], $tokenHash, $expiresAt]);

            $resetUrl = APP_URL . '/lupa-kata-sandi?token=' . urlencode($rawToken);
            MailService::sendPasswordResetEmail($user['email'], (string) ($user['name'] ?? ''), $resetUrl);
        }

        sendResponse([
            'status'  => 'success',
            'message' => 'Jika email tersebut terdaftar di asetlab.id, tautan reset kata sandi telah dikirim ke kotak masuk Anda.',
        ]);
    }

    if ($action === 'reset-password') {
        if ($method !== 'POST') {
            sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
        }

        $rawToken    = trim((string) ($input['token'] ?? ''));
        $newPassword = (string) ($input['new_password'] ?? '');

        if ($rawToken === '' || strlen($newPassword) < 8) {
            sendResponse(['status' => 'error', 'message' => 'Token valid dan kata sandi baru minimal 8 karakter wajib diisi.'], 400);
        }

        ensurePasswordResetsTable($pdo);

        $tokenHash = hash('sha256', $rawToken);
        $stmt = $pdo->prepare(
            "SELECT id, user_id, expires_at, used_at
             FROM password_resets
             WHERE token_hash = ?
             LIMIT 1"
        );
        $stmt->execute([$tokenHash]);
        $row = $stmt->fetch();

        if (!$row || !empty($row['used_at']) || strtotime((string) $row['expires_at']) < time()) {
            sendResponse(['status' => 'error', 'message' => 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa.'], 400);
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $pdo->beginTransaction();

        $stmtUpdUser = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmtUpdUser->execute([$newHash, (int) $row['user_id']]);

        $stmtUpdReset = $pdo->prepare("UPDATE password_resets SET used_at = NOW() WHERE id = ?");
        $stmtUpdReset->execute([(int) $row['id']]);

        $pdo->commit();

        sendResponse([
            'status'  => 'success',
            'message' => 'Kata sandi berhasil diatur ulang. Silakan masuk menggunakan kata sandi baru Anda.',
        ]);
    }

    sendResponse(['status' => 'error', 'message' => 'Aksi autentikasi tidak valid'], 400);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[AsetLab Auth Error] ' . $e->getMessage());
    sendResponse([
        'status'  => 'error',
        'message' => APP_ENV === 'development' ? $e->getMessage() : 'Terjadi kesalahan pada server autentikasi.',
    ], 500);
}
