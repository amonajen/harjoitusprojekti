<?php
require_once('db.php');

// The page is only for sending the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php', true, 303);
    exit();
}

$id = $_POST['id'] ?? '';

// The month that was open, the page goes back to it
$kuukausi = $_POST['month'] ?? '';

$virhe = false;

// The number must contain only digits
if (!ctype_digit($id)) {
    $virhe = true;
}

if (!$virhe) {
    $stmt = mysqli_prepare($yhteys, "DELETE FROM transactions WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
    }

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        $virhe = true;
    }
}

if ($virhe) {
    header('Location: ../index.php?virhe=delete', true, 303);
    exit();
}

header('Location: ../index.php?month=' . urlencode($kuukausi), true, 303);
exit();