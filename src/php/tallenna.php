<?php
require_once('db.php');
require_once('toistuvat.php');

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

// The browser sends repeat only when the box is ticked
$toisto = isset($_POST['repeat']);
$jakso = $_POST['frequency'] ?? '';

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

// A repeating transaction needs one of the three periods
if ($virhe === '' && $toisto && !in_array($jakso, ['weekly', 'monthly', 'yearly'], true)) {
    $virhe = 'repeat';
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

// Number of the repeat rule, null when the transaction has none
$saanto_id = null;
$aktiivinen = false;

// When editing, the rule of the transaction is read from the database
if ($virhe === '' && $id !== '') {
    $stmt = mysqli_prepare($yhteys, "SELECT t.recurring_id, r.id AS active_id
        FROM transactions t
        LEFT JOIN recurring r ON r.id = t.recurring_id AND r.active = 1
        WHERE t.id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        $rivi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($rivi) {
            $saanto_id = $rivi['recurring_id'];
            $aktiivinen = $rivi['active_id'] !== null;
        } else {
            // There is no transaction with this number
            $virhe = 'save';
        }
    } else {
        $virhe = 'save';
    }
}

// Repeat ticked and no active rule yet: new rule, the date of the transaction is the start date
if ($virhe === '' && $toisto && !$aktiivinen) {
    $seuraava = seuraavaToisto($pvm, $jakso, $pvm);
    $stmt = mysqli_prepare($yhteys, "INSERT INTO recurring (name, amount, category_id, frequency, start_date, next_date) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sdisss", $nimi, $summa, $kategoria_id, $jakso, $pvm, $seuraava);
    }

    if ($stmt && mysqli_stmt_execute($stmt)) {
        $saanto_id = mysqli_insert_id($yhteys);
    } else {
        $virhe = 'save';
    }
}

// The rule of a repeating transaction changes too, unticked Repeat stops it
if ($virhe === '' && $aktiivinen) {
    if ($toisto) {
        $stmt = mysqli_prepare($yhteys, "UPDATE recurring SET name = ?, amount = ?, category_id = ?, frequency = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdisi", $nimi, $summa, $kategoria_id, $jakso, $saanto_id);
        }
    } else {
        $stmt = mysqli_prepare($yhteys, "UPDATE recurring SET active = 0 WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $saanto_id);
        }
    }

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        $virhe = 'save';
    }
}

if ($virhe === '') {
    if ($id === '') {
        // New transaction
        $stmt = mysqli_prepare($yhteys, "INSERT INTO transactions (name, amount, date, category_id, recurring_id) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdsii", $nimi, $summa, $pvm, $kategoria_id, $saanto_id);
        }
    } else {
        // Changed transaction
        $stmt = mysqli_prepare($yhteys, "UPDATE transactions SET name = ?, amount = ?, date = ?, category_id = ?, recurring_id = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdsiii", $nimi, $summa, $pvm, $kategoria_id, $saanto_id, $id);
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