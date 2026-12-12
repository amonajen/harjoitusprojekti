<?php
require_once('db.php');

// The page is only for sending the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php', true, 303);
    exit();
}

$kuukausi = $_POST['month'] ?? '';
$summa = $_POST['amount'] ?? '';

// The month must be real and not in the future, the same check as in index.php
$paiva = is_string($kuukausi) ? DateTime::createFromFormat('Y-m-d', $kuukausi . '-01') : false;

if (!$paiva || $paiva->format('Y-m') !== $kuukausi || $kuukausi > date('Y-m')) {
    header('Location: ../index.php?virhe=save', true, 303);
    exit();
}

// At least 0.01, a smaller amount would be saved as 0.00
if (!is_numeric($summa) || $summa < 0.01) {
    header('Location: ../index.php?month=' . $kuukausi . '&virhe=budget', true, 303);
    exit();
}

// New budget for the month, or a new amount if the month already has a budget
$stmt = mysqli_prepare($yhteys, "INSERT INTO budgets (month, amount) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE amount = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sdd", $kuukausi, $summa, $summa);
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php?month=' . $kuukausi . '&virhe=save', true, 303);
    exit();
}

// Back to the month of the budget
header('Location: ../index.php?month=' . $kuukausi, true, 303);
exit();