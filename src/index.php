<?php
require_once('php/db.php');

// Chosen month from the address, for example index.php?month=2026-11
$valittu = $_GET['month'] ?? '';
$paiva = is_string($valittu) ? DateTime::createFromFormat('Y-m-d', $valittu . '-01') : false;

// Without a correct month, or with a future month, the current month is shown
if (!$paiva || $paiva->format('Y-m') !== $valittu || $valittu > date('Y-m')) {
    $valittu = date('Y-m');
}

// First and last day of the month, for example 2026-12-01 and 2026-12-31
$alku = $valittu . '-01';
$loppu = date('Y-m-t', strtotime($alku));

// Month for the heading, for example "December 2026"
$kuukausi = date('F Y', strtotime($alku));

// Months for the arrows
$edellinen = date('Y-m', strtotime($alku . ' -1 month'));
$seuraava = date('Y-m', strtotime($alku . ' +1 month'));

// Today, for the date field in the form
$tanaan = date('Y-m-d');

// Categories for the form
$kategoriat = mysqli_query($yhteys, "SELECT id, name, type FROM categories ORDER BY id");

if (!$kategoriat) {
    die('Could not load categories.');
}


// Transactions of the month with their category, newest first
$stmt = mysqli_prepare($yhteys, "SELECT t.id, t.name, t.amount, t.date, t.category_id, c.type, c.icon, c.color
    FROM transactions t
    JOIN categories c ON c.id = t.category_id
    WHERE t.date BETWEEN ? AND ?
    ORDER BY t.date DESC, t.id DESC");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $alku, $loppu);
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    die('Could not load transactions.');
}

$tapahtumat = mysqli_stmt_get_result($stmt);

// Income and expenses of the month, balance at the end of the month
$stmt = mysqli_prepare($yhteys, "SELECT
        SUM(CASE WHEN c.type = 'income' AND t.date >= ? THEN t.amount ELSE 0 END) AS income,
        SUM(CASE WHEN c.type = 'expense' AND t.date >= ? THEN t.amount ELSE 0 END) AS expenses,
        SUM(CASE WHEN c.type = 'income' THEN t.amount ELSE -t.amount END) AS balance
    FROM transactions t
    JOIN categories c ON c.id = t.category_id
    WHERE t.date <= ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $alku, $alku, $loppu);
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    die('Could not load totals.');
}

$summat = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// SUM gives NULL when there are no rows, then 0 is used
$tulot = $summat['income'] ?? 0;
$menot = $summat['expenses'] ?? 0;
$saldo = $summat['balance'] ?? 0;

// Error messages from php/tallenna.php, the address has only the key
$virheet = [
    'name' => 'Not saved: name is required and can be at most 100 characters.',
    'amount' => 'Not saved: amount must be greater than 0.',
    'date' => 'Not saved: date must be a real date and not in the future.',
    'category' => 'Not saved: choose a category of the right type.',
    'save' => 'Not saved: database error, try again.',
    'delete' => 'Not deleted: database error, try again.',
];

