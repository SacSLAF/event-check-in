<?php
include 'db.php';
$code = $_GET['code'] ?? '';

$stmt = $conn->prepare("SELECT * FROM guests WHERE qr_code=?");
$stmt->execute([$code]);
$guest = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check-In</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
<?php if ($guest): ?>
    <?php if ($guest['checked_in']): ?>
        <div class="card warning">
            <h2><?= htmlspecialchars($guest['name']) ?></h2>
            <p>Already checked in at <?= $guest['checkin_time'] ?></p>
        </div>
    <?php else: 
        $update = $conn->prepare("UPDATE guests SET checked_in=1, checkin_time=NOW() WHERE id=?");
        $update->execute([$guest['id']]);
    ?>
        <div class="card success">
            <h2>Welcome <?= htmlspecialchars($guest['name']) ?> 🎉</h2>
            <p>Your table number is <span class="table"><?= htmlspecialchars($guest['table_no']) ?></span></p>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="card error">
        <p>Invalid or expired QR code.</p>
    </div>
<?php endif; ?>
</div>
</body>
</html>
