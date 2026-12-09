// Popup form for adding a transaction

const dialog = document.getElementById('transaction-dialog');
const form = dialog.querySelector('form');
const dialogTitle = document.getElementById('dialog-title');
const typeField = document.getElementById('type-field');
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

// Opens an empty form for an expense or an income
function avaaLomake(tyyppi) {
    form.reset();
    typeField.value = tyyppi;

    if (tyyppi === 'income') {
        dialogTitle.textContent = 'New income';
    } else {
        dialogTitle.textContent = 'New expense';
    }

    naytaKategoriat(tyyppi);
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