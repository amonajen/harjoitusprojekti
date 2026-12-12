<?php
// Recurring transactions: index.php and tallenna.php include this file

// Date of the next repeat after $pvm, the day of the month comes from the start date
function seuraavaToisto($pvm, $jakso, $alkupvm) {
    if ($jakso === 'weekly') {
        return date('Y-m-d', strtotime($pvm . ' +1 week'));
    }

    // From the first day of the month, so the 31st does not jump over a month
    $lisays = $jakso === 'monthly' ? ' +1 month' : ' +1 year';
    $kuukausi = date('Y-m', strtotime(substr($pvm, 0, 7) . '-01' . $lisays));

    // The 31st becomes the last day in a shorter month
    $paiva = min((int) substr($alkupvm, 8, 2), (int) date('t', strtotime($kuukausi . '-01')));

    return $kuukausi . '-' . sprintf('%02d', $paiva);
}

// Adds the repeats whose date has come, also the ones missed while the app was not opened
function lisaaToistot($yhteys) {
    $tanaan = date('Y-m-d');

    $stmt = mysqli_prepare($yhteys, "SELECT id, name, amount, category_id, frequency, start_date, next_date
        FROM recurring
        WHERE active = 1 AND next_date <= ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $tanaan);
    }

    if (!$stmt || !mysqli_stmt_execute($stmt)) {
        die('Could not load recurring transactions.');
    }

    $saannot = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

    foreach ($saannot as $saanto) {
        $pvm = $saanto['next_date'];

        // One transaction for every date that has come
        while ($pvm <= $tanaan) {
            $stmt = mysqli_prepare($yhteys, "INSERT INTO transactions (name, amount, date, category_id, recurring_id) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sdsii", $saanto['name'], $saanto['amount'], $pvm, $saanto['category_id'], $saanto['id']);
            }

            if (!$stmt || !mysqli_stmt_execute($stmt)) {
                die('Could not add a recurring transaction.');
            }

            $pvm = seuraavaToisto($pvm, $saanto['frequency'], $saanto['start_date']);

            // The rule remembers the next date at once, so the same date is not added twice
            $stmt = mysqli_prepare($yhteys, "UPDATE recurring SET next_date = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "si", $pvm, $saanto['id']);
            }

            if (!$stmt || !mysqli_stmt_execute($stmt)) {
                die('Could not update a recurring transaction.');
            }
        }
    }
}