$virheavain = $_GET['virhe'] ?? '';
$virhe = '';
if (is_string($virheavain)) {
    $virhe = $virheet[$virheavain] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finance Tracker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
    <main class="page">

        <header class="month-nav">
            <a class="icon-button" href="index.php?month=<?= $edellinen ?>" aria-label="Previous month">
                <span class="material-symbols-rounded">chevron_left</span>
            </a>
            <h1><?= $kuukausi ?></h1>
            <!-- There is no next month after the current month -->
            <?php if ($valittu < date('Y-m')) { ?>
                <a class="icon-button" href="index.php?month=<?= $seuraava ?>" aria-label="Next month">
            <?php } else { ?>
                <a class="icon-button disabled" aria-label="Next month" aria-disabled="true">
            <?php } ?>
                <span class="material-symbols-rounded">chevron_right</span>
            </a>
        </header>

        <?php if ($virhe !== '') { ?>
            <p class="error" role="alert">
                <span class="material-symbols-rounded">error</span>
                <?= htmlspecialchars($virhe) ?>
            </p>
        <?php } ?>

        <section class="card summary">
            <p class="label">Balance</p>
            <!-- Minus sign before € when the balance is negative -->
            <p class="balance"><?= $saldo < 0 ? '&minus;' : '' ?>€<?= number_format(abs($saldo), 2) ?></p>

            <div class="summary-bottom">
                <div class="totals">
                    <div>
                        <p class="label">Income</p>
                        <p class="total income">€<?= number_format($tulot, 2) ?></p>
                    </div>
                    <div>
                        <p class="label">Expenses</p>
                        <p class="total">€<?= number_format($menot, 2) ?></p>
                    </div>
                </div>

                <div class="summary-buttons">
                    <button type="button" class="button button-expense" id="add-expense">&minus; Expense</button>
                    <button type="button" class="button button-income" id="add-income">+ Income</button>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Transactions</h2>
                <button type="button" class="icon-button" aria-label="Filter">
                    <span class="material-symbols-rounded">filter_list</span>
                </button>
            </div>

            <!-- One row for each transaction of the month -->
            <ul class="transactions">
                <?php while ($tapahtuma = mysqli_fetch_assoc($tapahtumat)) { ?>
                    <li class="transaction">
                        <span class="category-icon" style="background-color: <?= htmlspecialchars($tapahtuma['color']) ?>;">
                            <span class="material-symbols-rounded"><?= htmlspecialchars($tapahtuma['icon']) ?></span>
                        </span>
                        <div class="transaction-info">
                            <p class="transaction-name"><?= htmlspecialchars($tapahtuma['name']) ?></p>
                            <p class="transaction-date"><?= date('M j', strtotime($tapahtuma['date'])) ?></p>
                        </div>
                        <!-- Income is green with a plus, expense has a minus -->
                        <?php if ($tapahtuma['type'] === 'income') { ?>
                            <p class="amount income">+€<?= number_format($tapahtuma['amount'], 2) ?></p>
                        <?php } else { ?>
                            <p class="amount">&minus;€<?= number_format($tapahtuma['amount'], 2) ?></p>
                        <?php } ?>
                        <!-- The data of the transaction is stored for the edit form -->
                        <button type="button" class="icon-button edit-button" aria-label="Edit"
                            data-id="<?= $tapahtuma['id'] ?>"
                            data-type="<?= $tapahtuma['type'] ?>"
                            data-amount="<?= $tapahtuma['amount'] ?>"
                            data-category="<?= $tapahtuma['category_id'] ?>"
                            data-name="<?= htmlspecialchars($tapahtuma['name']) ?>"
                            data-date="<?= $tapahtuma['date'] ?>">
                            <span class="material-symbols-rounded">edit</span>
                        </button>
                        <!-- Deleting is a form, so opening a link can not change data -->
                        <form action="php/poista.php" method="post" class="delete-form" data-name="<?= htmlspecialchars($tapahtuma['name']) ?>">
                            <input type="hidden" name="id" value="<?= $tapahtuma['id'] ?>">
                            <input type="hidden" name="month" value="<?= $valittu ?>">        
                            <button type="submit" class="icon-button" aria-label="Delete">
                                <span class="material-symbols-rounded">delete</span>
                            </button>
                        </form>
                    </li>
                <?php } ?>
            </ul>
            <?php if (mysqli_num_rows($tapahtumat) === 0) { ?>
                <p class="empty">No transactions this month.</p>
            <?php } ?>
        </section>
    </main>

    <!-- Popup form, opened with JavaScript -->
    <dialog id="transaction-dialog" class="dialog">
        <form action="php/tallenna.php" method="post" class="transaction-form">
            <h2 id="dialog-title">New expense</h2>

            <input type="hidden" name="type" id="type-field" value="expense">

            <!-- Empty for a new transaction, JavaScript fills it when editing -->
            <input type="hidden" name="id" id="id-field" value="">

            <label class="field">
                <span class="label">Amount, €</span>
                <input type="number" name="amount" class="amount-input" min="0.01" step="0.01" placeholder="0.00" required>
            </label>

            <label class="field">
                <span class="label">Category</span>
                <select name="category_id" id="category-field" required>
                    <?php while ($kategoria = mysqli_fetch_assoc($kategoriat)) { ?>
                        <option value="<?= $kategoria['id'] ?>" data-type="<?= $kategoria['type'] ?>"><?= htmlspecialchars($kategoria['name']) ?></option>
                    <?php } ?>
                </select>
            </label>

            <label class="field">
                <span class="label">Name</span>
                <input type="text" name="name" maxlength="100" placeholder="e.g. Groceries" required>
            </label>

            <label class="field">
                <span class="label">Date</span>
                <input type="date" name="date" value="<?= $tanaan ?>" max="<?= $tanaan ?>" required>
            </label>

            <div class="dialog-buttons">
                <button type="button" class="button button-income" id="cancel-button">Cancel</button>
                <button type="submit" class="button button-expense">Save</button>
            </div>
        </form>
    </dialog>
    <!-- ?v= changes when the file changes, so the browser does not use an old copy -->
    <script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>"></script>
</body>
</html>