<?php
// File: notification.php
// Letakkan di root folder project (misal: htdocs/pjbl/notification.php)

require_once 'core/init.php'; // Pastikan path koneksi database benar

try {
    // 1. AMBIL DATA JSON DARI MIDTRANS
    $json_result = file_get_contents('php://input');
    $result = json_decode($json_result, true);

    if ($result) {
        $order_id_midtrans = $result['order_id'];
        $transaction_status = $result['transaction_status'];
        $fraud_status = $result['fraud_status'];

        // 2. TENTUKAN STATUS UNTUK DATABASE KITA
        $new_status = 'pending';

        if ($transaction_status == 'capture') {
            if ($fraud_status == 'challenge') {
                $new_status = 'challenge';
            } else if ($fraud_status == 'accept') {
                $new_status = 'paid'; // Kartu kredit berhasil
            }
        } else if ($transaction_status == 'settlement') {
            $new_status = 'paid'; // Transfer Bank / VA / E-wallet berhasil (PALING UMUM)
        } else if ($transaction_status == 'pending') {
            $new_status = 'pending';
        } else if ($transaction_status == 'deny') {
            $new_status = 'failed';
        } else if ($transaction_status == 'expire') {
            $new_status = 'expire';
        } else if ($transaction_status == 'cancel') {
            $new_status = 'cancel';
        }

        // 3. UPDATE DATABASE
        // Sesuaikan nama tabel ('orders') dan kolom ('order_status') dengan database kamu
        $stmt = $koneksi->prepare("UPDATE orders SET order_status = :status WHERE order_id_midtrans = :id");
        $stmt->execute([
            ':status' => $new_status,
            ':id' => $order_id_midtrans
        ]);

        // Kirim respon 200 OK ke Midtrans supaya dia tau kita sudah terima datanya
        header("HTTP/1.1 200 OK");
        echo "Status Updated to $new_status";
    } else {
        header("HTTP/1.1 404 Not Found");
    }

} catch (Exception $e) {
    header("HTTP/1.1 500 Internal Server Error");
    echo $e->getMessage();
}
?>