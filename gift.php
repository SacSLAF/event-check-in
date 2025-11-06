<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gift Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>🎁 Gift Distribution</h1>
        <form method="get" class="form">
            <input type="text" name="code" placeholder="Enter or Scan QR Code" required>
            <button type="submit" class="btn">Mark Gift Received</button>
        </form>

        <?php
        if (!empty($_GET['code'])) {
            $code = $_GET['code'];
            $stmt = $conn->prepare("SELECT * FROM guests WHERE qr_code=?");
            $stmt->execute([$code]);
            $guest = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($guest) {
                if ($guest['gift_received']) {
                    echo "<div class='card warning'><p>{$guest['name']} already received the gift 🎁</p></div>";
                } else {
                    $update = $conn->prepare("UPDATE guests SET gift_received=1 WHERE id=?");
                    $update->execute([$guest['id']]);
                    echo "<div class='card success'><p>Gift marked as received for {$guest['name']} ✅</p></div>";
                }
            } else {
                echo "<div class='card error'><p>Invalid code</p></div>";
            }
        }
        ?>
    </div>
</body>

</html>