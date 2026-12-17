<?php
/**
 * AsetLab Platform - Admin Digital Orders & User Licenses Management API
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/auth_middleware.php';

requireAdmin($pdo);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    if ($method === 'GET') {
        $stmtOrders = $pdo->query(
            "SELECT o.id, o.invoice_number, o.access_token, o.buyer_name, o.buyer_email, o.buyer_whatsapp,
                    o.subtotal, o.discount_amount, o.total_amount, o.coupon_code,
                    o.payment_gateway, o.payment_method, o.status, o.paid_at, o.expired_at, o.created_at,
                    (SELECT COUNT(*) FROM digital_order_items i WHERE i.order_id = o.id) AS item_count,
                    (SELECT GROUP_CONCAT(i.product_title SEPARATOR ', ') FROM digital_order_items i WHERE i.order_id = o.id) AS item_titles
             FROM digital_orders o
             ORDER BY o.created_at DESC
             LIMIT 150"
        );
        $orders = $stmtOrders->fetchAll();

        foreach ($orders as &$ord) {
            $ord['subtotal']        = (float) $ord['subtotal'];
            $ord['discount_amount'] = (float) $ord['discount_amount'];
            $ord['total_amount']    = (float) $ord['total_amount'];
            $ord['item_count']      = (int) $ord['item_count'];
        }
        unset($ord);

        $stmtLicenses = $pdo->query(
            "SELECT ul.id, ul.license_key, ul.order_id, ul.product_id, ul.buyer_email,
                    ul.download_count, ul.max_downloads, ul.last_downloaded_at, ul.is_active, ul.created_at,
                    o.invoice_number, o.buyer_name, o.status AS order_status,
                    p.title AS product_title, p.sku AS product_sku, p.version
             FROM user_licenses ul
             LEFT JOIN digital_orders o ON o.id = ul.order_id
             LEFT JOIN products p ON p.id = ul.product_id
             ORDER BY ul.created_at DESC
             LIMIT 200"
        );
        $licenses = $stmtLicenses->fetchAll();

        foreach ($licenses as &$lic) {
            $lic['id']             = (int) $lic['id'];
            $lic['download_count'] = (int) $lic['download_count'];
            $lic['max_downloads']  = (int) $lic['max_downloads'];
            $lic['is_active']      = (int) $lic['is_active'];
        }
        unset($lic);

        sendResponse([
            'status' => 'success',
            'data'   => [
                'orders'   => $orders,
                'licenses' => $licenses,
            ],
        ]);
    }

    if ($method === 'PUT') {
        $input  = getJsonInput();
        $id     = (int) ($_GET['id'] ?? ($input['id'] ?? 0));
        $action = (string) ($input['action'] ?? '');

        if ($id <= 0) {
            sendResponse(['status' => 'error', 'message' => 'ID lisensi tidak valid'], 400);
        }

        if ($action === 'reset_quota') {
            $stmt = $pdo->prepare("UPDATE user_licenses SET download_count = 0 WHERE id = ?");
            $stmt->execute([$id]);
            sendResponse(['status' => 'success', 'message' => 'Kuota unduhan lisensi berhasil di-reset ke 0.']);
        }

        if ($action === 'set_max_downloads') {
            $max = max(1, min(500, (int) ($input['max_downloads'] ?? 15)));
            $stmt = $pdo->prepare("UPDATE user_licenses SET max_downloads = ? WHERE id = ?");
            $stmt->execute([$max, $id]);
            sendResponse(['status' => 'success', 'message' => "Batas kuota unduhan diubah menjadi {$max}x."]);
        }

        if ($action === 'toggle_active') {
            $isActive = (int) (bool) ($input['is_active'] ?? 0);
            $stmt = $pdo->prepare("UPDATE user_licenses SET is_active = ? WHERE id = ?");
            $stmt->execute([$isActive, $id]);
            sendResponse([
                'status'  => 'success',
                'message' => $isActive ? 'Lisensi diaktifkan.' : 'Lisensi dinonaktifkan.',
            ]);
        }

        sendResponse(['status' => 'error', 'message' => 'Aksi lisensi tidak dikenali'], 400);
    }

    sendResponse(['status' => 'error', 'message' => 'Metode HTTP tidak didukung'], 405);
} catch (PDOException $e) {
    error_log('[AsetLab Licenses API Error] ' . $e->getMessage());
    sendResponse([
        'status'  => 'error',
        'message' => APP_ENV === 'development' ? $e->getMessage() : 'Gagal memproses data lisensi & pesanan digital.',
    ], 500);
}
