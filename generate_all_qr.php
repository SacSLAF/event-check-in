<?php
require_once 'lib/phpqrcode/qrlib.php';
include 'db.php';

$dir = 'qrcodes/';
if (!file_exists($dir)) {
    mkdir($dir, 0777, true);
}

// Fetch all guests
$stmt = $conn->query("SELECT id, name, table_no, qr_code FROM guests");
$guests = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($guests) > 0) {
    foreach ($guests as $row) {

        // ✅ If qr_code column is empty, generate and update it
        if (empty($row['qr_code'])) {
            $uniqueCode = uniqid('GUEST'); // or generate however you like
            $update = $conn->prepare("UPDATE guests SET qr_code = :code WHERE id = :id");
            $update->execute([':code' => $uniqueCode, ':id' => $row['id']]);
            $row['qr_code'] = $uniqueCode;
        }

        // Generate QR file name
        $filename = $dir . $row['qr_code'] . '.png';

        // Data to encode (this can be your check-in link)
        $data = "http://localhost/dance/checkin.php?code=" . urlencode($row['qr_code']);

        // Generate QR code image (error correction level L, size 6)
        QRcode::png($data, $filename, QR_ECLEVEL_L, 6);

        echo "<div style='display:inline-block; margin:10px; text-align:center;'>
                <img src='{$filename}' width='100'><br>
                <strong>{$row['name']}</strong><br>
                Table {$row['table_no']}
              </div>";
    }

    echo "<h2>✅ All QR Codes Generated Successfully!</h2>";
    echo "<p>Saved inside <strong>qrcodes/</strong> folder.</p>";
} else {
    echo "No guests found in database.";
}
?>
