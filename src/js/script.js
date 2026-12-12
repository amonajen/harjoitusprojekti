// Popup form for adding a transaction

const dialog = document.getElementById('transaction-dialog');
const form = dialog.querySelector('form');
const dialogTitle = document.getElementById('dialog-title');
const typeField = document.getElementById('type-field');
const idField = document.getElementById('id-field');
const categoryField = document.getElementById('category-field');

// Shows only the categories of the given type and selects the first one
function naytaKategoriat(tyyppi) {
    let ensimmainen = null;

    for (const vaihtoehto of categoryField.options) {
        const sopii = vaihtoehto.dataset.type === tyyppi;
        vaihtoehto.hidden = !sopii;
        vaihtoehto.disabled = !sopii;

        if (sopii && ensimmainen === null) {
            ensimmainen = vaihtoehto;
        }
    }

    categoryField.value = ensimmainen.value;
}

// Repeat part of the form
const repeatField = document.getElementById('repeat-field');
const frequencyField = document.getElementById('frequency-field');
const repeatHint = document.getElementById('repeat-hint');

// true when the opened transaction already repeats
let oliToistuva = false;

// Shows the period and the hint that fit the Repeat box
function naytaToisto() {
    frequencyField.hidden = !repeatField.checked;

    if (oliToistuva && repeatField.checked) {
        repeatHint.textContent = 'Changes also apply to future repeats.';
    } else if (oliToistuva) {
        repeatHint.textContent = 'Repeating will stop. Past transactions stay.';
    } else {
        repeatHint.textContent = 'Starts on the date above.';
    }

    // A new transaction without Repeat needs no hint
    repeatHint.hidden = !oliToistuva && !repeatField.checked;
}

repeatField.addEventListener('change', naytaToisto);

// Opens an empty form for an expense or an income
function avaaLomake(tyyppi) {
    form.reset();
    typeField.value = tyyppi;

    // reset() does not empty a hidden field, so it is done here
    idField.value = '';

    if (tyyppi === 'income') {
        dialogTitle.textContent = 'New income';
    } else {
        dialogTitle.textContent = 'New expense';
    }

    naytaKategoriat(tyyppi);

    oliToistuva = false;
    naytaToisto();

    dialog.showModal();
}

document.getElementById('add-expense').addEventListener('click', function () {
    avaaLomake('expense');
});

document.getElementById('add-income').addEventListener('click', function () {
    avaaLomake('income');
});

document.getElementById('cancel-button').addEventListener('click', function () {
    dialog.close();
});

// Opens the form filled with the data of the transaction
function avaaMuokkaus(nappi) {
    avaaLomake(nappi.dataset.type);

    if (nappi.dataset.type === 'income') {
        dialogTitle.textContent = 'Edit income';
    } else {
        dialogTitle.textContent = 'Edit expense';
    }

    idField.value = nappi.dataset.id;
    form.elements['amount'].value = nappi.dataset.amount;
    categoryField.value = nappi.dataset.category;
    form.elements['name'].value = nappi.dataset.name;
    form.elements['date'].value = nappi.dataset.date;

    // A repeating transaction opens with Repeat ticked and its period chosen
    if (nappi.dataset.frequency !== '') {
        oliToistuva = true;
        repeatField.checked = true;
        frequencyField.value = nappi.dataset.frequency;
    }
    naytaToisto();
}

// Every pencil button opens its own transaction
for (const nappi of document.querySelectorAll('.edit-button')) {
    nappi.addEventListener('click', function () {
        avaaMuokkaus(nappi);
    });
}

// Asks before deleting, Cancel stops sending the form
for (const poistolomake of document.querySelectorAll('.delete-form')) {
    poistolomake.addEventListener('submit', function (event) {
        if (!confirm('Delete ' + poistolomake.dataset.name + '?')) {
            event.preventDefault();
        }
    });
}

// Filter button opens and closes the filter panel
const filterPanel = document.getElementById('filter-panel');

document.getElementById('filter-button').addEventListener('click', function () {
    filterPanel.hidden = !filterPanel.hidden;
});

// Choosing a category shows the filtered list at once
const categoryFilter = document.getElementById('category-filter');

categoryFilter.addEventListener('change', function () {
    categoryFilter.submit();
});

// Budget popup: Set budget and Edit open it, Cancel closes it
const budgetDialog = document.getElementById('budget-dialog');
const budgetForm = document.getElementById('budget-form');

document.getElementById('budget-button').addEventListener('click', function () {
    // reset() puts back the amount that PHP wrote into the field
    budgetForm.reset();
    budgetDialog.showModal();
});

document.getElementById('budget-cancel').addEventListener('click', function () {
    budgetDialog.close();
});