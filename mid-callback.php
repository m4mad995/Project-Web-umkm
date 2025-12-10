<?php
// File: mid-callback.php

// 1. Setup Log (PENTING BUAT DEBUG)
// Ini akan membuat file 'log_callback.txt' di folder yang sama
function tulisLog($pesan) {
    file_put_contents('log_callback.txt', date('Y-m-d H:i:s') . " > " . $pesan . "\n", FILE_APPEND);
}

tulisLog("------------------------------------------------");
tulisLog("Menerima notifikasi baru dari Midtrans...");

// 2. Koneksi Database
try {
    require_once 'core/init.php'; // Pastikan path ini benar!
    if (!isset($koneksi)) {
        throw new Exception("Variabel \$koneksi tidak ditemukan dari init.php");
    }
    tulisLog("Koneksi Database OK.");
} catch (Exception $e) {
    tulisLog("ERROR FATAL KONEKSI: " . $e->getMessage());
    http_response_code(500);
    exit;
}

try {
    // 3. Ambil Data JSON Midtrans
    $json_result = file_get_contents('php://input');
    $result = json_decode($json_result, true);

    // Log data mentah biar tau Midtrans kirim apa
    tulisLog("Data JSON diterima: " . $json_result);

    if ($result) {
        $order_id_midtrans = $result['order_id'];
        $transaction_status = $result['transaction_status'];
        $fraud_status = $result['fraud_status'];
        $type = $result['payment_type'];

        tulisLog("Order ID: $order_id_midtrans | Status Midtrans: $transaction_status");

        // 4. Deteksi Nama Bank / Metode Pembayaran
        $payment_method = "Midtrans Payment"; // Default

        if ($type == 'credit_card') {
            $payment_method = "Kartu Kredit";
        } else if ($type == 'bank_transfer') {
            if (isset($result['va_numbers'])) {
                $bank = strtoupper($result['va_numbers'][0]['bank']);
                $payment_method = "$bank Virtual Account";
            } else if (isset($result['permata_va_number'])) {
                $payment_method = "Permata Virtual Account";
            }
        } else if ($type == 'echannel') {
            $payment_method = "Mandiri Bill Payment";
        } else if ($type == 'gopay') {
            $payment_method = "GoPay";
        } else if ($type == 'qris') {
            $payment_method = "QRIS";
        } else if ($type == 'cstore') {
            $store = ucfirst($result['store']);
            $payment_method = "$store (Gerai)";
        }

        tulisLog("Metode Terdeteksi: $payment_method");

        // 5. Tentukan Status Database
        $new_status = 'pending';
        
        if ($transaction_status == 'capture') {
            if ($fraud_status == 'challenge') { $new_status = 'challenge'; } 
            else if ($fraud_status == 'accept') { $new_status = 'paid'; }
        } else if ($transaction_status == 'settlement') {
            $new_status = 'paid';
        } else if ($transaction_status == 'pending') {
            $new_status = 'pending';
        } else if ($transaction_status == 'deny') {
            $new_status = 'failed';
        } else if ($transaction_status == 'expire') {
            $new_status = 'expire';
        } else if ($transaction_status == 'cancel') {
            $new_status = 'cancel';
        }

        tulisLog("Status Baru untuk DB: $new_status");

        // 6. UPDATE DATABASE
        // Pastikan kolom 'payment_method' sudah kamu buat di langkah sebelumnya!
        $sql = "UPDATE orders SET order_status = :status, payment_method = :metode WHERE order_id_midtrans = :id";
        $stmt = $koneksi->prepare($sql);
        $berhasil = $stmt->execute([
            ':status' => $new_status,
            ':metode' => $payment_method,
            ':id'     => $order_id_midtrans
        ]);

        if ($berhasil) {
            // Cek apakah ada baris yang berubah
            if ($stmt->rowCount() > 0) {
                tulisLog("SUKSES UPDATE DATABASE! Data tersimpan.");
            } else {
                tulisLog("WARNING: Query jalan tapi tidak ada baris yang berubah. Cek apakah Order ID ($order_id_midtrans) benar ada di tabel orders?");
            }
            
            header("HTTP/1.1 200 OK");
            echo "OK";
        } else {
            tulisLog("GAGAL EKSEKUSI QUERY SQL.");
            header("HTTP/1.1 500 Internal Server Error");
        }

    } else {
        tulisLog("Error: Data JSON kosong/tidak valid.");
        header("HTTP/1.1 404 Not Found");
    }

} catch (Exception $e) {
    tulisLog("ERROR SYSTEM: " . $e->getMessage());
    header("HTTP/1.1 500 Internal Server Error");
    echo $e->getMessage();
}
?>