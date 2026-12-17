<?php
/**
 * AsetLab Platform - Guest Order Lookup & Resend Invoice Access Link
 * Mengirimkan tautan privat invoice ke email pembeli tanpa membocorkan access_token di response publik.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/services/MailService.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendResponse(['status' => 'error', 'message' => 'Metode harus POST'], 405);
}

$input         = getJsonInput();
$email         = strtolower(trim((string) ($input['email'] ?? '')));
$invoiceNumber = strtoupper(trim((string) ($input['invoice_number'] ?? '')));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(['status' => 'error', 'message' => 'Masukkan alamat email yang valid.'], 400);
}

try {
    if ($invoiceNumber !== '') {
        $stmt = $pdo->prepare(
            "SELECT id, invoice_number, access_token, total_amount, status, created_at
             FROM digital_orders
             WHERE LOWER(buyer_email) = ? AND UPPER(invoice_number) = ?
             LIMIT 1"
        );
        $stmt->execute([$email, $invoiceNumber]);
        $orders = $stmt->fetchAll();

        if (count($orders) === 0) {
            sendResponse([
                'status'  => 'error',
                'message' => 'Kombinasi nomor invoice dan email tidak ditemukan.',
            ], 404);
        }

        $sent = MailService::sendInvoiceAccessLinksEmail($email, $orders);
        $ord  = $orders[0];

        sendResponse([
            'status'  => 'success',
            'message' => $sent
                ? "Pesanan {$ord['invoice_number']} ditemukan! Tautan akses invoice telah dikirim ke {$email}."
                : "Pesanan {$ord['invoice_number']} ditemukan (pengiriman email server belum aktif — gunakan akun dengan email {$email} di /akun atau hubungi admin).",
            'data'    => [
                'email_sent' => $sent,
                'order'      => [
                    'invoice_number' => $ord['invoice_number'],
                    'status'         => $ord['status'],
                    'total_amount'   => (float) $ord['total_amount'],
                    'created_at'     => $ord['created_at'],
                ],
            ],
        ]);
    }

    // Lookup berdasarkan email saja: jangan bocorkan apakah email terdaftar (anti-enumeration)
    $stmt = $pdo->prepare(
        "SELECT id, invoice_number, access_token, total_amount, status, created_at
         FROM digital_orders
         WHERE LOWER(buyer_email) = ?
         ORDER BY created_at DESC
         LIMIT 10"
    );
    $stmt->execute([$email]);
    $orders = $stmt->fetchAll();

    $sent = false;
    if (count($orders) > 0) {
        $sent = MailService::sendInvoiceAccessLinksEmail($email, $orders);
    }

    sendResponse([
        'status'  => 'success',
        'message' => 'Jika email tersebut memiliki riwayat transaksi di AsetLab, tautan akses invoice telah dikirim ke kotak masuk (cek juga folder Spam/Promosi).',
        'data'    => [
            'email_sent' => $sent,
        ],
    ]);
} catch (Throwable $e) {
    error_log('[AsetLab Track Order Error] ' . $e->getMessage());
    sendResponse([
        'status'  => 'error',
        'message' => APP_ENV === 'development' ? $e->getMessage() : 'Gagal memproses pencarian pesanan.',
    ], 500);
}
