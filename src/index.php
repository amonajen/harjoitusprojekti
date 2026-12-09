<?php
require_once('php/db.php');

// Current month, for example "December 2026"
$kuukausi = date('F Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finance Tracker</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="page">

        <!-- The arrows start working with the month switcher -->
        <header class="month-nav">
            <a class="icon-button" aria-label="Previous month">
                <span class="material-symbols-rounded">chevron_left</span>
            </a>
            <h1><?= $kuukausi ?></h1>
            <a class="icon-button" aria-label="Next month">
                <span class="material-symbols-rounded">chevron_right</span>
            </a>
        </header>

        <section class="card summary">
            <p class="label">Balance</p>
            <p class="balance">€0.00</p>

            <div class="summary-bottom">
                <div class="totals">
                    <div>
                        <p class="label">Income</p>
                        <p class="total income">€0.00</p>
                    </div>
                    <div>
                        <p class="label">Expenses</p>
                        <p class="total">€0.00</p>
                    </div>
                </div>

                <div class="summary-buttons">
                    <button type="button" class="button button-expense">&minus; Expense</button>
                    <button type="button" class="button button-income">+ Income</button>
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

            <!-- Sample rows, replaced with database data in the next card -->
            <ul class="transactions">
                <li class="transaction">
                    <span class="category-icon" style="background-color: #bd8482;">
                        <span class="material-symbols-rounded">restaurant</span>
                    </span>
                    <div class="transaction-info">
                        <p class="transaction-name">Grocery market</p>
                        <p class="transaction-date">Dec 16</p>
                    </div>
                    <p class="amount">&minus;€68.40</p>
                    <button type="button" class="icon-button" aria-label="Edit">
                        <span class="material-symbols-rounded">edit</span>
                    </button>
                    <button type="button" class="icon-button" aria-label="Delete">
                        <span class="material-symbols-rounded">delete</span>
                    </button>
                </li>

                <li class="transaction">
                    <span class="category-icon" style="background-color: #bce1b1;">
                        <span class="material-symbols-rounded">work</span>
                    </span>
                    <div class="transaction-info">
                        <p class="transaction-name">Monthly salary</p>
                        <p class="transaction-date">Dec 1</p>
                    </div>
                    <p class="amount income">+€3,200.00</p>
                    <button type="button" class="icon-button" aria-label="Edit">
                        <span class="material-symbols-rounded">edit</span>
                    </button>
                    <button type="button" class="icon-button" aria-label="Delete">
                        <span class="material-symbols-rounded">delete</span>
                    </button>
                </li>
            </ul>
        </section>

    </main>
</body>
</html>