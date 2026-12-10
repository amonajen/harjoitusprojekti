<?php
require_once('db.php');

// The page is only for sending the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php', true, 303);
    exit();
}

$tyyppi = $_POST['type'] ?? '';
$summa = trim($_POST['amount'] ?? '');
$kategoria_id = $_POST['category_id'] ?? '';
$nimi = trim($_POST['name'] ?? '');
$pvm = $_POST['date'] ?? '';

// Empty for a new transaction, the number of the transaction when editing
$id = $_POST['id'] ?? '';

$virhe = '';

// Same checks as in the browser, because the form can be sent without it
$paiva = DateTime::createFromFormat('Y-m-d', $pvm);

if ($nimi === '' || mb_strlen($nimi) > 100) {
    $virhe = 'name';
} elseif (!is_numeric($summa) || $summa <= 0) {
    $virhe = 'amount';
} elseif (!$paiva || $paiva->format('Y-m-d') !== $pvm || $pvm > date('Y-m-d')) {
    $virhe = 'date';
}

// When editing, the number must contain only digits
if ($virhe === '' && $id !== '' && !ctype_digit($id)) {
    $virhe = 'save';
}

// The category must exist and be of the same type as the form
if ($virhe === '') {
    $stmt = mysqli_prepare($yhteys, "SELECT type FROM categories WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $kategoria_id);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        $kategoria = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$kategoria || $kategoria['type'] !== $tyyppi) {
            $virhe = 'category';
        }
    } else {
        $virhe = 'save';
    }
}

if ($virhe === '') {
    if ($id === '') {
        // New transaction
        $stmt = mysqli_prepare($yhteys, "INSERT INTO transactions (name, amount, date, category_id) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdsi", $nimi, $summa, $pvm, $kategoria_id);
        }
    } else {
        // Changed transaction
        $stmt = mysqli_prepare($yhteys, "UPDATE transactions SET name = ?, amount = ?, date = ?, category_id = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdsii", $nimi, $summa, $pvm, $kategoria_id, $id);
        }
    }

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        $virhe = 'save';
    }
}

if ($virhe !== '') {
    header('Location: ../index.php?virhe=' . $virhe, true, 303);
    exit();
}

// Back to the main page, to the month of the saved transaction
header('Location: ../index.php?month=' . substr($pvm, 0, 7), true, 303);
exit();