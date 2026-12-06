// NUMBER FORMATTING
function numberValue(value) {
    const number = parseFloat(String(value).replace(/[$,\s]/g, ''));
    return Number.isFinite(number) ? Math.max(0, number) : 0;
}

function money(value) {
    return '$' + value.toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// CALCULATE TOTAL
function calculateTotal() {
    let subtotal = 0;

    document.querySelectorAll('.item-row').forEach((row, index) => {
        const qty = numberValue(row.querySelector('[data-type="qty"]').innerText);
        const price = numberValue(row.querySelector('[data-type="price"]').innerText);
        const amount = qty * price;
        subtotal += amount;

        row.querySelector('.row-number').innerText = index + 1;
        row.querySelector('.row-amount').innerText = money(amount);
    });

    document.getElementById('subtotal').innerText = money(subtotal);
    document.getElementById('total').innerText = money(subtotal) + ' USD';
    document.getElementById('amountDue').innerText = money(subtotal);
}

// ADD ITEM
function addItem() {
    const tbody = document.getElementById('itemRows');
    const row = document.createElement('tr');
    row.className = 'item-row';

    row.innerHTML = `
        <td class="left row-number"></td>
        <td class="left editable" contenteditable="true" data-type="description">New Item</td>
        <td class="right editable" contenteditable="true" data-type="qty">1</td>
        <td class="right" data-type="price">$<span class="editable" contenteditable="true">0.00</span></td>
        <td class="right row-amount">$0.00</td>
        <td class="row-actions">
            <button class="delete-btn" type="button" onclick="deleteItem(this)">×</button>
        </td>
    `;

    tbody.appendChild(row);
    calculateTotal();
    row.querySelector('[data-type="description"]').focus();
}

// DELETE ITEM
function deleteItem(button) {
    if (!confirm('Delete this item?')) return;
    button.closest('.item-row').remove();
    calculateTotal();
}

// LIVE CALCULATIONS
document.getElementById('itemRows').addEventListener('input', calculateTotal);

// COLLECT INVOICE DATA
function collectInvoice() {
    const data = {};

    document.querySelectorAll('[data-field]').forEach(el => {
        data[el.dataset.field] = el.innerText.trim();
    });

    data.items = [];
    document.querySelectorAll('.item-row').forEach(row => {
        data.items.push({
            description: row.querySelector('[data-type="description"]').innerText.trim(),
            qty: numberValue(row.querySelector('[data-type="qty"]').innerText),
            price: numberValue(row.querySelector('[data-type="price"]').innerText)
        });
    });

    return data;
}

// DOWNLOAD PDF
function downloadPDF() {
    const data = collectInvoice();

    if (data.items.length === 0) {
        alert('Please add at least one invoice item.');
        return;
    }

    document.getElementById('invoiceData').value = JSON.stringify(data);
    document.getElementById('pdfForm').submit();
}

// Initial calculation
calculateTotal();