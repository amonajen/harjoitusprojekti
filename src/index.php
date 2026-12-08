<?php
require_once('php/db.php');

// Temporary check page
$tulos = mysqli_query($yhteys, "SELECT id, name, type FROM categories ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Finance Tracker</title>
</head>
<body>
    <h1>Finance Tracker</h1>

    <?php if (!$tulos) { ?>
        <p>Could not load categories.</p>
    <?php } else { ?>
        <p>Database connection works. Categories: <?= mysqli_num_rows($tulos) ?></p>
        <ul>
            <?php while ($rivi = mysqli_fetch_assoc($tulos)) { ?>
                <li><?= $rivi['id'] ?>. <?= htmlspecialchars($rivi['name']) ?> (<?= $rivi['type'] ?>)</li>
            <?php } ?>
        </ul>
    <?php } ?>
</body>
</html>