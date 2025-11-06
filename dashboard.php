<?php include 'db.php';
$guests = $conn->query("SELECT * FROM guests ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h1>Guest Dashboard</h1>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Table</th>
                        <th>Checked In</th>
                        <th>Gift</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guests as $g): ?>
                        <tr>
                            <td><?= htmlspecialchars($g['name']) ?></td>
                            <td><?= htmlspecialchars($g['table_no']) ?></td>
                            <td><?= $g['checked_in'] ? '✅' : '❌' ?></td>
                            <td><?= $g['gift_received'] ? '🎁' : '-' ?></td>
                            <td><?= $g['checkin_time'] ?? '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>