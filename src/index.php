<?php
require_once('php/db.php');
require_once('php/toistuvat.php');

// Repeats whose date has come are added before the page is shown
lisaaToistot($yhteys);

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

// Categories for the form and the filter
$tulos = mysqli_query($yhteys, "SELECT id, name, type FROM categories ORDER BY id");

if (!$tulos) {
    die('Could not load categories.');
}

// All rows into an array, so the categories can be gone through more than once
$kategoriat = mysqli_fetch_all($tulos, MYSQLI_ASSOC);

// Type filter from the address, for example &type=expense
$tyyppi = $_GET['type'] ?? '';
if ($tyyppi !== 'income' && $tyyppi !== 'expense') {
    $tyyppi = '';
}

// Category filter, for example &category=1, only an existing category is accepted
$kategoria_id = $_GET['category'] ?? '';
$kategoria_nimi = '';
foreach ($kategoriat as $kategoria) {
    if ($kategoria['id'] === $kategoria_id) {
        $kategoria_nimi = $kategoria['name'];
    }
}
if ($kategoria_nimi === '') {
    $kategoria_id = '';
}

// Text of the filter chip and the filter part of the arrow links
$merkki = '';
$suodatin_osoite = '';
if ($kategoria_id !== '') {
    // Only one filter at a time, the category is used instead of the type
    $tyyppi = '';
    $merkki = $kategoria_nimi;
    $suodatin_osoite = '&amp;category=' . $kategoria_id;
} elseif ($tyyppi !== '') {
    $merkki = $tyyppi === 'income' ? 'Income' : 'Expenses';
    $suodatin_osoite = '&amp;type=' . $tyyppi;
}

// Transactions of the month with their category, newest first, only the filtered ones.
// frequency is the period of an active repeat, NULL for other transactions
$stmt = mysqli_prepare($yhteys, "SELECT t.id, t.name, t.amount, t.date, t.category_id, c.type, c.icon, c.color, r.frequency
    FROM transactions t
    JOIN categories c ON c.id = t.category_id
    LEFT JOIN recurring r ON r.id = t.recurring_id AND r.active = 1
    WHERE t.date BETWEEN ? AND ?
        AND (? = '' OR c.type = ?)
        AND (? = '' OR t.category_id = ?)
    ORDER BY t.date DESC, t.id DESC");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssss", $alku, $loppu, $tyyppi, $tyyppi, $kategoria_id, $kategoria_id);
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

// Expenses of the month by category for the chart, biggest first
$stmt = mysqli_prepare($yhteys, "SELECT c.name, c.icon, c.color, SUM(t.amount) AS total
    FROM transactions t
    JOIN categories c ON c.id = t.category_id
    WHERE c.type = 'expense' AND t.date BETWEEN ? AND ?
    GROUP BY c.id, c.name, c.icon, c.color
    ORDER BY total DESC");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ss", $alku, $loppu);
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    die('Could not load the chart.');
}

$kaavio = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

// Each category gets its share of the ring, for example "#ba807e 0% 62.5%, #8fb5a0 62.5% 100%"
$osat = [];
$kuvaus = [];
$alku_prosentti = 0;
foreach ($kaavio as $rivi) {
    $loppu_prosentti = $alku_prosentti + $rivi['total'] / $menot * 100;
    $osat[] = $rivi['color'] . ' ' . round($alku_prosentti, 2) . '% ' . round($loppu_prosentti, 2) . '%';
    $kuvaus[] = $rivi['name'] . ' €' . number_format($rivi['total'], 2);
    $alku_prosentti = $loppu_prosentti;
}
$renkaan_varit = implode(', ', $osat);

// The chart as text for screen readers, for example "Expenses by category: Food €80.90, ..."
$kaavion_teksti = 'Expenses by category: ' . implode(', ', $kuvaus);

// Budget of the month, null when it has not been set
$stmt = mysqli_prepare($yhteys, "SELECT amount FROM budgets WHERE month = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $valittu);
}

if (!$stmt || !mysqli_stmt_execute($stmt)) {
    die('Could not load the budget.');
}

$budjettirivi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$budjetti = $budjettirivi['amount'] ?? null;

// Used part of the budget in percent, the bar is at most full
if ($budjetti !== null) {
    $kaytetty = min(100, $menot / $budjetti * 100);
    $ylitys = $menot > $budjetti;
}

// Error messages from php/tallenna.php, poista.php and budjetti.php, the address has only the key
$virheet = [
    'name' => 'Not saved: name is required and can be at most 100 characters.',
    'amount' => 'Not saved: amount must be greater than 0.',
    'date' => 'Not saved: date must be a real date and not in the future.',
    'category' => 'Not saved: choose a category of the right type.',
    'save' => 'Not saved: database error, try again.',
    'delete' => 'Not deleted: database error, try again.',
    'budget' => 'Budget not saved: amount must be at least 0.01.',
    'repeat' => 'Not saved: choose how often the transaction repeats.',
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
            <a class="icon-button" href="index.php?month=<?= $edellinen . $suodatin_osoite ?>" aria-label="Previous month">
                <span class="material-symbols-rounded">chevron_left</span>
            </a>
            <h1><?= $kuukausi ?></h1>
            <!-- There is no next month after the current month -->
            <?php if ($valittu < date('Y-m')) { ?>
                <a class="icon-button" href="index.php?month=<?= $seuraava . $suodatin_osoite ?>" aria-label="Next month">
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

        <!-- Two columns on a computer: the month on the left, the chart on the right -->
        <div class="columns">
            <div class="main-column">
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
                        <button type="button" class="icon-button" id="filter-button" aria-label="Filter">
                            <span class="material-symbols-rounded">filter_list</span>
                        </button>
                        <!-- The filter that is on, the cross removes it -->
                        <?php if ($merkki !== '') { ?>
                            <a class="chip" href="index.php?month=<?= $valittu ?>" aria-label="Clear filter <?= htmlspecialchars($merkki) ?>">
                                <?= htmlspecialchars($merkki) ?>
                                <span class="material-symbols-rounded">close</span>
                            </a>
                        <?php } ?>
                    </div>

                    <!-- Filter panel, the filter button opens it -->
                    <div class="filter-panel" id="filter-panel" hidden>
                        <div class="field">
                            <span class="label">Type</span>
                            <div class="pills">
                                <a class="pill<?= $tyyppi === '' ? ' selected' : '' ?>" href="index.php?month=<?= $valittu ?>">All</a>
                                <a class="pill<?= $tyyppi === 'income' ? ' selected' : '' ?>" href="index.php?month=<?= $valittu ?>&amp;type=income">Income</a>
                                <a class="pill<?= $tyyppi === 'expense' ? ' selected' : '' ?>" href="index.php?month=<?= $valittu ?>&amp;type=expense">Expenses</a>
                            </div>
                        </div>

                        <!-- JavaScript sends this form as soon as a category is chosen -->
                        <form action="index.php" method="get" class="category-filter" id="category-filter">
                            <input type="hidden" name="month" value="<?= $valittu ?>">
                            <label class="field">
                                <span class="label">Category</span>
                                <select name="category">
                                    <option value="">All categories</option>
                                    <optgroup label="Expenses">
                                        <?php foreach ($kategoriat as $kategoria) { ?>
                                            <?php if ($kategoria['type'] === 'expense') { ?>
                                                <option value="<?= $kategoria['id'] ?>"<?= $kategoria['id'] === $kategoria_id ? ' selected' : '' ?>><?= htmlspecialchars($kategoria['name']) ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </optgroup>
                                    <optgroup label="Income">
                                        <?php foreach ($kategoriat as $kategoria) { ?>
                                            <?php if ($kategoria['type'] === 'income') { ?>
                                                <option value="<?= $kategoria['id'] ?>"<?= $kategoria['id'] === $kategoria_id ? ' selected' : '' ?>><?= htmlspecialchars($kategoria['name']) ?></option>
                                            <?php } ?>
                                        <?php } ?>
                                    </optgroup>
                                </select>
                            </label>
                        </form>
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
                                <!-- Repeat icon for a repeating transaction -->
                                <?php if ($tapahtuma['frequency'] !== null) { ?>
                                    <span class="material-symbols-rounded repeat-icon" role="img" aria-label="Repeats <?= $tapahtuma['frequency'] ?>" title="Repeats <?= $tapahtuma['frequency'] ?>">repeat</span>
                                <?php } ?>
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
                                    data-date="<?= $tapahtuma['date'] ?>"
                                    data-frequency="<?= $tapahtuma['frequency'] ?? '' ?>">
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
                        <!-- With a filter on, the text says that nothing matched -->
                        <p class="empty"><?= $merkki !== '' ? 'No transactions match the filter.' : 'No transactions this month.' ?></p>
                    <?php } ?>
                </section>
            </div>

            <aside class="side-column">
                <!-- Expenses of the month by category -->
                <section class="card">
                    <div class="card-header">
                        <h2>Expenses by category</h2>
                    </div>
                    <?php if (count($kaavio) > 0) { ?>
                        <div class="chart">
                            <!-- A round block, PHP gives its background the colors of the categories -->
                            <div class="donut" role="img" aria-label="<?= htmlspecialchars($kaavion_teksti) ?>" style="background: conic-gradient(<?= htmlspecialchars($renkaan_varit) ?>);">
                                <div class="donut-hole">
                                    <span class="label">Total</span>
                                    <span class="donut-total">€<?= number_format($menot, 2) ?></span>
                                </div>
                            </div>
                            <ul class="legend">
                                <?php foreach ($kaavio as $rivi) { ?>
                                    <li>
                                        <span class="category-icon" style="background-color: <?= htmlspecialchars($rivi['color']) ?>;">
                                            <span class="material-symbols-rounded"><?= htmlspecialchars($rivi['icon']) ?></span>
                                        </span>
                                        <span class="legend-name"><?= htmlspecialchars($rivi['name']) ?></span>
                                        <span class="legend-amount">€<?= number_format($rivi['total'], 2) ?></span>
                                    </li>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php } else { ?>
                        <p class="empty">No expenses this month.</p>
                    <?php } ?>
                </section>

                <!-- Budget of the month -->
                <section class="card">
                    <div class="card-header">
                        <h2>Budget</h2>
                        <span class="label budget-month"><?= $kuukausi ?></span>
                    </div>
                    <?php if ($budjetti !== null) { ?>
                        <div class="budget-numbers">
                            <span class="total">€<?= number_format($menot, 2) ?></span>
                            <span class="label">of €<?= number_format($budjetti, 2) ?></span>
                        </div>
                        <!-- PHP gives the width of the bar, it turns red when the budget is exceeded -->
                        <div class="budget-bar" role="progressbar" aria-label="Budget used" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= round($kaytetty) ?>">
                            <div class="budget-fill<?= $ylitys ? ' over' : '' ?>" style="width: <?= round($kaytetty, 1) ?>%;"></div>
                        </div>
                        <div class="budget-bottom">
                            <!-- The text tells about going over, not only the color -->
                            <?php if ($ylitys) { ?>
                                <span class="budget-note over">Over budget by €<?= number_format($menot - $budjetti, 2) ?></span>
                            <?php } else { ?>
                                <span class="budget-note">€<?= number_format($budjetti - $menot, 2) ?> left</span>
                            <?php } ?>
                            <button type="button" class="text-button" id="budget-button" aria-label="Edit budget">Edit</button>
                        </div>
                    <?php } else { ?>
                        <p class="budget-empty">No budget set for <?= date('F', strtotime($alku)) ?>.</p>
                        <button type="button" class="button button-income budget-set" id="budget-button">Set budget</button>
                    <?php } ?>
                </section>
            </aside>
        </div>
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
                    <?php foreach ($kategoriat as $kategoria) { ?>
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

            <!-- Repeat: JavaScript shows the period and the hint when the box is ticked -->
            <div class="repeat-box">
                <label class="repeat-label">
                    <input type="checkbox" name="repeat" id="repeat-field">
                    Repeat
                </label>
                <select name="frequency" id="frequency-field" aria-label="How often" hidden>
                    <option value="weekly">Weekly</option>
                    <option value="monthly" selected>Monthly</option>
                    <option value="yearly">Yearly</option>
                </select>
                <p class="repeat-hint" id="repeat-hint" hidden></p>
            </div>

            <div class="dialog-buttons">
                <button type="button" class="button button-income" id="cancel-button">Cancel</button>
                <button type="submit" class="button button-expense">Save</button>
            </div>
        </form>
    </dialog>

    <!-- Budget popup, the amount field already has the budget of the month -->
    <dialog id="budget-dialog" class="dialog">
        <form action="php/budjetti.php" method="post" class="transaction-form" id="budget-form">
            <h2>Budget for <?= $kuukausi ?></h2>

            <input type="hidden" name="month" value="<?= $valittu ?>">

            <label class="field">
                <span class="label">Amount, €</span>
                <input type="number" name="amount" class="amount-input" min="0.01" step="0.01" placeholder="0.00" value="<?= $budjetti ?>" required>
            </label>

            <div class="dialog-buttons">
                <button type="button" class="button button-income" id="budget-cancel">Cancel</button>
                <button type="submit" class="button button-expense">Save</button>
            </div>
        </form>
    </dialog>
    <!-- ?v= changes when the file changes, so the browser does not use an old copy -->
    <script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>"></script>
</body>
</html>